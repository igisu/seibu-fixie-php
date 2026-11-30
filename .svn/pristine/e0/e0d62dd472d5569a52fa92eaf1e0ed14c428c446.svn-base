<?php

namespace App\Models;

use App\Entities\Screen\WorkTimeDaily\DailyWorkTimeCalendarEntity;
use App\Entities\Screen\WorkTimeDaily\DailyWorkTimeDailyEntity;
use App\Entities\Screen\WorkTimeDaily\DailyWorkTimeStaffEntity;
use App\Models\Data\MHolidayModel;
use App\Models\Data\MStaffModel;
use CodeIgniter\Config\Services as ConfigServices;
use DateTime;

class MonthlyWorkTimeDetailModel extends BaseModel
{
   private DateTime $targetMonth;

   /**
    * 対象月の初日
    *
    * @var DateTime
    */
   private DateTime $firstDay;

   /**
    * 対象月の末日
    *
    * @var DateTime
    */
   private DateTime $lastDay;

   /**
    * スタッフ
    *
    * @var DailyWorkTimeStaffEntity
    */
   private DailyWorkTimeStaffEntity $staff;

   /**
    * カレンダー情報
    *
    * @var array<DailyWorkTimeCalendarEntity>
    */
   private array $calendar = [];

   /**
    * シフト情報
    *
    * @var DailyWorkTimeDailyEntity
    */
   private DailyWorkTimeDailyEntity $daily;

   /**
    * エラーフラグ
    *
    * @var boolean
    */
   private bool $isError = false;

   /**
    * エラーメッセージ
    *
    * @var string
    */
   private string $errorMessage = '';

   /**
    * コンストラクタ
    *
    * @param string|integer $ym
    * @param integer $staffNo
    */
   public function __construct(string|int $ym, int $staffNo)
   {
      parent::__construct();

      //スタッフを取得
      $staff = (new MStaffModel())->read([
         'staff_no' => $staffNo
      ]);

      //存在確認
      if (!$staff) {
         $this->isError = true;
         $this->errorMessage = 'スタッフが存在しません';
         return;
      }

      //スタッフをセット
      $this->staff = new DailyWorkTimeStaffEntity();
      $this->staff->fill($staff);

      //一旦今月としておく
      $this->firstDay = (new DateTime())->modify('first day of this month');
      $this->lastDay = (new DateTime())->modify('last day of this month');

      //ymから対象月の初日と末日を求める
      $firstDay = uGetDateForYmString((string)$ym);

      //有効なymの場合は上書き
      if ($firstDay) {
         $this->firstDay = $firstDay;
         $this->lastDay = (clone $firstDay)->modify('last day of this month');
      }

      //対象年月として保存
      $this->targetMonth = clone $this->firstDay;

      //エムフロー勤怠情報をAPIから取得する
      $apiResponse = $this->_getDailyWorktimeForEmuflow();

      //社保加入フラグをセット
      if ($apiResponse) {
         $this->staff->social_insurance_flg = $apiResponse['social_insurance_flg'];
         $this->staff->attendance_staff_exist = $apiResponse['attendance_staff_exist'];
      }

      //抽出対象範囲を取得
      $targetRange = $this->_getStartAndEndDate($apiResponse);

      //エムフローから有効な範囲が取得できた場合は採用
      if ($targetRange && $targetRange['start'] && $targetRange['end']) {
         $this->firstDay = new DateTime($targetRange['start']);
         $this->lastDay = new DateTime($targetRange['end']);
      }

      //カレンダーを作成する
      $this->calendar = $this->_createCalendar();

      //シフト情報を作成する
      $this->daily = $this->_createShift();

      //エムフローの勤務情報をメインオブジェクトへセット
      $this->daily->setDailyWorkTimeSummary($apiResponse);

      // dd($apiResponse);
   }

   /**
    * エラーフラグを取得
    *
    * @return boolean
    */
   public function isError(): bool
   {
      return $this->isError;
   }

   /**
    * エラーメッセージを取得
    *
    * @return string
    */
   public function getErrorMessage(): string
   {
      return $this->errorMessage;
   }

   /**
    * 対象年月を取得
    *
    * @return DateTime
    */
   public function getTargetMonth(): DateTime
   {
      return $this->targetMonth;
   }


   public function getStaff()
   {
      return $this->staff;
   }

   public function getCalendar(): array
   {
      return $this->calendar;
   }

   public function getDaily(): DailyWorkTimeDailyEntity
   {
      return $this->daily;
   }

   private function _createCalendar(): array
   {
      //今月の祝日を取得
      $mHolidaryModel = new MHolidayModel();
      $holidays = $mHolidaryModel->list([
         'holiday >=' => $this->firstDay->format('Y-m-d'),
         'holiday <=' => $this->lastDay->format('Y-m-d'),
      ]);

      //判定用に祝日を1次元配列へ
      $holidayList = [];
      foreach ($holidays as $v) {
         $holidayList[] = $v->getFormatHoliday('Y-m-d');
      }

      //カレンダーを作成する
      $result = [];
      for ($i = (clone $this->firstDay); $i <= $this->lastDay; $i->modify('+1 day')) {
         $cal = new DailyWorkTimeCalendarEntity();
         $cal->fill([
            'target_date' => $i->format('Y-m-d'),
            'isHoliday' => in_array($i->format('Y-m-d'), $holidayList),
         ]);
         $result[] = $cal;
      }

      return $result;
   }

   private function _createShift(): DailyWorkTimeDailyEntity
   {

      $result =  $this->db->query("
         SELECT
            TSR.shift_type_cd,
            MST.shift_type_name,
            IFNULL(MST.planned_working_time, 0.0) AS planned_shift_wt,
            TSR.ability_cd,
            MSA.ability_name,
            MSA.planned_working_time AS planned_ability_wt,
            TSR.target_date
         FROM
            t_shift_resource AS TSR
            INNER JOIN t_shift AS TS ON
               TS.shift_ym = TSR.shift_ym
               AND TS.shift_type_cd = TSR.shift_type_cd
               AND TS.rev = TSR.rev
            LEFT JOIN m_shift_type AS MST ON
               MST.shift_type_cd = TSR.shift_type_cd
            LEFT JOIN m_shift_ability AS MSA ON
               MSA.shift_type_cd = TSR.shift_type_cd AND MSA.ability_cd = TSR.ability_cd
         WHERE
            TS.open_flg = 1
            AND TSR.staff_no = :staff_no:
            AND TSR.target_date >= :target_from:
            AND TSR.target_date <= :target_to:
         ORDER BY
            MST.sort ASC,
            MSA.sort ASC
      ", [
         'staff_no' => $this->staff->staff_no,
         'target_from' => $this->firstDay->format('Y-m-d'),
         'target_to' => $this->lastDay->format('Y-m-d'),
      ])->getResult();


      $shift = new DailyWorkTimeDailyEntity(
         $this->calendar,
         $this->staff,
         $this->targetMonth,
         $this->siteSettings->getMinMinutes()
      );
      $shift->setShiftType($result);

      return $shift;
   }

   private function _getDailyWorktimeForEmuflow(): ?array
   {
      // 勤怠連携FLGが立っていない場合、何もしない
      if ($this->siteSettings->getAttendanceIntegrationFlg() != 1) {
         return null;
      }

      //対象スタッフの勤怠スタッフ番号が設定されていない場合、何もしない
      if (is_null($this->staff->attendance_staff_no)) {
         // return null;
      }

      $curl = ConfigServices::curlrequest();

      //初期値
      $result = [];

      //連携する場合はAPIを叩く
      if ($this->siteSettings->getAttendanceIntegrationFlg() == 1) {

         //APIを叩く
         try {
            $response = $curl->post(
               $this->siteSettings->getWorkTimeBaseURL() . '/get_daily_working_time',
               [
                  'headers' => [
                     'X-Fixie-Token' => env('fixie.token'),
                     'Accept' => 'application/json',
                  ],
                  'json' => [
                     'target_ym' => $this->firstDay->format('Ym'),
                     'shift_staff_no' => $this->staff->staff_no,
                     'attendance_staff_no' => $this->staff->attendance_staff_no,
                  ],
               ]
            );

            // 通信失敗した場合
            if ($response->getStatusCode() !== 200) {
               //初期値を返却
               return null;
            }

            // 返却データを取得
            $apiResponse = json_decode($response->getBody(), true);

            if (!$apiResponse || !isset($apiResponse['body']) || !$apiResponse['body']) {
               return null;
            }

            return $apiResponse['body'];
         } catch (\Throwable $e) {
            log_message('error', $e->getMessage());
            return null;
         }
      }

      return $result;
   }

   /**
    * 取得するべき対象日の範囲を取得する
    *
    * @param array $apiData
    * @return array
    */
   private function _getStartAndEndDate(?array $apiData): ?array
   {

      if (!$apiData || !array_key_exists('weekly_work_times', $apiData)) {
         return null;
      }

      //週の勤務実績
      $weekly = $apiData['weekly_work_times'];

      //APIの返却値から対象日のレンジを抽出する
      $startDates = array_column($weekly, 'work_start_date');
      $start = min($startDates);

      $endDates = array_column($weekly, 'work_end_date');
      $end = max($endDates);

      return [
         'start' => $start,
         'end' => $end
      ];
   }
}
