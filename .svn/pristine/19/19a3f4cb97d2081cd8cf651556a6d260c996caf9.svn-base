<?php

namespace App\Models\Data;

use App\Entities\Data\MStaffExclusion;
use App\Entities\Data\MStaffShift;
use App\Entities\Screen\ExcludedStaff;
use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;
use DateTime;

/**
 * 相性マスタ
 */
class MStaffExclusionModel extends BaseModel
{
   private string $table = 'm_staff_exclusion';
   private BaseBuilder $builder;

   public function __construct()
   {
      parent::__construct();
      $this->builder = $this->db->table($this->table);
   }

   /**
    * 同日シフト割り当てを避けるスタッフの組を追加する
    *
    * @param MStaffExclusion $data 追加する担当シフト
    * @return boolean
    */
   public function add(MStaffExclusion $data): bool
   {
      //登録
      return $this->builder->insert($data->toArray());
   }

   /**
    * スタッフ相性テーブルから該当スタッフのデータを全消去
    *
    * @param int $staffNo 該当スタッフNo
    * @return boolean
    */
   public function remove(int $staffNo): bool
   {
      return ($this->builder->delete(['staff_no_a' => $staffNo])) && ($this->builder->delete(['staff_no_b' => $staffNo]));
   }

   public function removeWhere(array $where): bool
   {
      return $this->builder->delete($where);
   }
}
