<?php

namespace App\Models;

use App\Entities\Screen\ShiftDetail\ShiftCalendar;
use App\Entities\Screen\ShiftDetail\ShiftHeader;
use App\Entities\Screen\ShiftDetailPrint\ShiftPrintAbility;
use App\Entities\Screen\ShiftDetailPrint\ShiftPrintStaff;
use App\Models\Data\MHolidayModel;
use App\Models\Data\MStaffModel;
use App\Models\Data\MStaffRequestModel;
use App\Models\Data\TShiftResourceModel;
use App\Models\Data\TShiftSettingsModel;
use App\Models\Data\TShiftStaffModel;
use DateTime;

class ShiftDetailPrintModel extends BaseModel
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
	 * 必要アビリティ
	 *
	 * @var array<ShiftPrintAbility>
	 */
	private array $abilityList;

	private array $staffList;

	public function __construct(int $ym, int $shiftTypeCd, int $rev)
	{
		parent::__construct();

		//シフト鑑を取得
		$this->_selectShiftHeader($ym, $shiftTypeCd, $rev);

		//カレンダーを作成
		$this->_createCalendar();

		//シフト表を取得
		$this->_selectAbilityList();

		//スタッフ表を取得
		$this->_selectStaffList();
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
	 * 必要リソースを取得する
	 *
	 * @return array<ShiftPrintAbility>
	 */
	public function getAbilityList(): array
	{
		return $this->abilityList;
	}

	/**
	 * スタッフ一覧を取得する
	 *
	 * @return array<ShiftPrintStaff>
	 */
	public function getStaffList(): array
	{
		return $this->staffList;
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
		$sql .= " 	TS.shift_name, ";
		$sql .= " 	TS.rev, ";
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
	private function _selectAbilityList(): void
	{

		if (is_null($this->header)) {
			return;
		}

		//まずは能力一覧（トランザクションベース）を取得
		$sql = "";

		$sql .= " SELECT ";
		$sql .= " 	TSS.ability_cd, ";
		$sql .= " 	MSA.ability_name, ";
		$sql .= " 	MSA.ability_name_abbr ";
		$sql .= " FROM ";
		$sql .= " 	( ";
		$sql .= " 		SELECT ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			ability_cd, ";
		$sql .= " 			MIN(sort) AS sort ";
		$sql .= " 		FROM ";
		$sql .= " 			t_shift_settings ";
		$sql .= " 		WHERE ";
		$sql .= " 			shift_ym = " . $this->db->escape($this->header->shift_ym) . " ";
		$sql .= " 			AND shift_type_cd = " . $this->db->escape($this->header->shift_type_cd) . " ";
		$sql .= " 			AND rev = " . $this->db->escape($this->header->rev) . " ";
		$sql .= " 		GROUP BY ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			ability_cd ";
		$sql .= " 	) AS TSS ";
		$sql .= " 	LEFT JOIN m_shift_ability AS MSA ON MSA.shift_type_cd = TSS.shift_type_cd AND MSA.ability_cd = TSS.ability_cd ";
		$sql .= " ORDER BY ";
		$sql .= " 	MSA.sort ASC, ";
		$sql .= " 	TSS.sort ASC, ";
		$sql .= " 	TSS.ability_cd ASC ";

		$query = $this->db->query($sql);

		$result = [];
		foreach ($query->getResult() as $v) {
			$ability = new ShiftPrintAbility($this->header->getLastDay());
			$ability->fill($v);
			$result[$ability->ability_cd] = $ability;
		}

		//シフトに必要なリソースを取得する
		$tShiftSettingModel = new TShiftSettingsModel();
		$settings = $tShiftSettingModel->list([
			'shift_ym' => $this->header->shift_ym,
			'shift_type_cd' => $this->header->shift_type_cd,
			'rev' => $this->header->rev,
		]);

		foreach ($settings as $v) {
			if (!array_key_exists($v->ability_cd, $result)) {
				continue;
			}
			$result[$v->ability_cd]->setNeedResource($v);
		}

		$this->abilityList = $result;
	}

	/**
	 * シフトに対応するスタッフの一覧を取得する
	 *
	 * @return void
	 */
	private function _selectStaffList(): void
	{
		//シフト対応スタッフ
		$tShiftStaffModel = new TShiftStaffModel();
		$staffList = $tShiftStaffModel->list([
			'shift_ym' => $this->header->shift_ym,
			'shift_type_cd' => $this->header->shift_type_cd,
			'rev' => $this->header->rev,
		]);

		$result = [];

		foreach ($staffList as $v) {
			if (array_key_exists($v->staff_no, $result)) {
				continue;
			}
			$staff = new ShiftPrintStaff($this->header->getLastDay());
			$staff->staff_no = $v->staff_no;
			$staff->staff_name = $v->staff_name;
			$result[$v->staff_no] = $staff;
		}

		//対応スタッフの実績を取得する
		$tShiftResource = new TShiftResourceModel();
		$staffResultList = $tShiftResource->list([
			'shift_ym' => $this->header->shift_ym,
			'shift_type_cd' => $this->header->shift_type_cd,
			'rev' => $this->header->rev,
		]);

		foreach ($staffResultList as $v) {
			//値をセット
			$result[$v->staff_no]->setResult($v);
		}

		//マスタ抽出用にユニークスタッフCDを作成
		$staffNoList = array_keys($result);

		//スタッフ希望休マスタを取得
		$mStaffRequestModel = new MStaffRequestModel();
		$requestList = $mStaffRequestModel->listInStaffNo([
			'request_date >= ' => $this->header->getFirstDay()->format('Y-m-d'),
			'request_date <= ' => $this->header->getLastDay()->format('Y-m-d'),
		], $staffNoList);

		//セット
		foreach ($requestList as $v) {
			if (!array_key_exists($v->staff_no, $result)) {
				continue;
			}
			$result[$v->staff_no]->setStaffRequest($v);
		}

		//スタッフマスタを取得
		$mStaffModel = new MStaffModel();
		$mStaff = $mStaffModel->listInStaffNo($staffNoList);

		foreach ($mStaff as $v) {
			if (!array_key_exists($v->staff_no, $result)) {
				continue;
			}
			$result[$v->staff_no]->setStaffMaster($v);
		}

		$this->staffList = $result;
	}
}
