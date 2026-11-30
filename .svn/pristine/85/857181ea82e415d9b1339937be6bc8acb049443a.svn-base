<?php

namespace App\Entities\Screen\WorkTime;

use App\Entities\BaseEntity;
use DateTime;

class MonthlyWorkTimeDetailEntity extends BaseEntity
{
   /**
    * 年月
    */
   protected string $ym;

   /**
    * 実働時間
    */
   protected float $worktime = 0;

   /**
    * 今日の実働勤務の有無
    */
   protected int $today_work_exist = 0;

   /**
    * 週別勤務時間
    * @var array<WeeklyWorkTimeEntity>
    */
   protected array $weekly_work_times = [];

   /**
    * 推定勤務時間
    */
   protected float $assumed_work_time = 0;

   /**
    * 実働時間が基準勤務時間を超過しているか
    */
   protected bool $is_overworked = false;

   /**
    * 推定時間が基準勤務時間を超過しそうか
    */
   protected bool $will_overwork = false;

   /**
    * コンストラクタ
    * @param DateTime $week_start_date 対象月の初日
    * @param DateTime $week_end_date 対象月の最終日
    */
   public function __construct(DateTime $week_start_date, DateTime $week_end_date)
   {

      $this->initWeeklyWorkTimeEntity($week_start_date, $week_end_date);
   }

   public function setData(array $data)
   {
      // 異常なデータが来た場合にはなにもしない
      if (!$data || !is_array($data) || count($data) == 0) return;

      if (array_key_exists('ym', $data)) {
         $this->ym = $data['ym'];
      }

      if (array_key_exists('worktime', $data)) {
         $this->worktime = $data['worktime'];
         $this->assumed_work_time = $data['worktime'];
      }

      if (array_key_exists('today_work_exist', $data)) {
         $this->today_work_exist = $data['today_work_exist'];
      }

      if (array_key_exists('weekly_work_times', $data)) {

         // 該当の週開始日を持つデータがあればデータを上書きする
         foreach ($data['weekly_work_times'] as $weekly_work_time) {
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
            }
         }
      }
   }

   /**
    * 週別勤務時間データを初期化
    */
   public function initWeeklyWorkTimeEntity($start_date, $end_date)
   {
      // 対象週の日付をループして初期化
      $current = clone $start_date;

      // 週別勤務時間エンティティを追加
      while ($current <= $end_date) {

         // 週終了日（日曜日）
         $nextSunday = clone $current;
         $nextSunday->modify('+6 days');

         // 対象期間の終了日を超えないようにする
         if ($nextSunday > $end_date) {
            $nextSunday = clone $end_date;
         }

         // 週別勤務時間エンティティを初期化
         $weekWorktime = new WeeklyWorkTimeEntity(
            clone $current,
            $nextSunday
         );

         $this->weekly_work_times[] = $weekWorktime;

         // 翌週へ
         $current->modify('+1 week');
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
    * 実働勤務時間が存在するか
    */
   public function getTodayWorkExist(): bool
   {
      return $this->today_work_exist == 1;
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
