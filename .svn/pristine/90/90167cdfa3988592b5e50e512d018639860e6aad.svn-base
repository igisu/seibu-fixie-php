<?php

namespace App\Entities\Screen\WorkTime;

use App\Entities\BaseEntity;
use App\Entities\Screen\WorkTime\MonthlyWorkTimeDetailEntity;

use DateTime;

class MonthlyWorkTimeEntity extends BaseEntity
{
   public int $shift_staff_no;
   public string $shift_staff_name;
   public ?float $weekly_standard_working_time = null;
   public ?string $attendance_staff_no = null;
   public int $social_insurance_flg = 0;
   public int $attendance_staff_exist = 0;

   /**
    * @var list<MonthlyWorkTimeDetailEntity>
    */
   public array $monthly_work_times = [];

   /**
    * コンストラクタ
    *
    */
   public function __construct(DateTime $startDate, DateTime $endDate)
   {
      $this->initMonthlyWorkTimes($startDate, $endDate);
   }

   public function setData(array $data)
   {
      // 異常なデータが来た場合にはなにもしない
      if (!$data || !is_array($data) || count($data) == 0) return;

      if (array_key_exists('shift_staff_no', $data)) {
         $this->shift_staff_no = $data['shift_staff_no'];
      }

      if (array_key_exists('shift_staff_name', $data)) {
         $this->shift_staff_name = $data['shift_staff_name'];
      }

      if (array_key_exists('weekly_standard_working_time', $data)) {
         $this->weekly_standard_working_time = $data['weekly_standard_working_time'];
      }

      if (array_key_exists('attendance_staff_no', $data)) {
         $this->attendance_staff_no = $data['attendance_staff_no'];
      }

      if (array_key_exists('social_insurance_flg', $data)) {
         $this->social_insurance_flg = $data['social_insurance_flg'];
      }

      if (array_key_exists('attendance_staff_exist', $data)) {
         $this->attendance_staff_exist = $data['attendance_staff_exist'];
      }

      if (array_key_exists('monthly_work_times', $data)) {
         foreach ($data['monthly_work_times'] as $v) {

            // 該当年月の月別勤務時間データがあれば、そのデータを上書きする
            $target = current(array_values(
               array_filter(
                  $this->monthly_work_times,
                  function ($item) use ($v) {
                     return $item->ym == $v['ym'];
                  }
               )
            ));

            if (!empty($target)) {
               $target->setData($v);
            }
         }
      }
   }

   /**
    * 勤務時間データを初期化する
    * @param DateTime $startDate 対象年月範囲の開始月の初日
    * @param DateTime $endDate 対象年月範囲の最終月の初日
    */
   public function initMonthlyWorkTimes(DateTime $startDate, DateTime $endDate)
   {
      // 対象年月開始の初日と、対象年月終了の初日
      $current_date = clone $startDate;
      $end_date_clone = clone $endDate;

      // 現在月の最終日
      $lastDayOfCurrentMonth = clone $current_date;

      // 週の初日
      $week_start_date = clone $current_date;
      // 週の末日
      $week_end_date = clone $current_date;

      while ($current_date <= $end_date_clone) {

         // 現在月から、その月の最終日を求める
         $lastDayOfCurrentMonth->modify('last day of this month');

         // その月の週集計始まりと週集計終わりの日を求める
         // 集計始まり(月曜)
         $week_start_date = clone $current_date;
         $week_start_date->modify('Monday this week');
         // 集計終わり(日曜)
         $week_end_date = clone $current_date;
         $week_end_date->modify('last day of this month');
         if ($week_end_date->format('w') != 0) {
            $week_end_date->modify('Monday this week');
            $week_end_date->modify('-1 day');
         }

         // その週の週別勤務時間データを初期化
         $monthlyWorkTimeDetailEntity = new MonthlyWorkTimeDetailEntity($week_start_date, $week_end_date);
         $monthlyWorkTimeDetailEntity->ym = $current_date->format('Ym');

         $this->monthly_work_times[] = $monthlyWorkTimeDetailEntity;

         // 一週間移動する
         $current_date->modify('+1 month');
      }
   }

   /**
    * スタッフ名を取得
    */
   public function getStaffName()
   {
      return $this->shift_staff_name;
   }

   /**
    * 勤怠スタッフコードを取得
    */
   public function getAttendanceStaffNo()
   {
      return $this->attendance_staff_no;
   }

   /**
    * 勤怠スタッフ連携データが存在するか
    */
   public function isAttendanceStaffExist(): bool
   {
      return $this->attendance_staff_exist == 1;
   }

   /**
    * 社会保険加入済みか
    */
   public function isSocialInsuranceJoined(): bool
   {
      return $this->social_insurance_flg == 1;
   }

   /**
    * 週基準勤務時間を取得
    */
   public function getStandardTime(): ?float
   {
      return $this->weekly_standard_working_time;
   }

   /**
    * 実働勤務時間を反映する
    */
   public function applyActualWorkTime()
   {
      // 1月分ずつのループ
      foreach ($this->monthly_work_times as $workTime) {

         foreach ($workTime->weekly_work_times as $weeklyWorkTime) {
            // 現在の段階で実働時間が超過していた場合
            if (
               $this->weekly_standard_working_time !== null
               && $weeklyWorkTime->worktime >= $this->weekly_standard_working_time
            ) {
               $workTime->is_overworked = true;
               $workTime->will_overwork = true;
            }
         }
      }
   }

   /**
    * 実働時間の時点で基準勤務時間を超えていた場合には、警告を表示
    */
   // public function updateAssumedWorkTime()
   // {
   //    // 1月分ずつのループ
   //    foreach ($this->monthly_work_times as $workTime) {

   //       // 各週のループ
   //       foreach ($workTime->weekly_work_times as $weeklyWorkTime) {

   //          // 各週の実働時間が超えていたら警告
   //          if (
   //             !$this->isSocialInsuranceJoined()
   //             && $this->weekly_standard_working_time !== null
   //             && $weeklyWorkTime->worktime >= $this->weekly_standard_working_time
   //          ) {
   //             $workTime->is_overworked = true;
   //             $workTime->will_overwork = true;
   //          }
   //       }
   //    }
   // }

   /**
    * 予定勤務時間を実働時間に反映し、基準勤務時間の超過を判定する
    */
   public function applyPlannedWorkTime(array $plannedWorkTimes): void
   {

      // 月別勤務時間
      foreach ($this->monthly_work_times as $workTime) {

         // ① 月別推定勤務時間の加算
         foreach ($plannedWorkTimes as $plannedEntity) {

            if ($plannedEntity->target_ym != $workTime->ym) {
               continue;
            }

            // 今日の実働が存在する場合、今日の予定は加算しない
            if (
               $workTime->getTodayWorkExist()
               && $plannedEntity->target_date->format('Ymd') === date('Ymd')
            ) {
               continue;
            }

            $workTime->assumed_work_time = uTimeAddition($workTime->assumed_work_time, $plannedEntity->planned_work_time);
         }

         // ② 週別勤務時間
         foreach ($workTime->weekly_work_times as $weeklyWorkTime) {

            // 実働時間の超過判定
            if (
               $this->weekly_standard_working_time !== null
               && $weeklyWorkTime->worktime > $this->weekly_standard_working_time
            ) {
               $workTime->is_overworked = true;
            }

            // 同じ週の予定勤務時間を加算
            foreach ($plannedWorkTimes as $plannedEntity) {

               if (
                  $plannedEntity->week_start_date->format('Ymd') !== $weeklyWorkTime->week_start_date->format('Ymd')
               ) {
                  continue;
               }

               // 今日の実働が存在する場合、今日の予定は加算しない
               if (
                  $workTime->getTodayWorkExist() && $plannedEntity->target_date->format('Ymd') === date('Ymd')
               ) {
                  continue;
               }

               // $weeklyWorkTime->assumed_work_time += $plannedEntity->planned_work_time;
               $weeklyWorkTime->assumed_work_time = uTimeAddition($weeklyWorkTime->assumed_work_time, $plannedEntity->planned_work_time);
            }

            // 推定勤務時間の超過判定
            if (
               $this->weekly_standard_working_time !== null
               && $weeklyWorkTime->assumed_work_time > $this->weekly_standard_working_time
            ) {
               $workTime->will_overwork = true;
            }
         }

         // 実働超過していれば推定超過も成立
         if ($workTime->is_overworked) {
            $workTime->will_overwork = true;
         }
      }
   }

   /**
    * 予定勤務時間を実働時間に反映して、警告表示
    */
   // public function applyPlannedWorkTime(array $plannedWorkTimes): void
   // {
   //    // 予定勤務時間配列を回しながら、現在の実働勤務時間に予定勤務時間を足していく
   //    foreach ($plannedWorkTimes as $plannedEntity) {

   //       // 1月分ずつのループ
   //       foreach ($this->monthly_work_times as $workTime) {

   //          // もしも現在回している予定勤務時間のymが、$workTimeのymと同じ値であれば、$workTime側(画面表示側)の推定勤務時間にも予定勤務時間を足す(画面表示用)
   //          // 週勤務配列数分足すと重複して加算されてしまうため、各週で配列が数回わたって加算されないようにする
   //          if ($plannedEntity->target_ym == $workTime->ym) {
   //             if (
   //                !$workTime->getTodayWorkExist()
   //             ) {
   //                $workTime->assumed_work_time += $plannedEntity->planned_work_time;
   //             }
   //          }

   //          foreach ($workTime->weekly_work_times as $weeklyWorkTime) {

   //             // 現在ループ中の実働週が予定勤務週と同じ週であった場合には、予定勤務時間を加算する(警告判定用)
   //             if ($plannedEntity->week_start_date->format('Ymd') === $weeklyWorkTime->week_start_date->format('Ymd')) {

   //                // もしもその日に実働がある場合には、予定勤務時間を加算しない
   //                if (
   //                   !$workTime->getTodayWorkExist()
   //                ) {
   //                   $weeklyWorkTime->assumed_work_time += $plannedEntity->planned_work_time;
   //                }

   //                // 週別勤務時間配列の推定勤務時間が基準勤務時間を超過しているかをチェックする
   //                if (
   //                   !$this->isSocialInsuranceJoined()
   //                   && $this->weekly_standard_working_time !== null
   //                   && $weeklyWorkTime->assumed_work_time >= $this->weekly_standard_working_time
   //                ) {
   //                   $workTime->will_overwork = true;
   //                }
   //             }
   //          }
   //       }
   //    }
   // }
}
