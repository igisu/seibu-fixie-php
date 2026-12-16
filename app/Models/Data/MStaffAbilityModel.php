<?php

namespace App\Models\Data;

use App\Entities\Data\MStaffAbility;
use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;

class MStaffAbilityModel extends BaseModel
{
   private string $table = 'm_staff_ability';
   private BaseBuilder $builder;

   public function __construct()
   {
      parent::__construct();
      $this->builder = $this->db->table($this->table);
   }

   /**
    * スタッフ能力リストを取得する
    *
    * @param array $where 条件
    * @param integer|null $limit 取得件数
    * @param integer|null $offset オフセット
    * @return array
    */
   public function list(array $where = [], ?string $orderby = 'sort', ?string $sort = 'asc', ?int $limit = null, ?int $offset = null): array
   {
      //条件を設定
      if ($where) {
         $this->builder->where($where);
      }

      //並び順
      if (is_string($orderby) && is_string($sort)) {
         $this->builder->orderBy($orderby, $sort);
      }

      //取得数を設定
      if (is_numeric($limit) && is_numeric($offset)) {
         $this->builder->limit($limit, $offset);
      }

      //クエリ実行
      $query = $this->builder->get();

      $result = [];
      foreach ($query->getResult() as $v) {
         $mstaffAbility = new MStaffAbility();
         $mstaffAbility->fill($v);

         $result[] = $mstaffAbility;
      }

      return $result;
   }

   /**
    * 総件数を取得する
    *
    * @param array $where
    * @return integer
    */
   public function count(array $where = []): int
   {
      //条件を設定
      if ($where) {
         $this->builder->where($where);
      }

      $query = $this->builder->get();

      return $query->getNumRows();
   }

   /**
    * スタッフ能力を1件取得する
    *
    * @param array $where 条件
    * @return MStaffAbility|null
    */
   public function read(array $where = []): ?MStaffAbility
   {

      //条件を設定
      if ($where) {
         $this->builder->where($where);
      }

      //クエリ実行
      $query = $this->builder->get();
      $row = $query->getRow();

      if (!$row) {
         return null;
      }

      $staffAbility = new MStaffAbility();
      $staffAbility->fill($row);

      return $staffAbility;
   }

   /**
    * スタッフ能力を追加する
    *
    * @param MStaffAbility $staffAbility 追加するスタッフ能力
    * @return boolean
    */
   public function add(MStaffAbility $staffAbility): bool
   {
      return $this->builder->insert($staffAbility->toArray());
   }

   /**
    * スタッフ能力を編集する
    *
    * @param MStaffAbility $staffAbility 編集対象スタッフ能力
    * @return boolean
    */
   public function edit(MStaffAbility $staffAbility): bool
   {
      return $this->builder->update($staffAbility->toArray(), [
         'staff_no' => $staffAbility->staff_no,
         'shift_type_cd' => $staffAbility->shift_type_cd,
         'ability_cd' => $staffAbility->ability_cd,
      ]);
   }

   /**
    * リプレイス
    *
    * @param MStaffAbility $staffAbility
    * @return boolean
    */
   public function replace(MStaffAbility $staffAbility): bool
   {
      return $this->builder->replace($staffAbility->toArray());
   }

   /**
    * スタッフ能力を1件削除する
    *
    * @param MStaffAbility $staffAbility 削除対象スタッフ能力
    * @return boolean
    */
   public function remove(MStaffAbility $staffAbility): bool
   {
      return $this->builder->delete([
         'staff_no' => $staffAbility->staff_no,
         'shift_type_cd' => $staffAbility->shift_type_cd,
         'ability_cd' => $staffAbility->ability_cd,
      ]);
   }

   /**
    * スタッフ能力を複数削除する
    *
    * @param array $where
    * @return boolean
    */
   public function removeWhere(array $where): bool
   {
      return $this->builder->delete($where);
   }
}
