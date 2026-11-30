<?php

namespace App\Models;

use App\Entities\Api\ApiWorkableStaff;
use App\Entities\Data\MStaff;
use App\Entities\Data\MStaffExclusion;

use DateTime;

class ApiStaffWorkTimeModel extends BaseModel
{
   /**
    * ログインユーザー
    *
    * @var MStaff
    */
   private MStaff $loginStaff;

   /**
    * シフト必須キー
    *
    * @var array
    */
   private array $needKey = [
      'base_ym' => null,
      'month_range' => null,
      'months_before' => null,
      'staffs' => null,
   ];

   private array $needKeyStaffs = [
      'shift_staff_no' => null,
      'shift_staff_name' => null,
      'attendance_staff_no' => null,
      'weekly_standard_working_time' => null,
   ];


   /**
    * 表示時 - レスポンスボディ
    *
    * @var array
    */
   private array $resBody = [];

   private array $resNeedkey = [
      'shift_staff_no' => null,
      'shift_staff_name' => null,
      'weekly_standard_working_time' => null,
      'attendance_staff_no' => null,
      'social_insurance_flg' => null,
      'attendance_staff_exist' => null,
      'monthly_work_times' => null,
   ];

   private array $resNeedKeyMonthlyWorkTimes = [
      'ym' => null,
      'worktime' => null,
      'today_work_exists' => null,
      'weekly_work_times' => null,
   ];

   private array $resNeedKeyWeeklyWorkTimes = [
      'week_start_date' => null,
      'week_end_date' => null,
      'worktime' => null,
   ];

   public function __construct(MStaff $loginStaff)
   {
      parent::__construct();

      //ログインユーザー情報を受取
      $this->loginStaff = $loginStaff;

      //履歴用モデル
      $this->historyModel = new HistoryModel($loginStaff);
   }

   /**
    * 必須キーを返却する
    *
    * @return array
    */
   public function getNeedKey(): array
   {
      return $this->needKey;
   }

   /**
    * レスポンスボディを返却する
    *
    * @return array
    */
   public function getResBody(): array
   {
      return $this->resBody;
   }

   /**
    * レスポンスボディをセットする
    *
    * @param array $resBody
    */
   public function setResBody(array $resBody): void
   {
      $this->resBody = $resBody;
   }

   public function setMessage($message)
   {
      $this->message = $message;
   }

   /**
    * リクエストのjsonをバリデーション
    */
   public function validation(?array $data): bool
   {
      // パラメーター判定
      foreach (array_keys($this->needKey) as $k) {
         if (!$data || !isset($data[$k])) {
            if ($k == 'base_ym' && !is_numeric($data[$k]))
               $this->message = "パラメータが不正です。";
            return false;
         }

         $this->needKey[$k] = $data[$k];
      }
      return true;
   }

   /**
    * リソースを作成
    *
    * @param array|null $data
    * @return boolean
    */
   public function getStaffWorkTimes(?array $data): bool
   {
      // // 対象日チェック 
      // $ym = $this->needKey['monthly_work_times']['ym'];
      // $firstDay = uGetDateForYmString($ym);
      // $lastDay = uGetDateForYmString($ym)->modify('+1 month')->modify('-1 day');

      // // 対象期間
      // $staffWorkTimes = [];
      // $currentDate = clone $firstDay;
      // while ($currentDate <= $lastDay) {
      //    $ymd = $currentDate->format('Y-m-d');

      //    // 対象期間中の週リスト取得（月曜始まり）
      //    if ($currentDate->format('w') == 0) {
      //       $weekStart = clone $currentDate;
      //    } else {
      //       $weekStart = clone $currentDate;
      //       $weekStart->modify('last monday');
      //    }

      //    $weekEnd = clone $weekStart;
      //    $weekEnd->modify('+6 days');

      //    $currentDate->modify('+1 week');
      // }

      // // resBodyに取得した値を詰めていく

      // // 対象年月
      // $ym = $this->needKey['monthly_work_times']['ym'];

      // $firstDay = uGetDateForYmString($ym);
      // $lastDay = (clone $firstDay)->modify('last day of this month');

      // // 対象月の最初の週の月曜日を取得
      // $currentDate = clone $firstDay;
      // $currentDate->modify('monday this week');

      // データを詰めていく
      foreach ($data as $staff) {

         // パラメーター判定
         foreach (array_keys($this->resNeedkey) as $k) {
            if (!array_key_exists($k, $staff)) {
               log_message('error', '2 foreach開始前: ' . print_r($staff, true));
               $this->message = "パラメータが不正です。";
               return false;
            }

            if ($k == 'monthly_work_times') {
               foreach ($staff['monthly_work_times'] as $month) {
                  log_message('error', '3 foreach開始前: ' . $k2);
                  foreach (array_keys($this->resNeedKeyMonthlyWorkTimes) as $k2) {
                     if (!array_key_exists($k2, $month)) {
                        $this->message = "パラメータが不正です。";
                        return false;
                     }
                  }
               }
            }
         }

         // 月別勤務時間初期化
         $this->resNeedkey['shift_staff_no'] = $staff['shift_staff_no'];
         $this->resNeedkey['shift_staff_name'] = $staff['shift_staff_name'];
         $this->resNeedkey['weekly_standard_working_time'] = $staff['weekly_standard_working_time'];
         $this->resNeedkey['attendance_staff_no'] = $staff['attendance_staff_no'];
         $this->resNeedkey['social_insurance_flg'] = $staff['social_insurance_flg'];
         $this->resNeedkey['attendance_staff_exist'] = $staff['attendance_staff_exist'];
         $this->resNeedkey['monthly_work_times'] = $staff['monthly_work_times'];

         $this->resBody[] = $this->resNeedkey;
      }

      // // 週データ初期化
      // $weeklyWorkTimes = [];

      // while ($currentDate <= $lastDay) {

      //    $weekStart = clone $currentDate;
      //    $weekEnd = (clone $weekStart)->modify('+6 days');

      //    $weeklyWorkTimes[$weekStart->format('Y-m-d')] = [
      //       'week_start_date' => $weekStart->format('Y-m-d'),
      //       'week_end_date' => $weekEnd->format('Y-m-d'),
      //       'worktime' => 0,
      //    ];

      //    $currentDate->modify('+1 week');
      // }

      // // 勤怠APIから取得した週別実働時間を反映
      // foreach (($data['weekly_work_times'] ?? []) as $week) {

      //    $weekStartDate = $week['week_start_date'];

      //    if (isset($weeklyWorkTimes[$weekStartDate])) {
      //       $weeklyWorkTimes[$weekStartDate]['worktime']
      //          = $week['worktime'];
      //    }
      // }

      // // 月別勤務時間
      // $monthlyWorkTimes = [
      //    'ym' => $ym,
      //    'worktime' => $data['worktime'] ?? 0,
      //    'today_work_exists' => $data['today_work_exists'] ?? 0,
      //    'weekly_work_times' => array_values($weeklyWorkTimes),
      // ];

      // // resBodyに格納する処理
      // // ※実際のresBodyの構造に合わせて代入

      // return true;

      return true;
   }
}
