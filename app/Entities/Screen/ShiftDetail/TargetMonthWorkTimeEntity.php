<?php

namespace App\Entities\Screen\ShiftDetail;

use App\Entities\BaseEntity;
use DateTime;

class TargetMonthWorkTimeEntity extends BaseEntity
{
   public int $shift_type_cd;
   public int $shift_ym;
   public int $rev;

   public int $shift_staff_no;
   public string $shift_staff_name;
   public ?float $weekly_standard_working_time = null;
   public ?string $attendance_staff_no = null;
   public int $social_insurance_flg = 0;
   public int $attendance_staff_exist = 0;

   public int $today_work_exist = 0;

   /**
    * 週別勤務時間
    * @var array<TargetMonthWeeklyWorkTimeEntity>
    */
   public array $weekly_work_times = [];

   /**
    * 実働時間
    */
   public float $actual_work_time = 0;

   /**
    * 他シフト予定
    */
   public float $other_planned_work_time = 0;

   /**
    * 予定
    */
   public float $planned_work_time = 0;

   /**
    * 推定勤務時間
    */
   public float $estimated_work_time = 0;

   /**
    * 実働時間が超過しているか
    */
   public bool $is_actual_over = false;

   /**
    * 予定勤務時間が超過しているか
    */
   public bool $is_planned_over = false;

   /**
    * 他シフトタイプの予定勤務時間が超過しているか
    */
   public bool $is_other_planned_over = false;

   /**
    * 推定勤務時間が超過しているか
    */
   public bool $is_estimated_over = false;

   /**
    * コンストラクタ
    */
   public function __construct(int $shift_type_cd, string $shift_ym, int $rev)
   {
      // シフトヘッダーをセット
      $this->shift_type_cd = $shift_type_cd;
      $this->shift_ym = $shift_ym;
      $this->rev = $rev;

      $start_date = uGetYmMinusMonths((int)$this->shift_ym, 0);
      $end_date = (clone $start_date)->modify('last day of this month');

      $this->initWeeklyWorkTimeEntity($start_date, $end_date);
   }

   /**
    * 実働時間取得
    */
   public function getActualWt()
   {
      return $this->actual_work_time;
   }

   /**
    * 予定勤務時間取得
    */
   public function getPlannedWt()
   {
      return $this->planned_work_time;
   }

   /**
    * 他シフト予定勤務時間取得
    */
   public function getOtherPlannedWt()
   {
      return $this->other_planned_work_time;
   }

   /**
    * 推定勤務時間取得
    */
   public function getEstimatedWt()
   {
      return $this->estimated_work_time;
   }

   /**
    * 週の実働時間が基準時間を超過しているか
    */
   public function isActualOver()
   {
      return $this->is_actual_over;
   }

   /**
    * 週の予定勤務時間が基準時間を超過しているか
    */
   public function isPlannedOver()
   {
      return $this->is_planned_over;
   }

   /**
    * 週のその他シフトの予定勤務時間が基準時間を超過しているか
    */
   public function isOtherPlannedOver()
   {
      return $this->is_other_planned_over;
   }

   /**
    * 週の推定勤務時間が基準時間を超過しているか
    */
   public function isEstimatedOver()
   {
      return $this->is_estimated_over;
   }

   /**
    * 勤怠スタッフが存在するか
    */
   public function isAttendanceStaffExist()
   {
      return $this->attendance_staff_exist == 1;
   }

   /**
    * エムフローAPIから取得されたデータをセット
    */
   public function setData(array $data)
   {
      if (array_key_exists('shift_staff_no', $data)) {
         $this->shift_staff_no = $data['shift_staff_no'];
      }

      if (array_key_exists('shift_staff_name', $data) && isset($data['shift_staff_name'])) {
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

            if (!empty($v)) {

               // 異常なデータが来た場合にはなにもしない
               if (!$v || !is_array($v)) return;

               if (array_key_exists('today_work_exist', $v)) {
                  $this->today_work_exist = $v['today_work_exist'];
               }

               if (array_key_exists('worktime', $v)) {
                  $this->actual_work_time = uTimeAddition($this->actual_work_time, $v['worktime']);
                  $this->estimated_work_time = uTimeAddition($this->estimated_work_time, $v['worktime']);
               }

               if (array_key_exists('weekly_work_times', $v)) {

                  // 該当の週開始日を持つデータがあればデータを上書きする
                  foreach ($v['weekly_work_times'] as $weekly_work_time) {
                     $target = current(array_values(
                        array_filter(
                           $this->weekly_work_times,
                           function ($item) use ($weekly_work_time) {
                              return $item->week_start_date->format('Y-m-d') == $weekly_work_time['week_start_date'];
                           }
                        )
                     ));

                     if (!empty($target)) {
                        $target->setData($weekly_work_time);

                        // 既にtrueになっていれば書き換えないでtrueのまま(1週でも超過していたらtrueにする)
                        $this->is_actual_over = ($this->is_actual_over) ? true : $target->isWorktimeOver($this->weekly_standard_working_time);
                        $this->is_estimated_over = ($this->is_estimated_over) ? true : $target->isEstimatedOver($this->weekly_standard_working_time);
                     }
                  }
               }
            }
         }
      }
   }

   /**
    * 週別勤務時間データを初期化
    */
   public function initWeeklyWorkTimeEntity($start_date, $end_date)
   {
      // 対象年月開始の初日と、対象年月終了の初日
      $current_date = clone $start_date;

      // その月の週集計始まりと週集計終わりの日を求める
      // 集計始まり(月曜)
      $week_start_date = clone $current_date;
      $week_start_date->modify('Monday this week');
      // 集計終わり(日曜)
      $week_end_date = clone $current_date;
      $week_end_date->modify('last day of this month');
      if ($week_end_date->format('w') != 0) {
         $week_end_date->modify('Sunday this week');
      }

      $current_date = $week_start_date;

      // 週別勤務時間エンティティを追加
      while ($current_date <= $week_end_date) {

         // 週終了日（日曜日）
         $nextSunday = clone $current_date;
         $nextSunday->modify('+6 days');

         // 週別勤務時間エンティティを初期化
         $weekWorktime = new TargetMonthWeeklyWorkTimeEntity(
            clone $current_date,
            $nextSunday
         );

         $this->weekly_work_times[] = $weekWorktime;

         // 翌週へ
         $current_date->modify('+1 week');
      }
   }

   /**
    * 予定勤務時間をセットする
    */
   public function setPlannedWorktime(array $data)
   {
      foreach ($this->weekly_work_times as $v) {

         // 該当の週開始日を持つデータがあれば予定勤務時間を上書きする
         $targetDate = $v->week_start_date->format('Y-m-d');

         // 予定時間配列から該当の週開始日を持つデータをフィルタリング
         $filtered = array_filter($data, function ($item) use ($targetDate) {
            return $item->week_start_date == $targetDate;
         });

         // 該当データが存在するかチェック
         if (!empty($filtered)) {

            // FIXME 今日の実働が存在するかどうかに応じて加算するか決める
            // 該当の週勤務日を持つデータを回して、週勤務時間をセットする
            foreach ($filtered as $target) {

               // if ($this->shift_staff_no == 13 && !$this->getTodayWorkExist($target)) {
               //    dd($target);
               // }

               $plannedWorktime = ($this->getTodayWorkExist($target)) ? 0 : $target->planned_work_time;

               if ((int)$target->shift_type_cd == $this->shift_type_cd) {

                  // 対象シフトタイプには週別の予定勤務時間に加算(今日の実働があれば予定としては計上しないで0を加算)
                  // $plannedWorktime = ($this->getTodayWorkExist($target)) ? 0 : $v->setPlannedData($target);
                  $v->setPlannedData($plannedWorktime);

                  // 既にtrueになっていれば書き換えないでtrueのまま(1週でも超過していたらtrueにする)
                  $this->is_planned_over = ($this->is_planned_over) ? true : $v->isPlannedOver($this->weekly_standard_working_time);

                  // 予定勤務時間に加算
                  $this->planned_work_time = uTimeAddition($this->planned_work_time, $plannedWorktime);
               } else {

                  // 対象シフトタイプ以外であれば他シフト予定勤務時間に加算
                  // $plannedWorktime = ($this->getTodayWorkExist($target)) ? 0 : $v->setOtherPlannedData($target);
                  $v->setOtherPlannedData($plannedWorktime);
                  // 既にtrueになっていれば書き換えないでtrueのまま(1週でも超過していたらtrueにする)
                  $this->is_other_planned_over = ($this->is_other_planned_over) ? true : $v->isOtherPlannedOver($this->weekly_standard_working_time);

                  // 他シフト予定勤務時間に加算
                  $this->other_planned_work_time = uTimeAddition($this->other_planned_work_time, $plannedWorktime);
               }

               // 推定勤務時間をセット
               // $plannedWorktime = ($this->getTodayWorkExist($target)) ? 0 : $v->setEstimatedWorktime($target);
               $v->setEstimatedWorktime($plannedWorktime);
               // 既にtrueになっていれば書き換えないでtrueのまま(1週でも超過していたらtrueにする)
               $this->is_estimated_over = ($this->is_estimated_over) ? true : $v->isEstimatedOver($this->weekly_standard_working_time);

               // 推定勤務時間に加算
               $this->estimated_work_time = uTimeAddition($this->estimated_work_time, $plannedWorktime);
            }
         }
      }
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
    * システム日の実働勤務時間が存在するか
    */
   public function getTodayWorkExist(mixed $data): bool
   {
      return ($this->today_work_exist == 1 && $data->target_date == date('Y-m-d'));
   }

   /**
    * 基準勤務時間を超過しているか
    */
   public function getIsOverworked(): bool
   {
      return $this->is_overworked;
   }

   /**
    * 推定勤務時間が基準勤務時間を超過しそうか
    */
   public function getWillOverwork(): bool
   {
      return $this->will_overwork;
   }

   /**
    * 月別勤務時間のリンクを取得
    */
   public function getYmLink(): string
   {
      $date = uGetDateForYmString($this->ym);
      return $date ? $date->format('Y/m') : $this->ym;
   }
}
