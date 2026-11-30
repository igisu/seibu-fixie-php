<?php

namespace App\Entities\Screen\WorkTimeDaily;

use App\Entities\BaseEntity;

class DailyWorkTimeWeeklyAlertEntity extends BaseEntity
{
   /**
    * 週開始日
    *
    * @var string
    */
   protected string $work_start_date;

   /**
    * 週終了日
    *
    * @var string
    */
   protected string $work_end_date;

   /**
    * 週勤務時間合計（実績）
    *
    * @var float
    */
   protected float $worktime = 0.0;

   /**
    * 個人ごとの週勤務時間制限
    *
    * @var float
    */
   protected float $limit_worktime = 0.0;

   public function getStartDate(?string $format): string
   {
      return $this->_formatDateTime($this->work_start_date, $format);
   }

   public function getEndDate(?string $format): string
   {
      return $this->_formatDateTime($this->work_end_date, $format);
   }

   public function getWorkTime(): float
   {
      return $this->worktime;
   }

   /**
    * 上限を超えているか
    *
    * @return boolean
    */
   public function isOver(): bool
   {
      //設定がなければ上限を超えていないとみなす
      if (!$this->limit_worktime) {
         return false;
      }

      return $this->worktime > $this->limit_worktime;
   }

   public function getClassName(): string
   {
      return $this->isOver() ? 'limit-over' : '';
   }
}
