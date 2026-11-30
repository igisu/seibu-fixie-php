<?php

namespace App\Entities\Screen\WorkTime;

use App\Entities\BaseEntity;
use DateTime;

class WeeklyWorkTimeEntity extends BaseEntity
{
   /**
    * 週開始日
    */
   protected ?DateTime $week_start_date;

   /**
    * 週終了日
    */
   protected ?DateTime $week_end_date;

   /**
    * 実働勤務時間
    */
   protected float $worktime = 0;

   /**
    * 推定勤務時間
    */
   protected float $assumed_work_time = 0;

   /**
    * コンストラクタ
    */
   public function __construct(DateTime $start_date, DateTime $end_date)
   {
      $this->week_start_date = $start_date;
      $this->week_end_date = $end_date;
   }

   public function setData(array $data)
   {
      if (!$data || !is_array($data) || count($data) == 0) return;

      if (array_key_exists('week_start_date', $data)) {
         $this->week_start_date = (uCheckDate($data['week_start_date'])) ? DateTime::createFromFormat('Y-m-d', $data['week_start_date']) : null;
      }

      if (array_key_exists('week_end_date', $data)) {
         $this->week_end_date = (uCheckDate($data['week_end_date'])) ? DateTime::createFromFormat('Y-m-d', $data['week_end_date']) : null;
      }

      if (array_key_exists('worktime', $data)) {
         $this->worktime = $data['worktime'];
         $this->assumed_work_time = $data['worktime'];
      }
   }

   public function setWeekRange(DateTime $start_date, DateTime $end_date)
   {
      $this->week_start_date = $start_date;
      $this->week_end_date = $end_date;
   }

   /**
    * 表示年月をセット
    */
   public function setYm(string $ym)
   {
      $this->ym = $ym;
   }

   /**
    * 実働勤務時間を取得
    */
   public function getWorkTime()
   {
      return $this->worktime;
   }

   /**
    * 推定勤務時間を取得
    */
   public function getAssumedWorkTime()
   {
      return $this->assumed_work_time;
   }

   /**
    * 実働勤務時間が存在するか
    */
   public function getTodayWorkExist(): bool
   {
      return $this->today_work_exist == 1;
   }
}
