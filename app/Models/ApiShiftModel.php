<?php

namespace App\Models;

use App\Entities\Api\ApiCalendar;
use App\Entities\Api\ApiShiftCalendar;
use App\Entities\Api\ApiShiftResource;
use App\Entities\Api\ApiStaffPresentCalendar;
use App\Entities\Api\ApiStaffResource;
use App\Entities\Api\ApiWeekAbility;
use App\Entities\Api\ApiWeekNeedAbility;
use App\Entities\Api\ApiWeekResource;
use App\Entities\Data\MShiftType;
use App\Entities\Data\MStaff;
use App\Entities\Data\TShift;
use App\Entities\Data\TShiftResource;
use App\Entities\Data\TShiftSettings;
use App\Entities\Data\TShiftStaff;
use App\Models\Data\MHolidayModel;
use App\Models\Data\MShiftAbilityModel;
use App\Models\Data\MShiftResourceModel;
use App\Models\Data\MShiftTypeModel;
use App\Models\Data\MStaffRequestModel;
use App\Models\Data\TShiftModel;
use App\Models\Data\TShiftResourceModel;
use App\Models\Data\TShiftSettingsModel;
use App\Models\Data\TShiftStaffModel;
use CodeIgniter\Database\BaseBuilder;

use DateTime;

class ApiShiftModel extends BaseModel
{
	/**
	 * ログインユーザー
	 *
	 * @var MStaff
	 */
	private MStaff $loginStaff;

	/**
	 * 対象シフト
	 *
	 * @var TShift
	 */
	private TShift $tShift;

	/**
	 * 対象シフトタイプ
	 *
	 * @var MShiftType
	 */
	private MShiftType $mShiftType;

	/**
	 * 新規かどうか
	 *
	 * @var boolean
	 */
	private bool $isAdd;

	/**
	 * 対象年月カレンダー
	 *
	 * @var array
	 */
	private array $calendar;

	/**
	 * 対象月初日
	 *
	 * @var DateTime
	 */
	private DateTime $firstDay;

	/**
	 * 対象月末日
	 *
	 * @var DateTime
	 */
	private DateTime $lastDay;

	/**
	 * シフト必須キー
	 *
	 * @var array
	 */
	private array $needKey = [
		'shift_ym' => null,
		'shift_type_cd' => null,
		'rev' => null,
	];

	/**
	 * 表示時 - レスポンスボディ
	 *
	 * @var array
	 */
	private array $resBody = [
		'max_rev' => null,
		'shift_name' => null,
		'week_resource' => null,
		'shift_resource' => null,
		'staff_resource' => null,
		'present_works' => null,
	];

	/**
	 * 登録時 - リクエストデータ
	 *
	 * @var array
	 */
	private array $reqData = [
		'shift_name' => null,
		'shift_resource' => null,
		'staff_resource' => null,
	];

	public function __construct(MStaff $loginStaff)
	{
		parent::__construct();

		//初期化
		$this->tShift = new TShift();
		$this->mShiftType = new MShiftType();

		$this->firstDay = new DateTime();
		$this->lastDay = new DateTime();

		//ログインユーザー情報を受取
		$this->loginStaff = $loginStaff;

		//履歴用モデル
		$this->historyModel = new HistoryModel($loginStaff);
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
	 * リソースを作成
	 *
	 * @param array|null $data
	 * @return boolean
	 */
	public function createResource(?array $data): bool
	{

		// パラメーター判定
		foreach (array_keys($this->needKey) as $k) {
			if (!$data || !isset($data[$k]) || !is_numeric($data[$k])) {
				$this->message = "パラメータが不正です。";
				return false;
			}
			$this->needKey[$k] = $data[$k];
		}

		// シフトタイプ確認
		$mShiftTypeModel = new MShiftTypeModel();
		$this->mShiftType = $mShiftTypeModel->read(['shift_type_cd' => $this->needKey['shift_type_cd']]);

		if (!$this->mShiftType) {
			$this->message = "選択されたシフトタイプは削除された可能性があります。";
			return false;
		}

		// 0:新規、それ以外:編集
		$this->isAdd = ($this->needKey['rev'] < 1);

		// カレンダー作成
		$this->_createCalendar();

		// リソース作成
		if ($this->isAdd) {
			$this->_createAddResource();
		} else {
			$this->_createEditResource();
		}

		if (!$this->resBody['shift_resource']) {
			$this->message = "シフトリソースが設定されていません。シフトを作成する場合は、<a href=" . site_url('shifttype/resource/' . $this->mShiftType->shift_type_cd) . ">シフトリソースを設定</a>してください。";
			return false;
		}

		if (!$this->resBody['staff_resource']) {
			$this->message = "スタッフ能力が設定されていません。シフトを作成する場合は、<a href=" . site_url('staff') . ">スタッフ一覧</a>から各スタッフ能力を設定してください。";
			return false;
		}

		// 曜日タイプリソース作成
		$this->_createWeekResource();

		// 最新リビジョン取得
		$this->resBody['max_rev'] = $this->getMaxRev();

		return true;
	}

	/**
	 * 対象年月のカレンダーを作成する
	 *
	 * @return void
	 */
	private function _createCalendar(): void
	{
		// 年月を分割
		$year = substr($this->needKey['shift_ym'], 0, 4);
		$month = substr($this->needKey['shift_ym'], 4, 2);

		$this->firstDay = new DateTime('first day of' . $year . '-' . $month);
		$this->lastDay = new DateTime('last day of' . $year . '-' . $month);

		// 祝日取得
		$mHolidayModel = new MHolidayModel();
		$mHoliday = $mHolidayModel->list([
			'holiday >=' => $this->firstDay->format('Y-m-d'),
			'holiday <=' => $this->lastDay->format('Y-m-d')
		]);

		$holidays = [];

		foreach ($mHoliday as $v) {
			$holidays[] = $v->holiday;
		}

		$result = [];

		for ($day = 1; $day <= $this->lastDay->format('d'); $day++) {

			// 一旦Entityへ
			$sCalendar = new ApiCalendar($year, $month, $day);

			// 対象日が祝日かどうか
			$isHoliday = in_array($sCalendar->getTargetDateFormat('Y-m-d'), $holidays);

			// 曜日タイプをセット
			$sCalendar->setWeekType($isHoliday);

			$result[] = $sCalendar;
		}

		$this->calendar = $result;
	}

	/**
	 * 新規リソースを作成する
	 *
	 * @return void
	 */
	private function _createAddResource(): void
	{

		/**
		 * シフトリソース作成
		 */

		// シフト名はシフトタイプ名を初期表示
		$this->resBody['shift_name'] = $this->mShiftType->shift_type_name;

		// リソースマスタを取得
		$mShiftResourceModel = new MShiftResourceModel();
		$resource = $mShiftResourceModel->list(['shift_type_cd' => $this->needKey['shift_type_cd']]);

		// 必要リソース
		$require = [];

		foreach ($resource as $r) {

			if (!array_key_exists($r->ability_cd, $require)) {
				$require[$r->ability_cd] = [];
			}

			// 能力と曜日タイプごとに・・・
			$require[$r->ability_cd][$r->week_type_cd] = [
				'require_resource' => $r->require_resource,
				'require_ability_pt' => $r->require_ability_pt,
			];
		}

		// 能力マスタを取得
		$mShiftAbilityModel = new MShiftAbilityModel();
		$ability = $mShiftAbilityModel->list(['shift_type_cd' => $this->needKey['shift_type_cd']]);

		// 結果配列
		$resultAbility = [];

		foreach ($ability as $v) {

			$shiftResource = new ApiShiftResource($this->calendar);
			$shiftResource->fill($v);
			$shiftResource->setAbilityName();

			$data = array_key_exists($v->ability_cd, $require) ? $require[$v->ability_cd] : [];

			// 必要リソースをセットする
			$shiftResource->setResult($data, $v->sort);

			$resultAbility[] = $shiftResource->toArray();
		}

		if (!$resultAbility) {
			return;
		}

		$this->resBody['shift_resource'] = $resultAbility;


		/**
		 * スタッフリソース作成
		 */

		// シフト名はシフトタイプ名を初期表示
		$this->resBody['shift_name'] = $this->mShiftType->shift_type_name;

		// スタッフ（マスタベース）を取得
		$sql = "";
		$sql .= " SELECT ";
		$sql .= "   SA.ability_cd, ";
		$sql .= "   A.ability_name, ";
		$sql .= "   SA.staff_no, ";
		$sql .= "   S.staff_name, ";
		$sql .= "   SA.ability_pt, ";
		$sql .= "   S.week_workday, ";
		$sql .= "   S.week_holiday, ";
		$sql .= "   S.avoid_stepstone_flg, ";
		$sql .= "   S.twice_work_flg, ";
		$sql .= "   S.weekly_standard_working_time, ";
		$sql .= "   S.attendance_staff_no, ";
		$sql .= "   SA.priority, ";
		$sql .= " 	COALESCE( ";
		$sql .= " 		( ";
		$sql .= " 			CASE ";
		$sql .= " 				WHEN A.planned_working_time IS NULL THEN MST.planned_working_time ";
		$sql .= " 				ELSE A.planned_working_time ";
		$sql .= " 			END ";
		$sql .= " 		), ";
		$sql .= " 		0 ";
		$sql .= " 	) AS planned_working_time, ";
		$sql .= "   S.sort ";
		$sql .= " FROM ";
		$sql .= "   m_staff_ability AS SA ";
		$sql .= "   LEFT JOIN m_staff AS S ON S.staff_no = SA.staff_no ";
		$sql .= "   LEFT JOIN m_shift_type AS MST ON MST.shift_type_cd = SA.shift_type_cd ";
		$sql .= "   LEFT JOIN m_shift_ability AS A ON A.shift_type_cd = SA.shift_type_cd AND A.ability_cd = SA.ability_cd ";
		$sql .= " WHERE ";
		$sql .= "   SA.shift_type_cd = " . $this->db->escape($this->needKey['shift_type_cd']) . " ";
		$sql .= "   AND S.disabled_flg = 0 ";
		$sql .= " ORDER BY ";
		$sql .= "   A.sort ASC, ";
		$sql .= "   A.ability_cd ASC, ";
		$sql .= "   S.sort ASC, ";
		$sql .= "   S.staff_no ASC ";

		$query = $this->db->query($sql);
		$staff = $query->getResult();

		// 希望休を取得
		$requests = $this->getStaffRequest($this->firstDay, $this->lastDay);

		// スタッフの他シフトを検索
		$others = $this->_searchStaffOtherShift();

		$planned_worktimes = $this->_searchPlannedWorktimeOtherShift();

		// 結果配列
		$resultStaff = [];
		$presentWorks = [];

		foreach ($staff as $v) {

			// 固定休
			$holidays = [];

			// 固定休があればカンマで分割
			if (!is_null($v->week_holiday)) {
				$holidays = explode(',', $v->week_holiday);
			}

			$staffResource = new ApiStaffResource($this->calendar);
			$staffResource->fill($v);
			$staffResource->setAbilityName();

			$data = [
				'holidays' => $holidays,
				'requests' => array_key_exists($v->staff_no, $requests) ? $requests[$v->staff_no] : [],
				'works' => [],
				'others' => array_key_exists($v->staff_no, $others) ? $others[$v->staff_no] : [],
				'present' => [],
				'plan_times' => array_key_exists($v->staff_no, $planned_worktimes) ? $planned_worktimes[$v->staff_no] : []
			];

			// 結果をセット
			$staffResource->setResult($data);

			$resultStaff[] = $staffResource->toArray();

			$staffPresentWorks = new ApiStaffPresentCalendar($this->calendar);
			$staffPresentWorks->fill($v);
		}

		$this->resBody['staff_resource'] = $resultStaff;
		$this->resBody['present_works'] = $presentWorks;
	}

	/**
	 * 編集リソースを作成する
	 *
	 * @return void
	 */
	private function _createEditResource(): void
	{
		/**
		 * シフトリソース作成
		 */
		// t_shiftからshift_nameを取得
		$tShiftModel = new ShiftModel();
		$shift = $tShiftModel->getShift($this->needKey['shift_ym'], $this->needKey['shift_type_cd'], $this->needKey['rev']);
		$this->resBody['shift_name'] = $shift->shift_name;

		// シフト設定を取得
		$sql = "";
		$sql .= " SELECT ";
		$sql .= "   SS.target_date, ";
		$sql .= "   SS.ability_cd, ";
		$sql .= "   SA.ability_name, ";
		$sql .= "   SS.week_type_cd, ";
		$sql .= "   SS.require_resource, ";
		$sql .= "   SS.require_ability_pt, ";
		$sql .= "   MS.sort ";
		$sql .= " FROM ";
		$sql .= "   t_shift_settings AS SS ";
		$sql .= "   LEFT JOIN ( ";
		$sql .= "   	SELECT  ";
		$sql .= "   		shift_type_cd, ";
		$sql .= "   		ability_cd, ";
		$sql .= "   		MIN(sort) AS sort ";
		$sql .= "   	FROM ";
		$sql .= "   		t_shift_settings ";
		$sql .= "   	WHERE ";
		$sql .= " 	  shift_ym = " . $this->db->escape($this->needKey['shift_ym']) . " ";
		$sql .= " 	  AND shift_type_cd = " . $this->db->escape($this->needKey['shift_type_cd']) . " ";
		$sql .= " 	  AND rev = " . $this->db->escape($this->needKey['rev']) . " ";
		$sql .= " 	GROUP BY  ";
		$sql .= " 		shift_type_cd, ";
		$sql .= " 		ability_cd  		 ";
		$sql .= "   ) AS MS ON MS.shift_type_cd = SS.shift_type_cd AND MS.ability_cd = SS.ability_cd ";
		$sql .= "   LEFT JOIN m_shift_ability AS SA ON SA.shift_type_cd = SS.shift_type_cd AND SA.ability_cd = SS.ability_cd ";
		$sql .= " WHERE ";
		$sql .= "   SS.shift_ym = " . $this->db->escape($this->needKey['shift_ym']) . " ";
		$sql .= "   AND SS.shift_type_cd = " . $this->db->escape($this->needKey['shift_type_cd']) . " ";
		$sql .= "   AND SS.rev = " . $this->db->escape($this->needKey['rev']) . " ";
		$sql .= " ORDER BY ";
		$sql .= "   SA.sort ASC, ";
		$sql .= "   MS.sort ASC, ";
		$sql .= "   SS.ability_cd ASC, ";
		$sql .= "   SS.target_date ASC ";

		$query = $this->db->query($sql);
		$settings = $query->getResult();

		// 結果配列
		$resultAbility = [];
		$shift = [];

		foreach ($settings as $v) {

			// まず対象日ごとのデータ作成
			$shiftCalendar = new ApiShiftCalendar();
			$v->target_date = new DateTime($v->target_date);
			$shiftCalendar->fill($v);

			$shift[] = $shiftCalendar->toArray();

			// 1ヶ月分詰めたら大枠にセットする
			if ($shiftCalendar->getTargetDateFormat('d') == $this->lastDay->format('d')) {

				$shiftResource = new ApiShiftResource();
				$shiftResource->fill($v);
				$shiftResource->setAbilityName();

				$shiftResource->shift = $shift;

				$resultAbility[] = $shiftResource->toArray();

				$shift = [];
			}
		}

		if (!$resultAbility) {
			return;
		}

		$this->resBody['shift_resource'] = $resultAbility;


		/**
		 * スタッフリソース作成
		 */


		// スタッフ（トランザクションベース）を取得
		$sql = "";
		$sql .= " SELECT ";
		$sql .= "   SSF.ability_cd, ";
		$sql .= "   SA.ability_name, ";
		$sql .= "   SSF.staff_no, ";
		$sql .= "   SSF.staff_name, ";
		$sql .= "   SSF.ability_pt, ";
		$sql .= "   S.week_workday, ";
		$sql .= "   S.week_holiday, ";
		$sql .= "   S.avoid_stepstone_flg, ";
		$sql .= "   S.twice_work_flg, ";
		$sql .= "   MS.weekly_standard_working_time, ";
		$sql .= "   MS.attendance_staff_no, ";
		$sql .= "   SSF.priority, ";
		$sql .= " 	COALESCE( ";
		$sql .= " 		( ";
		$sql .= " 			CASE ";
		$sql .= " 				WHEN SA.planned_working_time IS NULL THEN MST.planned_working_time ";
		$sql .= " 				ELSE SA.planned_working_time ";
		$sql .= " 			END ";
		$sql .= " 		), ";
		$sql .= " 		0 ";
		$sql .= " 	) AS planned_working_time, ";
		$sql .= "   SSF.sort ";
		$sql .= " FROM ";
		$sql .= "   t_shift_staff AS SSF ";

		// 能力の表示順をシフト設定から取得
		$sql .= "   LEFT JOIN ( ";
		$sql .= "     SELECT ";
		$sql .= "       shift_type_cd, ";
		$sql .= "       ability_cd, ";
		$sql .= "       MIN(sort) AS sort ";
		$sql .= "     FROM ";
		$sql .= "       t_shift_settings ";
		$sql .= "     WHERE ";
		$sql .= "       shift_ym = " . $this->db->escape($this->needKey['shift_ym']) . " ";
		$sql .= "       AND shift_type_cd = " . $this->db->escape($this->needKey['shift_type_cd']) . " ";
		$sql .= "       AND rev = " . $this->db->escape($this->needKey['rev']) . " ";
		$sql .= "     GROUP BY ";
		$sql .= "       shift_type_cd, ";
		$sql .= "       ability_cd ";
		$sql .= "   ) AS SST ON SST.shift_type_cd = SSF.shift_type_cd AND SST.ability_cd = SSF.ability_cd ";

		$sql .= "   LEFT JOIN m_staff AS MS ON MS.staff_no = SSF.staff_no ";
		$sql .= "   LEFT JOIN m_shift_type AS MST ON MST.shift_type_cd = SSF.shift_type_cd ";

		$sql .= "   LEFT JOIN m_shift_ability AS SA ON SA.shift_type_cd = SSF.shift_type_cd AND SA.ability_cd = SSF.ability_cd ";
		// スタッフは論理削除されていないスタッフのみを表示
		$sql .= "INNER JOIN ( ";
		$sql .= "  	SELECT  ";
		$sql .= "  		* ";
		$sql .= "  	FROM  ";
		$sql .= "  		m_staff ";
		$sql .= "  	WHERE  ";
		$sql .= "  		disabled_flg = 0 ";
		$sql .= "  ) AS S ON S.staff_no = SSF.staff_no ";
		$sql .= " WHERE ";
		$sql .= "   SSF.shift_ym = " . $this->db->escape($this->needKey['shift_ym']) . " ";
		$sql .= "   AND SSF.shift_type_cd = " . $this->db->escape($this->needKey['shift_type_cd']) . " ";
		$sql .= "   AND SSF.rev = " . $this->db->escape($this->needKey['rev']) . " ";
		$sql .= " ORDER BY ";
		$sql .= "   SST.sort ASC, ";
		$sql .= "   SST.ability_cd ASC, ";
		$sql .= "   SSF.sort ASC, ";
		$sql .= "   SSF.staff_no ASC ";

		$query = $this->db->query($sql);
		$staff = $query->getResult();

		// 希望休を取得
		$requests = $this->getStaffRequest($this->firstDay, $this->lastDay);

		// 勤務日を取得
		$tShiftResourceModel = new TShiftResourceModel();
		$resource = $tShiftResourceModel->list($this->needKey);

		// 勤務日
		$workdays = [];
		$present = [];

		foreach ($resource as $r) {

			if (!array_key_exists($r->staff_no, $workdays)) {
				$workdays[$r->staff_no] = [];
			}

			if (!array_key_exists($r->staff_no, $present)) {
				$present[$r->staff_no] = [];
			}

			// スタッフNOと能力ごとに・・・
			$workdays[$r->staff_no][$r->ability_cd][] = $r->target_date;

			if (array_key_exists($r->target_date, $present[$r->staff_no])) {
				$present[$r->staff_no][$r->target_date]++;
			} else {
				$present[$r->staff_no][$r->target_date] = 1;
			}
		}

		// スタッフの他シフトを検索
		$others = $this->_searchStaffOtherShift();

		// 他シフトの予定勤務時間を取得
		$planned_worktimes = $this->_searchPlannedWorktimeOtherShift();

		// 結果配列
		$resultStaff = [];

		foreach ($staff as $v) {

			// 固定休
			$holidays = [];

			// 固定休があればカンマで分割
			if (!is_null($v->week_holiday)) {
				$holidays = explode(',', $v->week_holiday);
			}

			$staffResource = new ApiStaffResource($this->calendar);
			$staffResource->fill($v);
			$staffResource->setAbilityName();

			$data = [
				'holidays' => $holidays,
				'requests' => array_key_exists($v->staff_no, $requests) ? $requests[$v->staff_no] : [],
				'works' => array_key_exists($v->staff_no, $workdays) ? $workdays[$v->staff_no] : [],
				'others' => array_key_exists($v->staff_no, $others) ? $others[$v->staff_no] : [],
				'present' => array_key_exists($v->staff_no, $present) ? $present[$v->staff_no] : [],
				'plan_times' => array_key_exists($v->staff_no, $planned_worktimes) ? $planned_worktimes[$v->staff_no] : []
			];

			// 結果をセット
			$staffResource->setResult($data);

			$resultStaff[] = $staffResource->toArray();
		}

		$this->resBody['staff_resource'] = $resultStaff;
	}

	/**
	 * 曜日タイプリソースを作成する
	 *
	 * @return void
	 */
	private function _createWeekResource(): void
	{
		// リソースマスタ取得
		$sql = "";

		$sql .= " SELECT ";
		$sql .= " 	MSR.week_type_cd, ";
		$sql .= " 	MSR.sort, ";
		$sql .= " 	MSR.ability_cd, ";
		$sql .= " 	MSR.require_resource, ";
		$sql .= " 	MSR.require_ability_pt, ";
		$sql .= " 	MSA.ability_name ";
		$sql .= " FROM ";
		$sql .= " 	m_shift_resource AS MSR ";
		$sql .= " 	LEFT JOIN m_shift_ability AS MSA ON MSA.shift_type_cd = MSR.shift_type_cd AND MSA.ability_cd = MSR.ability_cd ";
		$sql .= " WHERE ";
		$sql .= " 	MSR.shift_type_cd = " . $this->db->escape($this->needKey['shift_type_cd']) . " ";
		$sql .= " ORDER BY ";
		$sql .= " 	MSR.week_type_cd ASC, ";
		$sql .= " 	MSA.sort ASC, ";
		$sql .= " 	MSR.ability_cd ASC ";

		$query = $this->db->query($sql);
		$resource = $query->getResult();

		$result = [];

		// 列挙値ベースで作成
		foreach (eWeekType() as $k => $v) {

			$weekResoure = new ApiWeekResource($k, $v);

			foreach ($resource as $r) {

				if ($r->week_type_cd != $k) continue;

				$needAbility = new ApiWeekAbility();
				$needAbility->fill($r);
				$weekResoure->setResource($needAbility);
			}

			$result[] = $weekResoure->toArray();
		}

		$this->resBody['week_resource'] = $result;
	}

	/**
	 * スタッフの他シフトタイプ予定勤務時間を、open_flg = 1になっているシフトタイプ/リビジョンのもののみ検索する
	 *
	 * @return array
	 */
	private function _searchStaffOtherShift(): array
	{

		$sql = "";

		$sql .= " SELECT ";
		$sql .= "   SUB.shift_type_cd, ";
		$sql .= "   staff_no, ";
		$sql .= "   target_date AS other_date, ";
		$sql .= "   COUNT(*) AS work_cnt ";
		$sql .= " FROM ";

		// シフトタイプごとにopen_flgが1になっているものに関してはそのリビジョンを、それ以外は最新リビジョンをとる
		$sql .= "   t_shift_resource AS TSR ";
		$sql .= "   INNER JOIN ( ";

		//open_flg1のところはそのリビジョンを取る
		$sql .= "   	SELECT ";
		$sql .= "   		shift_ym, ";
		$sql .= "   		shift_type_cd, ";
		$sql .= "   		rev ";
		$sql .= "   	FROM ";
		$sql .= "   		t_shift ";
		$sql .= "   	WHERE ";
		$sql .= "   		shift_ym = " . $this->db->escape($this->needKey['shift_ym']) . " ";
		$sql .= "   		AND shift_type_cd NOT IN (" . $this->db->escape($this->needKey['shift_type_cd']) . ") ";
		$sql .= "   		AND open_flg = 1 ";
		$sql .= "   	GROUP BY ";
		$sql .= "   		shift_ym, ";
		$sql .= "   		shift_type_cd, ";
		$sql .= "   		rev ";
		$sql .= "		UNION ";

		// open_flg1のリビジョンが一つもなければ、そのシフトタイプの最新リビジョンを取ってくる
		$sql .= "     	 SELECT ";
		$sql .= "       	shift_ym, ";
		$sql .= "     	 	shift_type_cd, ";
		$sql .= "     	 	MAX(rev) AS rev ";
		$sql .= "     	 FROM ";
		$sql .= "     	 	t_shift ";
		$sql .= "     	 WHERE ";
		$sql .= "       	shift_ym = " . $this->db->escape($this->needKey['shift_ym']) . " ";
		$sql .= "       	AND shift_type_cd NOT IN (" . $this->db->escape($this->needKey['shift_type_cd']) . ") ";
		$sql .= "       	AND disabled_flg = 0 ";
		$sql .= "     	 GROUP BY ";
		$sql .= "       	shift_ym, ";
		$sql .= "     	 	shift_type_cd ";
		$sql .= "   	 HAVING ";
		$sql .= "   		MAX(open_flg) = 0 ";
		$sql .= "   ) AS SUB ON TSR.shift_ym = SUB.shift_ym ";
		$sql .= "   AND TSR.shift_type_cd = SUB.shift_type_cd ";
		$sql .= "   AND TSR.rev = SUB.rev ";

		$sql .= " GROUP BY ";
		$sql .= "   TSR.shift_type_cd, ";
		$sql .= "   TSR.staff_no, ";
		$sql .= "   TSR.target_date ";

		$sql .= " ORDER BY ";
		$sql .= "   TSR.shift_type_cd ASC, ";
		$sql .= "   TSR.staff_no ASC, ";
		$sql .= "   TSR.target_date ASC ";

		// $sql = "";

		// $sql .= " SELECT ";
		// $sql .= "   TS.shift_type_cd, ";
		// $sql .= "   TSR.staff_no, ";
		// $sql .= "   TSR.target_date AS other_date, ";
		// $sql .= "   TSR.cnt AS work_cnt ";
		// $sql .= " FROM ";

		// // シフトタイプごとにopen_flgが1になっているところのリビジョンを求める
		// $sql .= "   ( ";
		// $sql .= "     SELECT ";
		// $sql .= "       shift_ym, ";
		// $sql .= "       shift_type_cd, ";
		// $sql .= "       rev ";
		// $sql .= "     FROM ";
		// $sql .= "       t_shift ";
		// $sql .= "     WHERE ";
		// $sql .= "       shift_ym = " . $this->db->escape($this->needKey['shift_ym']) . " ";
		// $sql .= "       AND open_flg = 1 ";
		// $sql .= "     GROUP BY ";
		// $sql .= "       shift_ym, ";
		// $sql .= "       shift_type_cd, ";
		// $sql .= "       rev ";
		// $sql .= "   ) AS TS ";

		// // 対象タイプ以外のスタッフ勤務数（↑で取得したリビジョンのものだけJOIN）
		// $sql .= "   INNER JOIN ( ";
		// $sql .= "     SELECT ";
		// $sql .= "       shift_ym, ";
		// $sql .= "       shift_type_cd, ";
		// $sql .= "       rev, ";
		// $sql .= "       staff_no, ";
		// $sql .= "       target_date, ";
		// $sql .= "       COUNT(target_date) AS cnt ";
		// $sql .= "     FROM ";
		// $sql .= "       t_shift_resource ";
		// $sql .= "     WHERE ";
		// $sql .= "       shift_ym = " . $this->db->escape($this->needKey['shift_ym']) . " ";
		// $sql .= "       AND shift_type_cd NOT IN (" . $this->db->escape($this->needKey['shift_type_cd']) . ") ";
		// $sql .= "     GROUP BY ";
		// $sql .= "       shift_ym, ";
		// $sql .= "       shift_type_cd, ";
		// $sql .= "       rev, ";
		// $sql .= "       staff_no, ";
		// $sql .= "       target_date ";
		// $sql .= "   ) AS TSR ON TSR.shift_type_cd = TS.shift_type_cd AND TSR.rev = TS.rev ";

		// $sql .= " ORDER BY ";
		// $sql .= "   TSR.shift_type_cd ASC, ";
		// $sql .= "   TSR.staff_no ASC, ";
		// $sql .= "   TSR.target_date ASC ";

		$query = $this->db->query($sql);

		$result = [];

		foreach ($query->getResult() as $v) {
			$result[$v->staff_no][$v->other_date]['cnt'] = $v->work_cnt;
		}

		return $result;
	}

	/**
	 * 別シフトタイプの予定勤務時間を取得する
	 * _searchStaffOtherShiftとはcountの集計区間が異なるのでもう一つSQLを打つ
	 */
	public function _searchPlannedWorktimeOtherShift(): array
	{
		$sql = "";

		$sql .= " SELECT ";
		$sql .= " 	BASE.staff_no, ";
		$sql .= " 	BASE.target_date, ";
		$sql .= "     ( ";
		$sql .= "         SUM( ";
		$sql .= "             FLOOR(COALESCE(PLANNED.planned_working_time, 0)) * 60 ";
		$sql .= "             + ";
		$sql .= "             ROUND( ";
		$sql .= "                 (COALESCE(PLANNED.planned_working_time, 0) ";
		$sql .= "                  - FLOOR(COALESCE(PLANNED.planned_working_time, 0))) * 100 ";
		$sql .= "             ) ";
		$sql .= "         ) DIV 60 ";
		$sql .= "         + ";
		$sql .= "         MOD( ";
		$sql .= "             SUM( ";
		$sql .= "                 FLOOR(COALESCE(PLANNED.planned_working_time, 0)) * 60 ";
		$sql .= "                 + ";
		$sql .= "                 ROUND( ";
		$sql .= "                     (COALESCE(PLANNED.planned_working_time, 0) ";
		$sql .= "                      - FLOOR(COALESCE(PLANNED.planned_working_time, 0))) * 100 ";
		$sql .= "                 ) ";
		$sql .= "             ), 60 ";
		$sql .= "         ) / 100 ";
		$sql .= "     ) AS planned_working_time ";

		$sql .= " FROM ";
		$sql .= " 	( ";
		$sql .= "         SELECT TSR.* ";
		$sql .= "         FROM t_shift_resource AS TSR ";
		$sql .= " 		INNER JOIN ( ";
		$sql .= " 			 ";
		$sql .= " 			SELECT ";
		$sql .= " 				shift_ym, ";
		$sql .= " 				shift_type_cd, ";
		$sql .= " 				rev ";
		$sql .= " 			FROM ";
		$sql .= " 				t_shift ";
		$sql .= " 			WHERE ";
		$sql .= "       	shift_ym = " . $this->db->escape($this->needKey['shift_ym']) . " ";
		$sql .= "       	AND shift_type_cd NOT IN (" . $this->db->escape($this->needKey['shift_type_cd']) . ") ";
		$sql .= " 				AND open_flg = 1 ";
		$sql .= " 			GROUP BY ";
		$sql .= " 				shift_ym, ";
		$sql .= " 				shift_type_cd, ";
		$sql .= " 				rev ";
		// $sql .= " 			UNION ";
		// $sql .= " 			SELECT ";
		// $sql .= " 				shift_ym, ";
		// $sql .= " 				shift_type_cd, ";
		// $sql .= " 				MAX(rev) AS rev ";
		// $sql .= " 			FROM ";
		// $sql .= " 				t_shift ";
		// $sql .= " 			WHERE ";
		// $sql .= "       	shift_ym = " . $this->db->escape($this->needKey['shift_ym']) . " ";
		// $sql .= "       	AND shift_type_cd NOT IN (" . $this->db->escape($this->needKey['shift_type_cd']) . ") ";
		// $sql .= "			AND disabled_flg = 0";
		// $sql .= " 			GROUP BY ";
		// $sql .= " 				shift_ym, ";
		// $sql .= " 				shift_type_cd ";
		// $sql .= " 			HAVING ";
		// $sql .= " 				MAX(open_flg) = 0 ";
		$sql .= " 		) AS SUB ON TSR.shift_ym = SUB.shift_ym ";
		$sql .= " 		AND TSR.shift_type_cd = SUB.shift_type_cd ";
		$sql .= " 		AND TSR.rev = SUB.rev ";
		$sql .= " 	) AS BASE ";
		$sql .= " 	LEFT JOIN ( ";
		$sql .= " 		SELECT ";
		$sql .= " 			MST.shift_type_cd, ";
		$sql .= " 			MSA.ability_cd, ";
		$sql .= " 			COALESCE( ";
		$sql .= " 				CASE ";
		$sql .= " 					 ";
		$sql .= " 					WHEN MSA.planned_working_time IS NULL THEN MST.planned_working_time ";
		$sql .= " 					ELSE MSA.planned_working_time ";
		$sql .= " 				END, ";
		$sql .= " 				0 ";
		$sql .= " 			) AS planned_working_time ";
		$sql .= " 		FROM ";
		$sql .= " 			m_shift_type AS MST ";
		$sql .= " 			LEFT JOIN m_shift_ability AS MSA ON MSA.shift_type_cd = MST.shift_type_cd ";
		$sql .= " 	) AS PLANNED ON PLANNED.shift_type_cd = BASE.shift_type_cd ";
		$sql .= " 	AND PLANNED.ability_cd = BASE.ability_cd ";

		$sql .= "   WHERE ";
		$sql .= "   	BASE.target_date >= CURRENT_DATE() ";

		$sql .= " GROUP BY ";
		$sql .= " 	BASE.staff_no, ";
		$sql .= " 	BASE.target_date ";

		$sql .= " ORDER BY ";
		$sql .= "     BASE.staff_no ASC, ";
		$sql .= "     BASE.target_date ASC";

		$query = $this->db->query($sql);

		$result = [];

		foreach ($query->getResult() as $v) {
			$result[$v->staff_no][$v->target_date]['planned_working_time'] = (float) $v->planned_working_time;
		}

		return $result;
	}


	/**
	 * リソースを登録
	 *
	 * @param array|null $data
	 * @return boolean
	 */
	public function saveResource(?array $data): bool
	{
		// パラメーター判定
		foreach (array_keys($this->needKey) as $k) {
			if (!$data || !isset($data[$k]) || !is_numeric($data[$k])) {
				$this->message = "パラメータが不正です。";
				return false;
			}
			$this->needKey[$k] = $data[$k];
		}

		// 登録リソースがあるか
		foreach (array_keys($this->reqData) as $k) {
			// 配列だけはnull判定する(シフト名はnullを許容できる, そのほかのキーは上で判定済み)
			if (!array_key_exists($k, $data) || (!$data[$k] && is_array($data[$k]))) {
				$this->message = "パラメータが不正です。";
				return false;
			}
			$this->reqData[$k] = $data[$k];
		}

		// シフトタイプ確認
		$mShiftTypeModel = new MShiftTypeModel();
		$this->mShiftType = $mShiftTypeModel->read(['shift_type_cd' => $this->needKey['shift_type_cd']]);

		if (!$this->mShiftType) {
			$this->message = "選択されたシフトタイプは削除された可能性があります。";
			return false;
		}

		// 0:新規、それ以外:編集
		$this->isAdd = ($this->needKey['rev'] < 1);

		// シフトヘッダをセット
		$this->tShift->fill($this->needKey);

		// リソース登録
		if ($this->isAdd) {
			$result = $this->_addResource();
		} else {
			$result = $this->_editResource();
		}

		return $result;
	}

	/**
	 * 登録処理
	 *
	 * @return boolean
	 */
	private function _addResource(): bool
	{
		/**
		 * データ作成
		 */

		// 最新リビジョン+1
		$maxRev = $this->getMaxRev();
		$this->tShift->rev = ++$maxRev;

		// t_shift_settings
		$settings = $this->_createShiftSettings();

		// t_shift_staff
		$staff = $this->_createShiftStaff();

		// t_shift_resource
		$resource = $this->_createShiftResource();

		/**
		 * DB処理
		 */

		$now = new DateTime();

		// メタ情報
		$ymd = $now->format('Y-m-d H:i:s');
		$user = $this->loginStaff->staff_name;

		// トランザクション開始
		$this->db->transStart();

		// t_shift
		$tShiftModel = new TShiftModel();

		$this->tShift->shift_name = (is_string($this->reqData['shift_name']) ? (string)$this->reqData['shift_name'] : null);
		$this->tShift->create_date = $ymd;
		$this->tShift->create_user = $user;
		$this->tShift->last_modify = $ymd;
		$this->tShift->last_modify_user = $user;
		$tShiftModel->add($this->tShift);

		// t_shift_settings
		$tShiftSettingsModel = new TShiftSettingsModel();

		foreach ($settings as $v) {
			$v->create_date = $ymd;
			$v->create_user = $user;
			$v->last_modify = $ymd;
			$v->last_modify_user = $user;
			$tShiftSettingsModel->add($v);
		}

		// t_shift_staff
		$tShiftStaffModel = new TShiftStaffModel();

		foreach ($staff as $v) {
			$v->create_date = $ymd;
			$v->create_user = $user;
			$v->last_modify = $ymd;
			$v->last_modify_user = $user;
			$tShiftStaffModel->add($v);
		}

		// t_shift_resource
		$tShiftResourceModel = new TShiftResourceModel();

		foreach ($resource as $v) {
			$v->create_date = $ymd;
			$v->create_user = $user;
			$v->last_modify = $ymd;
			$v->last_modify_user = $user;
			$tShiftResourceModel->add($v);
		}

		// トランザクション終了
		$this->db->transComplete();

		$result = $this->db->transStatus();

		//成否
		if ($result) {
			//成功
			$message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」のシフト「" . $this->tShift->getShiftYmFormat('Y年m月') . "分 リビジョン" . $this->tShift->rev . "」を新規登録しました。";
		} else {
			//失敗時
			$message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」のシフト「" . $this->tShift->getShiftYmFormat('Y年m月') . "分 リビジョン" . $this->tShift->rev . "」の新規登録処理に失敗しました。";
		}

		//履歴とメッセージをセット
		$this->historyModel->add($message, $result);
		$this->message = $message;

		return $result;
	}

	/**
	 * 更新処理
	 *
	 * @return boolean
	 */
	private function _editResource(): bool
	{
		/**
		 * データ作成
		 */

		// t_shift(DBから更新対象を取得)
		$tShiftModel = new TShiftModel();
		$this->tShift = $tShiftModel->read($this->needKey);

		if (!$this->tShift) {
			$this->message = "選択されたシフトは削除された可能性があります。";
			return false;
		}

		// t_shift_staff(DBから更新対象を取得)
		$tShiftStaffModel = new TShiftStaffModel();
		$staff = $tShiftStaffModel->list($this->needKey);

		// t_shift_settings
		$settings = $this->_createShiftSettings();

		// t_shift_resource
		$resource = $this->_createShiftResource();

		/**
		 * DB処理
		 */

		$now = new DateTime();

		// メタ情報
		$ymd = $now->format('Y-m-d H:i:s');
		$user = $this->loginStaff->staff_name;

		// トランザクション開始
		$this->db->transStart();

		// t_shift(メタとシフト名を更新)
		$this->tShift->shift_name = (is_string($this->reqData['shift_name']) ? (string)$this->reqData['shift_name'] : null);
		$this->tShift->last_modify = $ymd;
		$this->tShift->last_modify_user = $user;
		$tShiftModel->edit($this->tShift);

		// リクエストされたデータのスタッフNO配列(画面に表示されていないデータは更新時にDBから完全に消去したいため)
		$id_list = array_column($this->reqData['staff_resource'], 'staff_no');
		// t_shift_staff(メタのみ更新)
		foreach ($staff as $v) {
			// リクエストデータと現在DBに存在するデータの中で差分を取り、差分スタッフはDBから削除
			if (!in_array($v->staff_no, $id_list)) {
				$tShiftStaffModel->Remove($v);
			} else {
				$v->last_modify = $ymd;
				$v->last_modify_user = $user;
				$tShiftStaffModel->edit($v);
			}
		}

		// t_shift_settings(delete→insert)
		$tShiftSettingsModel = new TShiftSettingsModel();
		$tShiftSettingsModel->removeWhere($this->needKey);

		foreach ($settings as $v) {
			$v->create_date = $ymd;
			$v->create_user = $user;
			$v->last_modify = $ymd;
			$v->last_modify_user = $user;
			$tShiftSettingsModel->add($v);
		}

		// t_shift_resource(delete→insert)
		$tShiftResourceModel = new TShiftResourceModel();
		$tShiftResourceModel->removeWhere($this->needKey);

		foreach ($resource as $v) {
			$v->create_date = $ymd;
			$v->create_user = $user;
			$v->last_modify = $ymd;
			$v->last_modify_user = $user;
			$tShiftResourceModel->add($v);
		}

		// トランザクション終了
		$this->db->transComplete();

		$result = $this->db->transStatus();

		//成否
		if ($result) {
			//成功
			$message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」のシフト「" . $this->tShift->getShiftYmFormat('Y年m月') . "分 リビジョン" . $this->tShift->rev . "」を更新しました。";
		} else {
			//失敗時
			$message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」のシフト「" . $this->tShift->getShiftYmFormat('Y年m月') . "分 リビジョン" . $this->tShift->rev . "」の更新処理に失敗しました。";
		}

		//履歴とメッセージをセット
		$this->historyModel->add($message, $result);
		$this->message = $message;

		return $result;
	}

	/**
	 * 追加するシフト設定を作成する
	 *
	 * @return array
	 */
	private function _createShiftSettings(): array
	{
		$result = [];

		foreach ($this->reqData['shift_resource'] as $rsc) {

			foreach ($rsc['shift'] as $s) {

				// DateTimeオブジェクトをフォーマットして詰め替え
				$target_date = new DateTime($s['target_date']['date']);
				$s['target_date'] = $target_date->format('Y-m-d');

				$tSettings = new TShiftSettings();
				$tSettings->fill($s);
				$tSettings->setShiftHeader($this->tShift);

				$tSettings->ability_cd = $rsc['ability_cd'];

				$result[] = $tSettings;
			}
		}

		return $result;
	}

	/**
	 * 追加する対応スタッフを作成する
	 *
	 * @return array
	 */
	private function _createShiftStaff(): array
	{
		$result = [];

		foreach ($this->reqData['staff_resource'] as $v) {

			$tStaff = new TShiftStaff();
			$tStaff->fill($v);
			$tStaff->setShiftHeader($this->tShift);

			$result[] = $tStaff;
		}

		return $result;
	}

	/**
	 * 追加するシフトリソースを作成する
	 *
	 * @return array
	 */
	private function _createShiftResource(): array
	{
		$result = [];

		foreach ($this->reqData['staff_resource'] as $v) {

			foreach ($v['shift'] as $s) {

				// 勤務日以外は登録しない
				if (!$s['workday_flg']) continue;

				$tResource = new TShiftResource();
				$tResource->fill($v);
				$tResource->setShiftHeader($this->tShift);

				// DateTimeオブジェクトをフォーマットして詰め替え
				$target_date = new DateTime($s['target_date']['date']);
				$tResource->target_date = $target_date->format('Y-m-d');

				// TODO 生成番号
				$tResource->createShiftNo();

				$result[] = $tResource;
			}
		}

		return $result;
	}

	/**
	 * スタッフ希望休を取得する
	 *
	 * @return array
	 */
	public function getStaffRequest(DateTime $from, DateTime $to): array
	{
		$mStaffRequestModel = new MStaffRequestModel();
		$mRequest = $mStaffRequestModel->list([
			'request_date >=' => $from->format('Y-m-d'),
			'request_date <=' => $to->format('Y-m-d'),
		]);

		$result = [];

		foreach ($mRequest as $v) {

			if (!array_key_exists($v->staff_no, $result)) {
				$mRequest[$v->staff_no] = [];
			}

			// スタッフNOごとに詰めていく
			$result[$v->staff_no][] = $v->request_date;
		}

		return $result;
	}

	/**
	 * 最新リビジョンを取得する
	 *
	 * @return integer
	 */
	public function getMaxRev(): int
	{
		$sql = "";
		$sql .= " SELECT ";
		$sql .= "   MAX(rev) AS rev";
		$sql .= " FROM ";
		$sql .= "   t_shift ";
		$sql .= " WHERE ";
		$sql .= "   shift_ym = " . $this->db->escape($this->needKey['shift_ym']) . " ";
		$sql .= "   AND shift_type_cd = " . $this->db->escape($this->needKey['shift_type_cd']) . " ";

		$query = $this->db->query($sql);
		$row = $query->getRowArray();

		return ($row && $row['rev']) ? $row['rev'] : 0;
	}
}
