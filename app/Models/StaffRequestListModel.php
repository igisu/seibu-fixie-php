<?php

namespace App\Models;

use App\Entities\Api\ApiCalendar;
use App\Entities\Data\MStaff;
use App\Entities\Screen\StaffRequestList;
use App\Models\Data\MStaffRequestModel;
use App\Models\Data\MHolidayModel;

use DateTime;

class StaffRequestListModel extends BaseModel
{

   /**
    * ログインユーザー
    *
    * @var MStaff
    */
   private MStaff $loginStaff;

   /**
    * 検索条件
    *
    * @var array
    */
   private array $key = [
      'shift_type_cd' => null,
      'ym' => null
   ];

   /**
    * スタッフの希望休リスト
    *
    * @var array
    */
   private array $shiftTypeList;

   /**
    * コンストラクタ
    *
    * @param MStaff $loginStaff ログイン者
    */
   public function __construct(MStaff $loginStaff)
   {
      parent::__construct();

      //ログインユーザー情報を受取
      $this->loginStaff = $loginStaff;

      // モデル読込
      $shiftModel = new ShiftModel();
      $this->shiftTypeList = $shiftModel->getShiftTypeList();

      //履歴用モデル
      $this->historyModel = new HistoryModel($loginStaff);
   }

   public function getKeys()
   {
      return $this->key;
   }

   /**
    * キーをセット
    *
    * @return void
    */
   public function setKeys($data)
   {
      foreach ($data as $k => $v) {
         if (array_key_exists($k, $this->key)) {
            $this->key[$k] = $v;
         }
         continue;
      }
   }

   public function getShiftTypeList()
   {
      return $this->shiftTypeList;
   }

   /**
    * 直近の数か月間の年月を返却する
    *
    * @return array
    */
   public function getCloseYearList(): array
   {
      // 6桁数値で年月を取得
      $to_month = date("Ym");
      // 3カ月後
      $limit_month = date("Ym", strtotime(date("Ymd") . " +11 month"));

      $result = [];
      // 各年月を年/月に分割してそれぞれ配列にセット
      for ($m = $to_month; $m <= $limit_month; $m = date("Ym", strtotime($m . "01 +1 month"))) {
         $result[$m] = date("Y年m月", strtotime($m . "01"));
      }

      return $result;
   }

   public function getCalendar()
   {
      if ($this->key['shift_type_cd'] == null) {
         return [];
      }

      $firstDayString = substr($this->key['ym'], 0, 4) . '/' . substr($this->key['ym'], 4, 2) . '/1';
      $firstDay = new DateTime($firstDayString);
      $lastDay = $firstDay->modify('last day of this month');

      // 祝日取得
      $mHolidayModel = new MHolidayModel();
      $mHoliday = $mHolidayModel->list([
         'holiday >=' => $firstDay->format('Y-m-d'),
         'holiday <=' => $lastDay->format('Y-m-d')
      ]);

      $holidays = [];

      foreach ($mHoliday as $v) {
         $holidays[] = $v->holiday;
      }

      $result = [];

      for ($day = 1; $day <= $lastDay->format('j'); $day++) {

         // 一旦Entityへ
         $sCalendar = new ApiCalendar($firstDay->format('Y'), $firstDay->format('m'), $day);

         // 対象日が祝日かどうか
         $isHoliday = in_array($sCalendar->getTargetDateFormat('Y-m-d'), $holidays);

         // 曜日タイプをセット
         $sCalendar->setWeekType($isHoliday);

         $result[] = $sCalendar;
      }

      return $result;
   }

   /**
    * provisionalな状態になっている希望休リストを作成(画面表示で使用)
    *
    * @param string $requestYm 対象年月
    * @return array
    */
   public function getRequestList(): array
   {
      $result = [];

      if (!$this->key['shift_type_cd']) {
         return $result;
      }

      $firstDayString = substr($this->key['ym'], 0, 4) . '/' . substr($this->key['ym'], 4, 2) . '/1';
      $firstDay = new DateTime($firstDayString);
      $lastDay = (new DateTime($firstDayString))->modify('last day of this month');

      //希望休を申請しているスタッフの情報を取得する
      $sql = '';

      $sql .= ' SELECT ';
      $sql .= ' 	MSALL.staff_no, ';
      $sql .= ' 	MSALL.staff_name, ';
      $sql .= ' 	IFNULL(MSRS.REC_COUNT, 0) AS is_declined ';
      $sql .= ' FROM ';
      $sql .= ' 	( ';
      $sql .= ' 		 ';
      $sql .= ' 		SELECT ';
      $sql .= ' 			MSA.staff_no, ';
      $sql .= ' 			MS.staff_name, ';
      $sql .= ' 			MS.sort ';
      $sql .= ' 		FROM ';
      $sql .= ' 			m_staff_ability AS MSA ';
      $sql .= ' 			INNER JOIN ( ';
      $sql .= ' 				 ';
      $sql .= ' 				SELECT ';
      $sql .= ' 					staff_no, ';
      $sql .= ' 					staff_name, ';
      $sql .= ' 					sort ';
      $sql .= ' 				FROM ';
      $sql .= ' 					m_staff ';
      $sql .= ' 				WHERE ';
      $sql .= ' 					disabled_flg = 0 ';
      $sql .= ' 			) AS MS ON MSA.staff_no = MS.staff_no ';
      $sql .= ' 		WHERE ';
      $sql .= ' 			shift_type_cd = ' . $this->db->escape($this->key['shift_type_cd']);
      $sql .= ' 	) AS MSALL ';
      $sql .= ' 	LEFT JOIN ( ';
      $sql .= ' 		 ';
      $sql .= ' 		SELECT ';
      $sql .= ' 			staff_no, ';
      $sql .= ' 			COUNT(*) AS REC_COUNT ';
      $sql .= ' 		FROM ';
      $sql .= ' 			m_staff_request_status ';
      $sql .= ' 		WHERE ';
      $sql .= '         decline_ym = DATE_FORMAT(' . $this->db->escape($firstDay->format('Y-m-d')) . ", '%Y%m') ";
      $sql .= ' 		GROUP BY ';
      $sql .= ' 			staff_no, ';
      $sql .= ' 			decline_ym ';
      $sql .= ' 	) AS MSRS ON MSRS.staff_no = MSALL.staff_no ';
      $sql .= ' ORDER BY ';
      $sql .= ' 	MSALL.sort ASC, ';
      $sql .= ' 	MSALL.staff_no ASC ';

      $query = $this->db->query($sql);

      foreach ($query->getResult() as $v) {
         $staffRequest = new StaffRequestList($lastDay);
         $staffRequest->fill($v);
         $result[$v->staff_no] = $staffRequest;
      }

      // 希望休とスタッフマスタを結果へセット
      foreach ($result as $staff) {
         // スタッフ希望休マスタを取得
         $mStaffRequestModel = new MStaffRequestModel();
         $staffRequest = $mStaffRequestModel->listInStaffNo([
            'request_date >= ' => $firstDay->format('Y-m-d'),
            'request_date <= ' => $lastDay->format('Y-m-d'),
         ], [$staff->staff_no]);

         foreach ($staffRequest as $request) {

            //スタッフ希望休マスタをセット
            $staff->setStaffRequest($request);
         }
      }

      return $result;
   }
}
