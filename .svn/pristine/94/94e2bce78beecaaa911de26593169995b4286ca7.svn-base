<?php

namespace App\Entities\Data;

use App\Entities\BaseTranEntity;

/**
 * 対応スタッフ（その時のマスタ保存）
 * t_shift_staff
 */
class TShiftStaff extends BaseTranEntity
{
   protected string $shift_ym;
   protected int $shift_type_cd;
   protected int $rev;
   protected int $staff_no;
   protected int $ability_cd;
   protected string $staff_name;
   protected int $ability_pt;
   protected int $priority;
   protected int $sort;

   /**
    * シフトヘッダをセットする
    *
    * @param TShift $tShift
    * @return void
    */
   public function setShiftHeader(TShift $tShift): void
   {
      $this->shift_ym = $tShift->shift_ym;
      $this->shift_type_cd = $tShift->shift_type_cd;
      $this->rev = $tShift->rev;
   }
}
