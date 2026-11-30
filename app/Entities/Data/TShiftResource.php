<?php

namespace App\Entities\Data;

use App\Entities\BaseTranEntity;

/**
 * シフトリソース
 * t_shift_resource
 */
class TShiftResource extends BaseTranEntity
{
   protected string $shift_create_no;
   protected string $shift_ym;
   protected int $rev;
   protected int $shift_type_cd;
   protected string $target_date;
   protected int $staff_no;
   protected int $ability_cd;
   protected int $ability_pt;

   public function getTargetDay(): int
   {
      return $this->_formatDateTime($this->target_date, "j");
   }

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

   /**
    * シフト番号を生成してセットする
    *
    * @return void
    */
   public function createShiftNo(): void
   {
      $ymd = $this->_formatDateTime($this->target_date, "Ymd");
      $this->shift_create_no = $this->shift_type_cd . $this->rev . $ymd . $this->staff_no . $this->ability_cd;
   }
}
