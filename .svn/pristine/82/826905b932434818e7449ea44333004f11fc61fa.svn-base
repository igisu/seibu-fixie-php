<?php

namespace App\Entities\Screen\WorkTimeDaily;

use DateTime;

class DailyWorkTimeCompareCalendarEntity extends DailyWorkTimeCalendarEntity
{
   /**
    * シフト予定勤務時間
    *
    * @var float
    */
   protected float $planned_total_time = 0.0;

   /**
    * 実績勤務時間
    *
    * @var float
    */
   protected float $work_time = 0.0;

   /**
    * 勤務フラグ
    *
    * @var int
    */
   protected int $working_flg = 0;

   public function getWorkTime(): string
   {
      return number_format($this->work_time, 1);
   }

   /**
    * 実際の勤務時間（過去のみ）
    *
    * @return string
    */
   public function getWorkTimePastOnly(): string
   {
      //本日を求める
      $today = new DateTime();
      $today->setTime(0, 0, 0);

      // 今日を含めた過去の場合、かつ実績があれば実績を採用
      if ($this->working_flg == 1 && $this->getDateTime() <= $today) {
         return number_format($this->work_time, 1);
      }

      return "0.0";
   }

   public function getWorkClassName(): string
   {
      return $this->working_flg === 1 ? 'actual' : '';
   }



   /**
    * 採用勤務時間
    *
    * @return string
    */
   public function getFinalWorkTime(): string
   {
      //本日を求める
      $today = new DateTime();
      $today->setTime(0, 0, 0);

      // 今日を含めた過去の場合、かつ実績があれば実績を採用
      if ($this->working_flg == 1 && $this->getDateTime() <= $today) {
         return number_format($this->work_time, 1);
      }

      // 現在よりも過去の場合は（シフトがあったとしても）実績がなければ0とする
      if ($today > $this->getDateTime()) {
         return "0.0";
      }

      // 上記以外の場合は予定（シフト時間）を採用する
      return number_format($this->planned_total_time, 1);
   }
}
