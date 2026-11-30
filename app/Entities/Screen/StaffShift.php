<?php

namespace App\Entities\Screen;

use App\Entities\BaseEntity;

class StaffShift extends BaseEntity
{
   protected int $shift_type_cd;
   protected string $shift_type_name;
   protected int $multi_flg;
   protected int $assign_method;
   protected int $sort;
   protected ?int $on_shift;

   /**
    * 担当シフトを見つける
    *
    * @return boolean
    */
   public function isOnShift(): bool
   {
      if (is_numeric($this->on_shift)) {
         return true;
      }

      return false;
   }

   /**
    * マルチフラグからシフトタイプモードを表示
    *
    * @return string
    */
   public function getModeName(): string
   {
      $eShiftTypeMode = eShiftTypeMode();

      if (array_key_exists($this->multi_flg, $eShiftTypeMode)) {
         return $eShiftTypeMode[$this->multi_flg];
      }

      return "--";
   }

   /**
    * 割当方法からを表示
    *
    * @return string
    */
   public function getAssignMethod(): string
   {
      $eAssignMethod = eShiftTypeAssignMethod();

      if (array_key_exists($this->assign_method, $eAssignMethod)) {
         return $eAssignMethod[$this->assign_method];
      }

      return "--";
   }
}
