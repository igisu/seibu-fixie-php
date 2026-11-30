<?php

namespace App\Models\Data;

use App\Entities\Data\MStaffShift;
use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;
use DateTime;

/**
 * 担当シフトマスタ
 */
class MStaffShiftModel extends BaseModel
{
   private string $table = 'm_staff_shift';
   private BaseBuilder $builder;

   public function __construct()
   {
      parent::__construct();
      $this->builder = $this->db->table($this->table);
   }

   /**
    * 担当シフトを追加する
    *
    * @param MStaffShift $data 追加する担当シフト
    * @return boolean
    */
   public function add(MStaffShift $data): bool
   {
      //登録
      return $this->builder->insert($data->toArray());
   }

   /**
    * 担当シフトを削除する
    *
    * @param MStaffShift $data 削除対象担当シフト
    * @return boolean
    */
   public function remove(int $staffNo): bool
   {
      return $this->builder->delete(['staff_no' => $staffNo]);
   }

   public function removeWhere(array $where): bool
   {
      return $this->builder->delete($where);
   }
}
