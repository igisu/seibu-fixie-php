<?php

namespace App\Entities\Screen\WorkTimeDaily;

class DailyWorkTimeShiftCalendarEntity extends DailyWorkTimeCalendarEntity
{
   /**
    * シフトに入っているかどうか
    *
    * @var boolean
    */
   protected bool $isShift = false;

   /**
    * 勤務時間
    *
    * @var string
    */
   protected string $work_time = "0.0";

   /**
    * シフトの有無を表示
    *
    * @return string
    */
   public function getShiftDisplay(): string
   {
      return $this->isShift ? "〇" : "×";
   }

   /**
    * 勤務予定時間を取得
    *
    * @return string
    */
   public function getShiftWorkTime(): string
   {
      return $this->isShift ? $this->work_time : "0.0";
   }

   /**
    * クラス名を付与
    *
    * @return string
    */
   public function isShiftClassName(): string
   {
      return $this->isShift ? "work" : "";
   }
}
