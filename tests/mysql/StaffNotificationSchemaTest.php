<?php

use CodeIgniter\Test\CIUnitTestCase;
use Tests\Support\Libraries\NotificationDatabase;

final class StaffNotificationSchemaTest extends CIUnitTestCase
{
    public function testUpgradePreservesExistingNotification(): void
    {
        if (!getenv('FIXIE_NOTIFICATION_TEST_PORT')) {
            self::markTestSkipped('Requires the isolated MariaDB fixture.');
        }
        $db = NotificationDatabase::connect();
        $sql = file_get_contents(APPPATH . 'Database/Schema/t_staff_notifications.sql');
        $db->query(str_replace([
            ",\n    KEY idx_staff_notifications_unread (staff_no, read_at, create_date, notification_id)",
        ], '', $sql));
        try {
            $row = [
                'staff_no' => 101,
                'notification_type' => 1,
                'message' => '既存のお知らせ',
                'read_at' => '2027-01-01 10:00:00',
                'create_date' => '2027-01-01 09:00:00',
                'create_user' => '公開者',
                'last_modify' => '2027-01-01 10:00:00',
                'last_modify_user' => '本人',
            ];
            $table = $db->table('t_staff_notifications');
            $table->insert($row + ['notification_id' => 42]);
            $before = $table->get()->getResultArray();
            $db->query(file_get_contents(APPPATH . 'Database/Schema/upgrade_t_staff_notifications_v06.sql'));
            self::assertSame($before, $table->get()->getResultArray());
            $table->insert($row + ['notification_id' => 43]);
            self::assertSame(43, (int) $table->selectMax('notification_id')->get()->getRow()->notification_id);
            self::assertCount(4, $db->query(
                "SHOW INDEX FROM t_staff_notifications WHERE Key_name = 'idx_staff_notifications_unread'",
            )->getResultArray());
        } finally {
            $db->query('DROP TABLE t_staff_notifications');
            $db->close();
        }
    }

    public function testSchemaAndPersonalReadContract(): void
    {
        if (!getenv('FIXIE_NOTIFICATION_TEST_PORT')) {
            self::markTestSkipped('Requires the isolated MariaDB fixture.');
        }

        $db = NotificationDatabase::connect();
        $db->query('CREATE TEMPORARY TABLE fixture_existing_table (id INT PRIMARY KEY)');
        $db->query('INSERT INTO fixture_existing_table VALUES (7)');
        NotificationDatabase::createNotificationTable($db);

        try {
            $columns = array_column($db->query('SHOW COLUMNS FROM t_staff_notifications')->getResultArray(), null, 'Field');
            self::assertSame([
                'notification_id',
                'staff_no',
                'notification_type',
                'message',
                'read_at',
                'create_date',
                'create_user',
                'last_modify',
                'last_modify_user',
            ], array_keys($columns));
            foreach (
                [
                    'notification_id' => 'bigint',
                    'staff_no' => 'int',
                    'notification_type' => 'int',
                    'message' => 'varchar(500)',
                    'read_at' => 'datetime',
                    'create_date' => 'datetime',
                    'create_user' => 'varchar(50)',
                    'last_modify' => 'datetime',
                    'last_modify_user' => 'varchar(50)'
                ] as $name => $type
            ) {
                self::assertSame($type, preg_replace('/^(bigint|int)\(\d+\)$/', '$1', $columns[$name]['Type']));
                self::assertSame($name === 'read_at' ? 'YES' : 'NO', $columns[$name]['Null']);
            }
            self::assertSame('PRI', $columns['notification_id']['Key']);
            self::assertSame('', $columns['notification_id']['Extra']);
            self::assertSame(['staff_no', 'read_at', 'create_date', 'notification_id'], array_column(
                $db->query("SHOW INDEX FROM t_staff_notifications WHERE Key_name = 'idx_staff_notifications_unread'")->getResultArray(),
                'Column_name',
            ));

            $table = $db->table('t_staff_notifications');
            $data = [
                'notification_type' => 1,
                'message' => '2027年01月 業務グループ「架空」のシフトが新規公開されました',
                'create_date' => '2027-01-01 09:00:00',
                'create_user' => '公開者',
                'last_modify' => '2027-01-01 09:00:00',
                'last_modify_user' => '公開者',
            ];
            $id = 1;
            $table->insert($data + ['staff_no' => 101, 'notification_id' => $id]);
            $table->insert($data + ['staff_no' => 102, 'notification_id' => 2]);
            $table->insert($data + ['staff_no' => 101, 'notification_id' => 3]);
            $ownUnread = $table->where('staff_no', 101)->where('read_at', null)
                ->orderBy('create_date', 'DESC')->orderBy('notification_id', 'DESC')->get()->getResultArray();
            self::assertCount(2, $ownUnread);
            self::assertGreaterThan($id, $ownUnread[0]['notification_id']);
            self::assertNull($ownUnread[1]['read_at']);
            self::assertSame($data['message'], $ownUnread[1]['message']);

            $readAt = '2027-01-01 09:30:00';
            $changes = ['read_at' => $readAt, 'last_modify' => $readAt, 'last_modify_user' => '本人'];
            $table->where(['notification_id' => $id, 'staff_no' => 102, 'read_at' => null])->update($changes);
            self::assertSame(0, $db->affectedRows());
            $table->where(['notification_id' => $id, 'staff_no' => 101, 'read_at' => null])->update($changes);
            self::assertSame(1, $db->affectedRows());
            $table->where(['notification_id' => $id, 'staff_no' => 101, 'read_at' => null])
                ->update(['read_at' => '2027-01-01 10:00:00']);
            self::assertSame(0, $db->affectedRows());
            $read = $table->where('notification_id', $id)->get()->getRowArray();
            self::assertSame($readAt, $read['read_at']);
            self::assertSame($readAt, $read['last_modify']);
            self::assertSame('本人', $read['last_modify_user']);
            self::assertSame($data['create_date'], $read['create_date']);
            self::assertSame($data['create_user'], $read['create_user']);
            self::assertSame(1, $table->where('staff_no', 102)->where('read_at', null)->countAllResults());
            self::assertSame(7, (int) $db->query('SELECT id FROM fixture_existing_table')->getRow()->id);
        } finally {
            $db->query('DROP TABLE t_staff_notifications');
            $db->close();
        }
    }
}
