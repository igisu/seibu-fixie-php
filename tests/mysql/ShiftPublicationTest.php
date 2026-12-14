<?php

use App\Models\Data\ShiftPublication;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Test\CIUnitTestCase;
use Tests\Support\Libraries\NotificationDatabase;

final class ShiftPublicationTest extends CIUnitTestCase
{
    private BaseConnection $fixtureDb;

    protected function setUp(): void
    {
        parent::setUp();
        if (!getenv('FIXIE_NOTIFICATION_TEST_PORT')) {
            self::markTestSkipped('Requires the isolated MariaDB fixture.');
        }
        $this->fixtureDb = NotificationDatabase::connect();
        $fixture = file_get_contents(__DIR__ . '/../_support/Database/Fixtures/shift-publication.sql');
        foreach (array_filter(array_map('trim', explode(';', $fixture))) as $statement) {
            $this->fixtureDb->query($statement);
        }
        NotificationDatabase::createNotificationTable($this->fixtureDb);
        $this->fixtureDb->query("INSERT INTO m_shift_type (shift_type_cd, shift_type_name) VALUES (10, 'A'), (20, 'B')");
        $this->fixtureDb->query("INSERT INTO m_staff (staff_no, staff_name, disabled_flg) VALUES
            (101, '架空101', 0), (102, '架空102', 0), (103, '架空103', 0), (104, '架空104', 0), (105, '架空105', 1)");
        $this->fixtureDb->query("INSERT INTO t_shift (shift_ym, shift_type_cd, rev) VALUES
            ('202701', 10, 1), ('202701', 10, 2), ('202701', 10, 3), ('202701', 20, 1), ('202702', 10, 1)");
        $this->fixtureDb->query("INSERT INTO t_shift_staff (shift_ym, shift_type_cd, rev, staff_no, ability_cd, staff_name) VALUES
            ('202701', 10, 1, 101, 1, '架空'), ('202701', 10, 1, 101, 2, '架空'),
            ('202701', 10, 1, 102, 1, '架空'), ('202701', 10, 1, 103, 1, '架空'),
            ('202701', 10, 1, 105, 1, '無効'), ('202701', 10, 1, 106, 1, '不在'),
            ('202701', 10, 2, 102, 1, '架空'), ('202701', 20, 1, 104, 1, '架空'),
            ('202702', 10, 1, 104, 1, '架空')");
    }

    protected function tearDown(): void
    {
        if (isset($this->fixtureDb)) {
            $this->fixtureDb->query('DROP TABLE t_staff_notifications, t_shift_staff, t_shift, m_shift_type, m_staff_ability, m_staff');
            $this->fixtureDb->close();
        }
        parent::tearDown();
    }

    public function testSnapshotRecipientsAndRepublication(): void
    {
        self::assertTrue($this->publish(1));
        $first = $this->notifications();
        self::assertSame([101, 102, 103], array_map('intval', array_column($first, 'staff_no')));
        self::assertSame([1, 2, 3], array_map('intval', array_column($first, 'notification_id')));
        foreach ($first as $row) {
            self::assertSame(1, (int) $row['notification_type']);
            self::assertSame('2027年01月 シフトタイプ「A」のシフトが新規公開されました', $row['message']);
            self::assertNull($row['read_at']);
            self::assertSame('2027-01-01 09:00:00', $row['create_date']);
            self::assertSame($row['create_date'], $row['last_modify']);
            self::assertSame('公開者', $row['create_user']);
            self::assertSame($row['create_user'], $row['last_modify_user']);
        }
        self::assertTrue($this->publish(1));
        self::assertSame($first, $this->notifications());

        $this->fixtureDb->table('t_staff_notifications')->where('notification_id', 1)->update(['read_at' => '2027-01-01 10:00:00']);
        self::assertTrue($this->publish(2));
        self::assertTrue($this->publish(3)); // Empty recipient snapshot.
        self::assertCount(4, $this->notifications());
        $this->fixtureDb->query("INSERT INTO m_staff_ability (staff_no, shift_type_cd, ability_cd) VALUES (104, 10, 1)");
        self::assertTrue($this->publish(1));
        $all = $this->notifications();
        self::assertSame(range(1, 7), array_map('intval', array_column($all, 'notification_id')));
        self::assertSame([101, 102, 103, 102, 101, 102, 103], array_map('intval', array_column($all, 'staff_no')));
        self::assertSame('2027-01-01 10:00:00', $all[0]['read_at']);
        self::assertSame($all[0]['message'], $all[4]['message']);
        self::assertSame([1, 0, 0], $this->openFlags());
        self::assertFalse($this->publish(99));
    }

    public function testNotificationAndPublicationErrorsRollEverythingBack(): void
    {
        self::assertTrue($this->publish(2));
        $before = $this->notifications();
        $publishedBefore = $this->fixtureDb->table('t_shift')->orderBy('shift_ym, shift_type_cd, rev')->get()->getResultArray();
        $this->fixtureDb->query("CREATE TRIGGER reject_notification BEFORE INSERT ON t_staff_notifications FOR EACH ROW
            BEGIN IF NEW.staff_no = 102 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'fixture failure'; END IF; END");
        self::assertFalse($this->publish(1));
        self::assertSame($before, $this->notifications());
        self::assertSame([0, 1, 0], $this->openFlags());
        $this->fixtureDb->query('DROP TRIGGER reject_notification');
        $this->fixtureDb->query("CREATE TRIGGER reject_publication BEFORE UPDATE ON t_shift FOR EACH ROW
            BEGIN IF NEW.rev = 1 AND NEW.open_flg = 1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'fixture failure'; END IF; END");
        self::assertFalse($this->publish(1));
        self::assertSame($before, $this->notifications());
        self::assertSame([0, 1, 0], $this->openFlags());
        self::assertSame($publishedBefore, $this->fixtureDb->table('t_shift')->orderBy('shift_ym, shift_type_cd, rev')->get()->getResultArray());
        $this->fixtureDb->query('DROP TRIGGER reject_publication');
        self::assertTrue($this->publish(1));
        self::assertSame([1, 2, 3, 4], array_map('intval', array_column($this->notifications(), 'notification_id')));
    }

    public function testIdExhaustionDoesNotPublish(): void
    {
        self::assertTrue($this->publish(2));
        $this->fixtureDb->table('t_staff_notifications')->update(['notification_id' => '9223372036854775807']);
        $before = $this->notifications();
        self::assertFalse($this->publish(1));
        self::assertSame($before, $this->notifications());
        self::assertSame([0, 1, 0], $this->openFlags());
    }

    public function testConcurrentSameAndDifferentTypesShareIdAllocation(): void
    {
        $lock = "CONCAT('fixie-notify:', LEFT(SHA2(DATABASE(), 256), 48))";
        self::assertSame(1, (int) $this->fixtureDb->query("SELECT GET_LOCK($lock, 1) AS result")->getRow()->result);
        $workers = [];
        try {
            foreach ([10, 10, 20] as $type) {
                $worker = proc_open(
                    ['php', 'tests/_support/Database/Fixtures/publish-worker.php', (string) $type],
                    [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['redirect', 1]],
                    $pipes,
                );
                self::assertIsResource($worker);
                fclose($pipes[0]);
                $workers[] = [$worker, $pipes[1]];
                stream_set_timeout($pipes[1], 5);
                self::assertSame("ready\n", fgets($pipes[1]));
            }
            $deadline = microtime(true) + 5;
            do {
                $processes = $this->fixtureDb->query('SHOW FULL PROCESSLIST')->getResultArray();
                $waiting = array_filter($processes, static fn (array $process): bool =>
                    str_starts_with($process['Info'] ?? '', 'SELECT GET_LOCK'));
                if (count($waiting) === count($workers)) {
                    break;
                }
                usleep(10000);
            } while (microtime(true) < $deadline);
            self::assertCount(3, $waiting);
            self::assertSame([], $this->notifications());
        } finally {
            $this->fixtureDb->query("SELECT RELEASE_LOCK($lock)");
            foreach ($workers as [$worker, $output]) {
                $result = stream_get_contents($output);
                fclose($output);
                self::assertSame(0, proc_close($worker), $result);
                self::assertSame("published\n", $result);
            }
        }
        $rows = $this->notifications();
        self::assertSame([1, 2, 3, 4], array_map('intval', array_column($rows, 'notification_id')));
        $staff = array_map('intval', array_column($rows, 'staff_no'));
        sort($staff);
        self::assertSame([101, 102, 103, 104], $staff);
    }

    private function publish(int $revision): bool
    {
        return (new ShiftPublication($this->fixtureDb))->publish('202701', 10, $revision, '公開者', '2027-01-01 09:00:00');
    }

    private function notifications(): array
    {
        return $this->fixtureDb->table('t_staff_notifications')->orderBy('notification_id')->get()->getResultArray();
    }

    private function openFlags(): array
    {
        $shifts = $this->fixtureDb->table('t_shift')->where(['shift_ym' => '202701', 'shift_type_cd' => 10])
            ->orderBy('rev')->get()->getResultArray();
        return array_map('intval', array_column($shifts, 'open_flg'));
    }
}
