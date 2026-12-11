<?php

use App\Entities\Data\MStaff;
use App\Models\StaffListModel;
use CodeIgniter\Test\CIUnitTestCase;

final class StaffListTest extends CIUnitTestCase
{
    public function testActiveStaffFiltersAndCounts(): void
    {
        helper('enum');
        $db = db_connect();
        $prefix = $db->getPrefix();
        $db->setPrefix('');
        $db->transBegin();

        try {
            $db->query('CREATE TABLE m_staff (staff_no INT, staff_name TEXT, sort INT, disabled_flg INT)');
            $db->query('CREATE TABLE m_staff_shift (staff_no INT, shift_type_cd INT)');
            $db->query('CREATE TABLE m_staff_ability (staff_no INT, shift_type_cd INT)');
            $db->query("INSERT INTO m_staff VALUES (1, 'Alpha', 1, 0), (2, 'Alpine', 2, 0),
                (3, 'Beta', 3, 0), (4, 'Alpha', 4, 1)");
            $db->query('INSERT INTO m_staff_shift VALUES (100, 10)');
            $db->query('INSERT INTO m_staff_ability VALUES (1, 10), (1, 10), (2, 10), (3, 20), (4, 10)');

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
        } finally {
            $db->transRollback();
            $db->setPrefix($prefix);
        }
    }

    private function assertList(StaffListModel $model, array $staff, int $count): void
    {
        $model->doSearch();
        self::assertSame($staff, array_map(static fn (MStaff $row): int => (int) $row->staff_no, $model->getList()));
        self::assertSame($count, $model->getCount());
    }
}
