<?php

namespace App\Models;

use App\Entities\Data\MStaffAbility;
use App\Entities\Data\TShiftStaff;
use App\Entities\Screen\ShiftDetail\ShiftCalendar;
use App\Entities\Screen\ShiftDetail\ShiftHeader;
use App\Entities\Screen\ShiftDetail\ShiftNeedAbility;
use App\Entities\Screen\ShiftDetail\ShiftNeedStaff;
use App\Entities\Screen\ShiftDetail\ShiftRequireStaff;
use App\Entities\Screen\ShiftDetail\ShiftRev;
use App\Models\Data\MHolidayModel;
use App\Models\Data\MStaffModel;
use App\Models\Data\MStaffRequestModel;
use App\Models\Data\TShiftResourceModel;
use App\Models\Data\TShiftSettingsModel;
use App\Models\Data\TShiftStaffModel;
use DateTime;

class ShiftAbilityPrintModel extends BaseModel
{

   /**
    * シフトヘッダ
    *
    * @var ShiftHeader|null
    */
   private ?ShiftHeader $header;

   /**
    * 基本カレンダー
    *
    * @var array<ShiftCalendar>
    */
   private array $calendar;

   /**
    * シフト表
    *
    * @var array<ShiftNeedAbility>
    */
   private array $shiftList;

   /**
    * 対象シフトのリビジョン一覧
    *
    * @var array<ShiftRev>
    */
   private array $revList;

   /**
    * 自身のシフトの進捗データ
    *
    * @var ShiftRev
    */
   private ShiftRev $myShiftRate;

   /**
    * スタッフ総数（能力別に同一スタッフの重複あり）
    *
    * @var integer
    */
   private int $abilityStaffCount = 0;


   public function __construct(int $ym, int $shiftTypeCd, int $rev)
   {
      parent::__construct();

      //シフト鑑を取得
      $this->_selectShiftHeader($ym, $shiftTypeCd, $rev);

      //カレンダーを作成
      $this->_createCalendar();

      //シフト表を取得
      $this->_selectShiftList();

      //リビジョン一覧を取得
      $this->_selectShiftRevList();

      //自身のシフトの進捗を取得
      $this->_selectMyShiftRate();
   }

   /**
    * 指定されたシフトが存在するかどうか
    *
    * @return boolean
    */
   public function hasShift(): bool
   {
      return !is_null($this->header);
   }

   /**
    * シフトの鑑を取得する
    *
    * @return ShiftHeader
    */
   public function getHeader(): ShiftHeader
   {
      return $this->header;
   }

   /**
    * カレンダーを取得する
    *
    * @return array<ShiftCalendar>
    */
   public function getCalendar(): array
   {
      return $this->calendar;
   }

   /**
    * シフト表を取得する
    *
    * @return array<ShiftNeedAbility>
    */
   public function getShiftList(): array
   {
      return $this->shiftList;
   }

   /**
    * 登場するスタッフの総数（重複あり）を取得する
    *
    * @return integer
    */
   public function getAbilityStaffCount(): int
   {
      return $this->abilityStaffCount;
   }

   /**
    * リビジョン一覧を取得する
    *
    * @return array<ShiftRev>
    */
   public function getRevList(): array
   {
      return $this->revList;
   }

   /**
    * 自身のシフト進捗データを取得する
    *
    * @return ShiftRev
    */
   public function getMyShiftRate(): ShiftRev
   {
      return $this->myShiftRate;
   }

   /**
    * シフトの鑑を取得
    *
    * @param integer $ym
    * @param integer $shiftTypeCd
    * @param integer $rev
    * @return ShiftHeader|null
    */
   private function _selectShiftHeader(int $ym, int $shiftTypeCd, int $rev): void
   {
      $sql = "";

      $sql .= " SELECT ";
      $sql .= " 	TS.shift_ym, ";
      $sql .= " 	TS.shift_type_cd, ";
      $sql .= " 	MST.shift_type_name, ";
      $sql .= " 	TS.rev, ";
      $sql .= " 	TS.shift_name, ";
      $sql .= " 	TS.create_date, ";
      $sql .= " 	TS.create_user, ";
      $sql .= " 	TS.last_modify, ";
      $sql .= " 	TS.last_modify_user ";
      $sql .= " FROM ";
      $sql .= " 	( ";
      $sql .= " 		SELECT ";
      $sql .= " 			* ";
      $sql .= " 		FROM ";
      $sql .= " 			t_shift ";
      $sql .= " 		WHERE ";
      $sql .= " 			shift_ym = " . $this->db->escape($ym) . " ";
      $sql .= " 			AND shift_type_cd = " . $this->db->escape($shiftTypeCd) . " ";
      $sql .= " 			AND rev = " . $this->db->escape($rev) . " ";
      $sql .= " 			AND disabled_flg = 0 ";
      $sql .= " 	) AS TS ";
      $sql .= " 	LEFT JOIN m_shift_type AS MST ON MST.shift_type_cd = TS.shift_type_cd ";

      $query = $this->db->query($sql);

      $row = $query->getRow();

      if (!$row) {
         return;
      }

      $shiftHeader = new ShiftHeader();
      $shiftHeader->fill($row);

      $this->header = $shiftHeader;
   }

   /**
    * 指定月のカレンダーを作成する
    *
    * @return void
    */
   private function _createCalendar()
   {
      if (is_null($this->header)) {
         return;
      }

      $firstDay = $this->header->getFirstDay();
      $lastDay = $this->header->getLastDay();

      //今月の祝日を取得
      $mHolidaryModel = new MHolidayModel();
      $holidays = $mHolidaryModel->list([
         'holiday >=' => $firstDay->format('Y-m-d'),
         'holiday <=' => $lastDay->format('Y-m-d'),
      ]);

      //判定用に祝日を1次元配列へ
      $holidayList = [];
      foreach ($holidays as $v) {
         $holidayList[] = $v->getFormatHoliday('Y-m-d');
      }

      //対象シフトの表示期間を取得
      $tShiftSettingModel = new TShiftSettingsModel();
      $monthRange = $tShiftSettingModel->selectMonthRange(
         $this->header->shift_ym,
         $this->header->shift_type_cd,
         $this->header->rev
      );

      //カレンダーを作成する
      $result = [];
      foreach ($monthRange as $v) {
         $cal = new ShiftCalendar();
         $cal->fill($v);
         $cal->isHoliday = in_array($cal->target_date, $holidayList);
         $result[] = $cal;
      }

      $this->calendar = $result;
   }

   /**
    * シフト表を作成する
    *
    * @return void
    */
   private function _selectShiftList(): void
   {

      if (is_null($this->header)) {
         return;
      }

      //トランザクションベースでスタッフ情報を取得
      $sql = "";
      $sql .= " SELECT ";
      $sql .= "   TSS.*, ";
      $sql .= "   MSA.ability_name, ";
      $sql .= "   MSA.ability_name_abbr ";
      $sql .= " FROM ";
      $sql .= "   ( ";
      $sql .= "      SELECT ";
      $sql .= "         * ";
      $sql .= "      FROM ";
      $sql .= "         t_shift_staff ";
      $sql .= "      WHERE ";
      $sql .= "         shift_ym = " . $this->db->escape($this->header->shift_ym) . " ";
      $sql .= "         AND shift_type_cd = " . $this->db->escape($this->header->shift_type_cd) . " ";
      $sql .= "         AND rev = " . $this->db->escape($this->header->rev) . " ";
      $sql .= "   ) AS TSS ";
      $sql .= "   LEFT JOIN m_shift_ability AS MSA ON TSS.ability_cd = MSA.ability_cd ";
      $sql .= "   AND TSS.shift_type_cd = MSA.shift_type_cd ";
      $sql .= " ORDER BY ";
      $sql .= " 	MSA.sort ASC, ";
      $sql .= " 	TSS.staff_no ASC, ";
      $sql .= " 	TSS.ability_cd ASC ";

      $query = $this->db->query($sql);
      $staffList = $query->getResult();

      //全体の件数を保存
      $this->abilityStaffCount = count($staffList);

      //スタッフ情報を配列に詰める
      $result = [];
      foreach ($staffList as $v) {
         if (!array_key_exists($v->staff_no, $result)) {
            $result[$v->staff_no] = [];
         }
         $staff = new ShiftRequireStaff($this->header->getLastDay());
         $staff->fill($v);
         $result[$v->staff_no][$v->ability_cd] = $staff;
      }

      //対応スタッフの実績を取得する
      $tShiftResource = new TShiftResourceModel();
      $staffResultList = $tShiftResource->list([
         'shift_ym' => $this->header->shift_ym,
         'shift_type_cd' => $this->header->shift_type_cd,
         'rev' => $this->header->rev,
      ]);

      //勤務情報を取得してセットする
      foreach ($staffResultList as $staff) {
         if (
            !array_key_exists($staff->staff_no, $result)
            || !array_key_exists($staff->ability_cd, $result[$staff->staff_no])
         ) {
            continue;
         }

         //値をセット
         $result[$staff->staff_no][$staff->ability_cd]->setResultResource($staff);
      }

      //マスタ抽出用にユニークスタッフCDを作成
      $staffNoList = [];
      foreach ($staffList as $v) {
         if (in_array($v->staff_no, $staffNoList)) {
            continue;
         }
         $staffNoList[] = $v->staff_no;
      }

      // 希望休とスタッフマスタを結果へセット
      foreach ($result as $staff) {
         foreach ($staff as $oneAbility) {

            // スタッフ希望休マスタを取得
            $mStaffRequestModel = new MStaffRequestModel();
            $staffRequest = $mStaffRequestModel->listInStaffNo([
               'request_date >= ' => $this->header->getFirstDay()->format('Y-m-d'),
               'request_date <= ' => $this->header->getLastDay()->format('Y-m-d'),
            ], [$oneAbility->staff_no]);

            //スタッフ希望休マスタをセット
            $oneAbility->setStaffRequest($staffRequest);

            //スタッフマスタを取得
            $mStaffModel = new MStaffModel();
            $mStaff = $mStaffModel->listInStaffNo([$oneAbility->staff_no]);

            //スタッフマスタをセット
            $oneAbility->setStaffMaster($mStaff);
         }
      }

      $this->shiftList = $result;
   }

   /**
    * 対象シフトの全リビジョンを取得する
    *
    * @return void
    */
   private function _selectShiftRevList(): void
   {

      if (is_null($this->header)) {
         return;
      }

      $sql = "";

      $sql .= " SELECT ";
      $sql .= " 	SH.shift_ym, ";
      $sql .= " 	SH.shift_type_cd, ";
      $sql .= " 	SH.rev, ";
      $sql .= " 	SH.last_modify, ";
      $sql .= " 	SH.last_modify_user, ";
      $sql .= " 	IFNULL(TSS.sum_require_pt, 0) AS require_pt, ";
      $sql .= " 	IFNULL(TSR.sum_result_pt, 0) AS result_pt ";
      $sql .= " FROM ";

      //メインテーブル
      $sql .= " 	( ";
      $sql .= " 		SELECT ";
      $sql .= " 			* ";
      $sql .= " 		FROM ";
      $sql .= " 			t_shift ";
      $sql .= " 		WHERE ";
      $sql .= " 			shift_ym = " . $this->db->escape($this->header->shift_ym) . " ";
      $sql .= " 			AND shift_type_cd = " . $this->db->escape($this->header->shift_type_cd) . " ";
      $sql .= " 	) AS SH ";

      //必要リソース合計
      $sql .= " 	LEFT JOIN ( ";
      $sql .= " 		SELECT ";
      $sql .= " 			shift_ym, ";
      $sql .= " 			shift_type_cd, ";
      $sql .= " 			rev, ";
      $sql .= " 			SUM(require_ability_pt) AS sum_require_pt ";
      $sql .= " 		FROM ";
      $sql .= " 			t_shift_settings ";
      $sql .= " 		WHERE ";
      $sql .= " 			shift_ym = " . $this->db->escape($this->header->shift_ym) . " ";
      $sql .= " 			AND shift_type_cd = " . $this->db->escape($this->header->shift_type_cd) . " ";
      $sql .= " 		GROUP BY ";
      $sql .= " 			shift_ym, ";
      $sql .= " 			shift_type_cd, ";
      $sql .= " 			rev ";
      $sql .= " 	) AS TSS ";
      $sql .= " 	ON ";
      $sql .= " 		TSS.shift_ym = SH.shift_ym ";
      $sql .= " 		AND TSS.shift_type_cd = SH.shift_type_cd ";
      $sql .= " 		AND TSS.rev = SH.rev ";

      //実績合計
      $sql .= " 	LEFT JOIN ( ";
      $sql .= " 		SELECT ";
      $sql .= " 			shift_ym, ";
      $sql .= " 			shift_type_cd, ";
      $sql .= " 			rev, ";
      $sql .= " 			SUM(ability_pt) AS sum_result_pt ";
      $sql .= " 		FROM ";
      $sql .= " 			t_shift_resource ";
      $sql .= " 		WHERE ";
      $sql .= " 			shift_ym = " . $this->db->escape($this->header->shift_ym) . " ";
      $sql .= " 			AND shift_type_cd = " . $this->db->escape($this->header->shift_type_cd) . " ";
      $sql .= " 		GROUP BY ";
      $sql .= " 			shift_ym, ";
      $sql .= " 			shift_type_cd, ";
      $sql .= " 			rev ";
      $sql .= " 	) AS TSR ";
      $sql .= " 		ON ";
      $sql .= " 			TSR.shift_ym = SH.shift_ym ";
      $sql .= " 			AND TSR.shift_type_cd = SH.shift_type_cd ";
      $sql .= " 			AND TSR.rev = SH.rev ";

      //ソート
      $sql .= " ORDER BY ";
      $sql .= " 	SH.rev DESC ";

      $query = $this->db->query($sql);

      $result = [];
      foreach ($query->getResult() as $v) {
         $shiftRev = new ShiftRev();
         $shiftRev->fill($v);
         $result[$shiftRev->rev] = $shiftRev;
      }

      $this->revList = $result;
   }

   private function _selectMyShiftRate(): void
   {
      if (is_null($this->header)) {
         return;
      }

      $sql = "";

      $sql .= " SELECT ";
      $sql .= " 	TSS.shift_ym, ";
      $sql .= " 	TSS.shift_type_cd, ";
      $sql .= " 	TSS.rev, ";
      $sql .= " 	IFNULL(TSS.sum_require_pt, 0) AS require_pt, ";
      $sql .= " 	IFNULL(TSR.sum_result_pt, 0) AS result_pt ";
      $sql .= " FROM ";
      $sql .= " 	( ";
      $sql .= " 		SELECT ";
      $sql .= " 			shift_ym, ";
      $sql .= " 			shift_type_cd, ";
      $sql .= " 			rev, ";
      $sql .= " 			SUM(require_ability_pt) AS sum_require_pt ";
      $sql .= " 		FROM ";
      $sql .= " 			t_shift_settings ";
      $sql .= " 		WHERE ";
      $sql .= " 			shift_ym = " . $this->db->escape($this->header->shift_ym) . " ";
      $sql .= " 			AND shift_type_cd = " . $this->db->escape($this->header->shift_type_cd) . " ";
      $sql .= " 			AND rev = " . $this->db->escape($this->header->rev) . " ";
      $sql .= " 		GROUP BY ";
      $sql .= " 			shift_ym, ";
      $sql .= " 			shift_type_cd, ";
      $sql .= " 			rev ";
      $sql .= " 	) AS TSS ";
      $sql .= " 	 ";
      $sql .= " 	INNER JOIN ( ";
      $sql .= " 		 ";
      $sql .= " 		SELECT ";
      $sql .= " 			shift_ym, ";
      $sql .= " 			shift_type_cd, ";
      $sql .= " 			rev, ";
      $sql .= " 			SUM(ability_pt) AS sum_result_pt ";
      $sql .= " 		FROM ";
      $sql .= " 			t_shift_resource ";
      $sql .= " 		WHERE ";
      $sql .= " 			shift_ym = " . $this->db->escape($this->header->shift_ym) . " ";
      $sql .= " 			AND shift_type_cd = " . $this->db->escape($this->header->shift_type_cd) . " ";
      $sql .= " 			AND rev = " . $this->db->escape($this->header->rev) . " ";
      $sql .= " 		GROUP BY ";
      $sql .= " 			shift_ym, ";
      $sql .= " 			shift_type_cd, ";
      $sql .= " 			rev ";
      $sql .= " 	) AS TSR ON TSR.shift_ym = TSS.shift_ym ";
      $sql .= " 	AND TSR.shift_type_cd = TSS.shift_type_cd ";
      $sql .= " 	AND TSR.rev = TSS.rev ";

      $query = $this->db->query($sql);

      $row = $query->getRow();

      $shiftRev = new ShiftRev();
      $shiftRev->fill($row);

      $this->myShiftRate = $shiftRev;
   }
}
