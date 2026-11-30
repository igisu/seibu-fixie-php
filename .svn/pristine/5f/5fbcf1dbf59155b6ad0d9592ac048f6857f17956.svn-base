<?php

namespace App\Entities\Data;

use App\Entities\BaseTranEntity;

/**
 * シフト設定（その時のマスタ保存）
 * t_shift_settings
 */
class TShiftSettings extends BaseTranEntity
{
   protected string $shift_ym;
   protected int $shift_type_cd;
   protected int $rev;
   protected string $target_date;
   protected int $ability_cd;
   protected int $week_type_cd;
   protected int $require_resource;
   protected int $require_ability_pt;
   protected int $sort;

   public function getTargetDateFormat(string $format)
   {
      return $this->_formatDateTime($this->target_date, $format);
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
}
