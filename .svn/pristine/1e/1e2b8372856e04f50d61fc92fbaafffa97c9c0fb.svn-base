<?php

namespace App\Entities\Data;

use App\Entities\BaseTranEntity;
use DateTime;

/**
 * シフト
 * t_shift
 */
class TShift extends BaseTranEntity
{
   protected string $shift_ym;
   protected int $shift_type_cd;
   protected int $rev;
   protected ?string $shift_name;
   // TODO open_flg追加で必要になる変更点を編集する
   protected int $open_flg = 0;
   protected int $disabled_flg = 0;

   /**
    * フォーマットされたシフト年月を取得する
    *
    * @param string|null $format
    * @return string
    */
   public function getShiftYmFormat(string $format = null): string
   {
      $dt = uGetDateForYmString($this->shift_ym);
      return $this->_formatDateTime($dt->format('Y-m-d'), $format);
   }

   /**
    * シフト年を取得する
    *
    * @return integer
    */
   public function getShiftYear(): int
   {
      $dt = uGetDateForYmString($this->shift_ym);
      return $dt->format('Y');
   }

   public function isOpen()
   {
      if (!$this->open_flg == 1) {
         return false;
      }
      return true;
   }

   /**
    * シフト年月を文字列のまま取得
    */
   public function getShiftYm()
   {
      return $this->shift_ym;
   }
}
