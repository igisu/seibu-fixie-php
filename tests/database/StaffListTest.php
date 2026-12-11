<?php

use App\Entities\Data\MStaff;
use App\Models\StaffListModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

final class StaffListTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testActiveStaffFiltersAndCounts(): void
    {
        helper('enum');
        $db = db_connect();
        $prefix = $db->getPrefix();
        $db->setPrefix('');
        $db->transBegin();

        try {
            $db->query("CREATE TABLE m_staff (staff_no INT, staff_name TEXT, sort INT, disabled_flg INT, create_date TEXT DEFAULT '2026-12-11 00:00:00', last_modify TEXT DEFAULT '2026-12-11 00:00:00')");
            $db->query('CREATE TABLE m_staff_shift (staff_no INT, shift_type_cd INT)');
            $db->query('CREATE TABLE t_auth (auth_key TEXT, staff_no INT, reauth_date TEXT)');
            $db->table('t_auth')->insert(['auth_key' => 'fixture-session', 'staff_no' => 1, 'reauth_date' => date('Y-m-d H:i:s')]);
            $db->query('CREATE TABLE m_staff_ability (staff_no INT, shift_type_cd INT, ability_cd INT,
                ability_pt INT, priority INT, assign_rate INT, min_assign_count INT,
                create_date TEXT, create_user TEXT, last_modify TEXT, last_modify_user TEXT)');
            $db->query('CREATE TABLE m_shift_type (shift_type_cd INT, shift_type_name TEXT, sort INT, assign_method INT, multi_flg INT)');
            $db->query('CREATE TABLE m_shift_ability (shift_type_cd INT, ability_cd INT, ability_name TEXT, sort INT)');
            $db->query('CREATE TABLE m_staff_request (staff_no INT, request_date TEXT)');
            $db->query('CREATE TABLE m_staff_exclusion (staff_no_a INT, staff_no_b INT)');
            $db->query("INSERT INTO m_staff (staff_no, staff_name, sort, disabled_flg) VALUES (1, 'Alpha', 1, 0), (2, 'Alpine', 2, 0),
                (3, 'Beta', 3, 0), (4, 'Alpha', 4, 1)");
            $db->query('INSERT INTO m_staff_shift VALUES (100, 10)');
            $db->query('INSERT INTO m_staff_ability (staff_no, shift_type_cd) VALUES (1, 10), (1, 10), (2, 10), (3, 20), (4, 10)');

            $manager = new MStaff();
            $manager->staff_no = 100;
            $assigned = new StaffListModel($manager);
            $assigned->setCondition([]);
            self::assertTrue($assigned->getCondition()->assigned_shift_type_flg);
            $this->assertList($assigned, [1, 2], 2);

            $assigned->setCondition(['assigned_shift_type_flg' => '0']);
            self::assertFalse($assigned->getCondition()->assigned_shift_type_flg);
            $this->assertList($assigned, [1, 2, 3], 3);

            $assigned->setCondition(['assigned_shift_type_flg' => '0', 'staff_name' => 'Al', 'sort' => 'desc']);
            $this->assertList($assigned, [2, 1], 2);
            $assigned->setCondition(['assigned_shift_type_flg' => '0', 'page' => '2']);
            $this->assertList($assigned, [], 2);

            $manager->staff_no = 101;
            $unassigned = new StaffListModel($manager);
            $this->assertList($unassigned, [1, 2, 3], 3);

            $db->query('INSERT INTO m_staff_shift VALUES (1, 10)');
            $this->withSession(['authKey' => 'fixture-session'])->get('staff')
                ->assertDontSee('Beta');

            $conditions = ['staff_name' => 'a', 'assigned_shift_type_flg' => '0',
                'sort_key' => 'staff_name', 'sort' => 'asc', 'page' => '2'];
            $_ENV['fixie.perPage'] = '2';
            $previousGet = $_GET;
            try {
                $search = array_diff_key($conditions, ['page' => true]);
                // CI4のページャーはリクエストモックと別に $_GET を読む。
                $_GET = $search;
                \Config\Services::resetSingle('pager');
                $firstPage = $this->withSession()->get('staff', $search);
                $pagerUrl = $this->linkContaining($firstPage->response()->getBody(), 'page=2', 'page-link');
                parse_str(parse_url($pagerUrl, PHP_URL_QUERY), $pageConditions);
                self::assertSame($conditions, $pageConditions);

                $list = $this->withSession()->get('staff', $pageConditions);
                $list->assertSee('Beta');
                $detailUrl = $this->linkContaining($list->response()->getBody(), 'staff/detail/3');
                parse_str(parse_url($detailUrl, PHP_URL_QUERY), $detailConditions);
                self::assertSame($conditions, $detailConditions);

                $detail = $this->withSession()->get('staff/detail/3', $detailConditions);
                $detail->assertOK();
                $activeTab = $this->linkContaining($detail->response()->getBody(), 'staff/detail/3', 'nav-link active');
                self::assertSame($detailUrl, $activeTab);
                $editTab = $this->linkContaining($detail->response()->getBody(), 'staff/edit/3');
                self::assertNull(parse_url($editTab, PHP_URL_QUERY));
                $backUrl = $this->linkContaining($detail->response()->getBody(), 'staff?', 'btn-back');
                parse_str(parse_url($backUrl, PHP_URL_QUERY), $backConditions);
                self::assertSame($conditions, $backConditions);
                $this->withSession()->get('staff', $backConditions)->assertSee('Beta');

                // 画面上のメニューとクリアは、条件のない一覧URLを開く。
                $reset = $this->withSession()->get('staff');
                $reset->assertDontSee('Beta');
                self::assertMatchesRegularExpression('/id="input-assigned-shift-type-flg"\s+checked/', $reset->response()->getBody());
                self::assertNull(session('staffListCondition:1'));

                $legacy = array_diff_key($search, ['assigned_shift_type_flg' => true]);
                $legacyList = $this->withSession()->get('staff', $legacy);
                self::assertMatchesRegularExpression('/id="input-assigned-shift-type-flg"\s+checked/', $legacyList->response()->getBody());
                $this->withSession()->get('staff', ['staff_name' => ['bad'], 'sort_key' => ['bad']])->assertOK();
                $this->withSession()->get('staff', ['page' => (string) PHP_INT_MAX])->assertOK();

                $_ENV['fixie.perPage'] = '1';
                $on = array_replace($conditions, ['assigned_shift_type_flg' => '1']);
                $list = $this->withSession()->get('staff', $on);
                $list->assertSee('Alpine');
                $detailUrl = $this->linkContaining($list->response()->getBody(), 'staff/detail/2');
                parse_str(parse_url($detailUrl, PHP_URL_QUERY), $detailConditions);
                $detail = $this->withSession()->get('staff/detail/2', $detailConditions);
                $backUrl = $this->linkContaining($detail->response()->getBody(), 'staff?', 'btn-back');
                parse_str(parse_url($backUrl, PHP_URL_QUERY), $backConditions);
                self::assertSame($on, $backConditions);
                $this->withSession()->get('staff', $backConditions)->assertSee('Alpine');

                $_ENV['fixie.perPage'] = '2';
                $db->query('UPDATE m_staff SET disabled_flg = 1 WHERE staff_no = 3');
                $list = $this->withSession()->get('staff', $conditions);
                $list->assertDontSee('Alpine');
                $list->assertDontSee('Beta');

                $db->query("WITH RECURSIVE fixture_staff(n) AS (
                    SELECT 10 UNION ALL SELECT n + 1 FROM fixture_staff WHERE n < 1007
                ) INSERT INTO m_staff (staff_no, staff_name, sort, disabled_flg)
                    SELECT n, 'Fixture', n, 0 FROM fixture_staff");
                $this->withSession()->get('staff', ['assigned_shift_type_flg' => '0'])->assertSee('1,000');
            } finally {
                $_GET = $previousGet;
                unset($_ENV['fixie.perPage']);
            }
        } finally {
            $db->transRollback();
            $db->setPrefix($prefix);
        }
    }

    private function linkContaining(string $html, string $path, string $class = ''): string
    {
        $document = new DOMDocument();
        $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
        foreach ($document->getElementsByTagName('a') as $link) {
            $url = $link->getAttribute('href');
            if (str_contains($url, $path) && str_contains($link->getAttribute('class'), $class)) {
                return $url;
            }
        }

        self::fail('Expected link containing ' . $path);
    }

    private function assertList(StaffListModel $model, array $staff, int $count): void
    {
        $model->doSearch();
        self::assertSame($staff, array_map(static fn (MStaff $row): int => (int) $row->staff_no, $model->getList()));
        self::assertSame($count, $model->getCount());
    }
}
