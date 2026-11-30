<?php

namespace App\Entities\Screen\ShiftDetail;

use App\Entities\BaseEntity;
use DateTime;

class TargetMonthWeeklyWorkTimeEntity extends BaseEntity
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
    * 当日勤務有無
    */
   protected int $today_work_exist = 0;

   /**
    * 実働勤務時間
    */
   protected float $worktime = 0;

   /**
    * 他シフト勤務時間
    */
   protected float $other_worktime = 0;

   /**
    * 予定勤務時間
    */
   protected float $planned_worktime = 0;

   /**
    * 推定勤務時間
    */
   protected float $estimated_worktime = 0;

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
         $this->worktime = uTimeAddition($this->worktime, $data['worktime']);
         $this->estimated_worktime = uTimeAddition($this->estimated_worktime, $data['worktime']);
      }
   }

   /**
    * 実働勤務時間が超過しているか
    */
   public function isWorktimeOver(?float $weekly_standard)
   {
      return $weekly_standard && $this->worktime > $weekly_standard;
   }

   /**
    * 予定勤務時間をセットしてエラーを判定
    */
   public function setPlannedData(float $data)
   {
      // 予定勤務時間を加算する      
      $this->planned_worktime = uTimeAddition($this->planned_worktime, $data);

      // return $data->planned_work_time;
   }

   /**
    * 予定勤務時間が超過しているか
    */
   public function isPlannedOver(?float $weekly_standard)
   {
      return $weekly_standard && $this->planned_worktime > $weekly_standard;
   }

   /**
    * 他シフト予定勤務時間をセットしてエラーを判定
    */
   public function setOtherPlannedData(float $data)
   {
      // 予定勤務時間を加算する
      $this->other_worktime = uTimeAddition($this->other_worktime, $data);

      // return $data->planned_work_time;
   }

   /**
    * 他シフト予定勤務時間が超過しているか
    */
   public function isOtherPlannedOver(?float $weekly_standard)
   {
      return $weekly_standard && $this->other_worktime > $weekly_standard;
   }

   /**
    * 推定勤務時間をセットしてエラーを判定
    */
   public function setEstimatedWorktime(float $data)
   {
      // 推定勤務時間を加算する
      $this->estimated_worktime = uTimeAddition($this->estimated_worktime, $data);

      // return $data->planned_work_time;
   }

   /**
    * 推定勤務時間が超過しているか
    */
   public function isEstimatedOver(?float $weekly_standard)
   {
      return $weekly_standard && $this->estimated_worktime > $weekly_standard;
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
}
