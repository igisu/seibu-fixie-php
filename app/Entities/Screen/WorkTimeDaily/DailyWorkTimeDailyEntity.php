<?php

namespace App\Entities\Screen\WorkTimeDaily;

use App\Entities\BaseEntity;
use DateTime;

class DailyWorkTimeDailyEntity extends BaseEntity
{

   /**
    * シフトタイプ
    *
    * @var array<int, DailyWorkTimeShiftTypeEntity>
    */
   protected array $shiftType = [];

   /**
    * 比較カレンダー（シフト勤務表日計＋エムフロー勤怠）
    *
    * @var array<DailyWorkTimeCompareCalendarEntity>
    */
   protected array $compareCalendar = [];

   /**
    * 週勤務時間アラート
    *
    * @var DailyWorkTimeWeeklyAlertEntity[]
    */
   protected array $weeklyAlerts = [];

   /**
    * 対象月（の初日）
    *
    * @var DateTime
    */
   private DateTime $targetMonth;

   /**
    * カレンダー情報
    * 
    * @var array<DailyWorkTimeCalendarEntity>
    */
   private array $calendar;

   /**
    * スタッフ情報
    * 
    * @var DailyWorkTimeStaffEntity
    */
   private DailyWorkTimeStaffEntity $staff;

   /**
    * 最小単位（分）
    *
    * @var integer
    */
   private int $minMinutes;

   /**
    * コンストラクタ
    *
    * @param array $calendar
    * @param DailyWorkTimeStaffEntity $staff
    * @param DateTime $targetMonth
    * @param integer $minMinutes
    */
   public function __construct(
      array $calendar,
      DailyWorkTimeStaffEntity $staff,
      DateTime $targetMonth,
      int $minMinutes = 10
   ) {
      $this->calendar = $calendar;
      $this->staff = $staff;
      $this->targetMonth = $targetMonth;
      $this->minMinutes = $minMinutes;
   }

   /**
    * シフトタイプと能力をセット
    *
    * @param array $shiftTypes
    * @return void
    */
   public function setShiftType(array $shiftTypes): void
   {
      foreach ($shiftTypes as $v) {
         // シフトタイプをセット
         if (!array_key_exists($v->shift_type_cd, $this->shiftType)) {
            $entity = new DailyWorkTimeShiftTypeEntity($this->calendar);
            $entity->fill($v);
            $this->shiftType[$v->shift_type_cd] = $entity;
         }

         //能力をセット
         $this->shiftType[$v->shift_type_cd]->setAbility($v);
      }
   }

   /**
    * 勤務表日計とエムフロー勤怠から比較カレンダーを作成する
    * 
    * @param array $emuflowData
    */
   public function setDailyWorkTimeSummary(?array $emuflowData): void
   {
      $this->compareCalendar = [];

      foreach ($this->calendar as $v) {
         $compare = new DailyWorkTimeCompareCalendarEntity();
         $compare->fill($v);
         $this->compareCalendar[$v->getDateTime()->format('Ymd')] = $compare;
      }

      //エムフローAPIのレスポンスから日のデータをセット
      if ($emuflowData && isset($emuflowData['weekly_work_times']) && is_array($emuflowData['weekly_work_times'])) {
         //週ごと
         foreach ($emuflowData['weekly_work_times'] as $week) {

            //週アラート用のオブジェクトの土台を作成しておく
            $weeklyAlert =  new DailyWorkTimeWeeklyAlertEntity();
            $weeklyAlert->fill($week);
            $weeklyAlert->limit_worktime = is_null($this->staff->weekly_standard_working_time) ? 0 : $this->staff->weekly_standard_working_time;

            //週オブジェトをセット
            $this->weeklyAlerts[] = $weeklyAlert;

            if (isset($week['daily_work_times']) && is_array($week['daily_work_times'])) {
               //日ごと
               foreach ($week['daily_work_times'] as $daily) {
                  $dateKey = (new DateTime($daily['working_day']))->format('Ymd');
                  if (isset($this->compareCalendar[$dateKey])) {
                     $this->compareCalendar[$dateKey]->work_time = $daily['worktime'];
                     $this->compareCalendar[$dateKey]->working_flg = $daily['actual_working_flg'];
                  }
               }
            }
         }
      }

      //シフト予定の日計をセット
      foreach ($this->shiftType as $shiftType) {
         foreach ($shiftType->shiftAbility as $ability) {
            foreach ($ability->calendar as $cal) {
               //専用計算関数で加算していく
               $this->compareCalendar[$cal->getDateTime()->format('Ymd')]->planned_total_time = uTimeAddition(
                  $this->compareCalendar[$cal->getDateTime()->format('Ymd')]->planned_total_time,
                  $cal->getShiftWorkTime()
               );
            }
         }
      }

      //週ごとのオブジェクトにシフトの採用勤務時間をセット
      foreach ($this->compareCalendar as $cal) {
         $targetDate = clone $cal->getDateTime();
         $targetDate->setTime(0, 0, 0);

         foreach ($this->weeklyAlerts as $weeklyAlert) {
            $startDate = new DateTime($weeklyAlert->work_start_date);
            $startDate->setTime(0, 0, 0);
            $endDate = new DateTime($weeklyAlert->work_end_date);
            $endDate->setTime(0, 0, 0);

            //週範囲に入っていれば
            if ($startDate <= $targetDate && $targetDate <= $endDate) {
               //専用計算関数で加算していく
               $weeklyAlert->worktime = uTimeAddition(
                  $weeklyAlert->worktime,
                  $cal->getFinalWorkTime(),
                  $this->minMinutes
               );
            }
         }
      }
   }

   /**
    * トータル能力数を取得
    *
    * @return integer
    */
   public function getAbilityTotalCount(): int
   {
      $count = 0;

      foreach ($this->shiftType as $shiftType) {
         $count += count($shiftType->shiftAbility);
      }

      return $count;
   }

   /**
    * 対象年月のトータル採用勤務時間（予定含む）を取得する
    *
    * @return string
    */
   public function getMonthTotalWorkTime(): string
   {
      $result = 0;
      foreach ($this->compareCalendar as $cal) {
         if ($cal->getDateTime()->format('Ym') !== $this->targetMonth->format('Ym')) {
            continue;
         }
         $result = uTimeAddition(
            $result,
            $cal->getFinalWorkTime(),
            $this->minMinutes
         );
      }

      return number_format($result, 1);
   }

   /**
    * 対象年月のトータル実働時間（現在より未来は含まない）を取得する
    *
    * @return string
    */
   public function getMonthTotalActualWorkTime(): string
   {
      $result = 0;

      foreach ($this->compareCalendar as $cal) {
         if ($cal->getDateTime()->format('Ym') !== $this->targetMonth->format('Ym')) {
            continue;
         }
         $result = uTimeAddition(
            $result,
            $cal->getWorkTimePastOnly(),
            $this->minMinutes
         );
      }


      return number_format($result, 1);
   }
}
