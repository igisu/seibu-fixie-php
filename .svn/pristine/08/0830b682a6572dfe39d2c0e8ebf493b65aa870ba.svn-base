<?php

namespace App\Models;

use App\Entities\Data\TShiftStaff;
use App\Entities\Data\TShift;
use App\Entities\Screen\ShiftDetail\ShiftCalendar;
use App\Entities\Screen\ShiftDetail\ShiftHeader;
use App\Entities\Screen\ShiftDetail\ShiftNeedAbility;
use App\Entities\Screen\ShiftDetail\ShiftRev;
use App\Entities\Screen\ShiftDetail\TargetMonthWorkTimeEntity;
use App\Models\Data\MHolidayModel;
use App\Models\Data\MStaffModel;
use App\Models\Data\MStaffRequestModel;
use App\Models\Data\TShiftResourceModel;
use App\Models\Data\TShiftSettingsModel;
use App\Models\Data\TShiftModel;
use App\Models\Data\TShiftStaffModel;
use DateTime;

class ShiftDetailModel extends BaseModel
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

	/**
	 * API通信エラー有無（trueでエラーあり）
	 *
	 * @var bool
	 */
	private bool $isApiError = false;


	/**
	 * コンストラクタ
	 *
	 * @param integer $ym
	 * @param integer $shiftTypeCd
	 * @param integer $rev
	 * @param boolean $isPrint 印刷用フラグ
	 */
	public function __construct(int $ym, int $shiftTypeCd, int $rev, bool $isPrint = false)
	{
		parent::__construct();

		//シフト鑑を取得
		$this->_selectShiftHeader($ym, $shiftTypeCd, $rev);

		//カレンダーを作成
		$this->_createCalendar();

		//シフト表を取得
		$this->_selectShiftList($isPrint);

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
	 * APIとの通信結果を取得する
	 */
	public function getIsApiError(): bool
	{
		return $this->isApiError;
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
		$sql .= " 	TS.open_flg, ";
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
	 * @param bool $isPrint 印刷用フラグ
	 * @return void
	 */
	private function _selectShiftList($isPrint): void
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
			$ability = new ShiftNeedAbility($this->header->getLastDay());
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

		//シフト印刷画面ではない場合には、全スタッフを表示する

		$sql = "";
		$sql .= " SELECT ";
		$sql .= "   TSS.* ";
		// 印刷でなければ、勤務時間関連の情報を取得する
		if (!$isPrint) {
			// $sql .= "   ,MS.staff_name ";
			$sql .= "   ,MS.attendance_staff_no ";
			$sql .= "   ,MS.weekly_standard_working_time ";
		}
		$sql .= " FROM ";
		$sql .= "   t_shift_staff AS TSS ";

		// 向こうのスタッフは実働を取得しないようにする(attendance_staff_no=nullで固定)
		if (!$isPrint) {
			$sql .= "   LEFT JOIN( ";
			$sql .= "   SELECT ";
			$sql .= "   	* ";
			$sql .= "   FROM ";
			$sql .= "   	m_staff ";
			$sql .= "   WHERE ";
			$sql .= "   	disabled_flg = 0 ";
			$sql .= "   ) AS MS ON MS.staff_no = TSS.staff_no ";
		}

		$sql .= " WHERE ";
		$sql .= "   TSS.shift_ym = " . $this->db->escape($this->header->shift_ym) . " ";
		$sql .= "   AND TSS.shift_type_cd = " . $this->db->escape($this->header->shift_type_cd) . " ";
		$sql .= "   AND TSS.rev = " . $this->db->escape($this->header->rev) . " ";
		$sql .= " ORDER BY ";
		$sql .= "   TSS.ability_cd ASC, ";
		$sql .= "   TSS.sort ASC, ";
		$sql .= "   TSS.staff_no ASC ";

		//シフト印刷画面の場合には、勤務回数が0の行を削除する
		if ($isPrint) {
			$sql = "";
			$sql .= " SELECT ";
			$sql .= "   TSS.* ";
			$sql .= " FROM ( ";
			$sql .= "   SELECT ";
			$sql .= " 		ability_cd, ";
			$sql .= "    	staff_no, ";
			$sql .= "    	shift_ym, ";
			$sql .= "    	shift_type_cd, ";
			$sql .= "    	rev ";
			$sql .= "   FROM ";
			$sql .= "    	t_shift_resource ";
			$sql .= "   WHERE ";
			$sql .= "    	shift_ym = " . $this->db->escape($this->header->shift_ym) . " ";
			$sql .= "    	AND shift_type_cd = " . $this->db->escape($this->header->shift_type_cd) . " ";
			$sql .= "    	AND rev = " . $this->db->escape($this->header->rev) . " ";
			$sql .= "   GROUP BY ";
			$sql .= "    	ability_cd, ";
			$sql .= "    	staff_no, ";
			$sql .= "    	shift_ym, ";
			$sql .= "    	shift_type_cd, ";
			$sql .= "    	rev ";
			$sql .= " ) AS TSR ";
			$sql .= " LEFT JOIN ( ";
			$sql .= "   SELECT ";
			$sql .= "    	* ";
			$sql .= "   FROM ";
			$sql .= "    	t_shift_staff ";
			$sql .= " ) AS TSS ON TSR.ability_cd = TSS.ability_cd ";
			$sql .= "   AND TSR.staff_no = TSS.staff_no ";
			$sql .= "   AND TSR.shift_ym = TSS.shift_ym ";
			$sql .= "   AND TSR.shift_type_cd = TSS.shift_type_cd ";
			$sql .= "   AND TSR.rev = TSS.rev ";
			$sql .= " GROUP BY ";
			$sql .= "   TSR.ability_cd, ";
			$sql .= "   TSR.staff_no";
			$sql .= " ORDER BY ";
			$sql .= "   TSS.ability_cd ASC, ";
			$sql .= "   TSS.sort ASC, ";
			$sql .= "   TSS.staff_no ASC ";
		}

		$query = $this->db->query($sql);
		$staffList = $query->getResult();

		$staffWorktimeList = [];

		// 印刷モードの場合、実働時間は必要ないので一連の処理をスキップする
		if (!$isPrint) {

			//シフトのスタッフ情報から、必要情報を抽出してリスト化
			$groupedStaffs = [];
			$seenCategories = [];
			// ループを回してグループ化とキーの絞り込みを同時に行う
			foreach ($staffList as $item) {
				$staffNo = $item->staff_no; // グループ化の基準にするキー

				// すでにこのカテゴリーを処理済みならスキップ
				if (in_array($staffNo, $seenCategories)) {
					continue;
				}

				// 処理済みリストに記録
				$seenCategories[] = $staffNo;

				// 必要なスタッフをフラットに追加していく
				$groupedStaffs[] = [
					'shift_staff_no'  => $item->staff_no,
					'shift_staff_name' => $item->staff_name,
					'attendance_staff_no'  => $item->attendance_staff_no,
					'weekly_standard_working_time' => $item->weekly_standard_working_time,
				];
			}

			// 勤務時間をリストに詰めていき、処理結果を受け取る
			$staffWorktimeList = $this->_getWorktime($groupedStaffs);
		}

		//件数を保存
		$this->abilityStaffCount = count($staffList);

		foreach ($staffList as $v) {

			if (!array_key_exists($v->ability_cd, $result)) {
				continue;
			}

			$tStaff = new TShiftStaff();
			$tStaff->fill($v);

			$result[$v->ability_cd]->setNeedStaff($tStaff, $staffWorktimeList);
		}

		//対応スタッフの実績を取得する
		$tShiftResource = new TShiftResourceModel();
		$staffResultList = $tShiftResource->list([
			'shift_ym' => $this->header->shift_ym,
			'shift_type_cd' => $this->header->shift_type_cd,
			'rev' => $this->header->rev,
		]);

		foreach ($staffResultList as $v) {
			if (!array_key_exists($v->ability_cd, $result)) {
				continue;
			}

			//値をセット
			$result[$v->ability_cd]->setResultResource($v);
		}

		//マスタ抽出用にユニークスタッフCDを作成
		$staffNoList = [];
		foreach ($staffList as $v) {
			if (in_array($v->staff_no, $staffNoList)) {
				continue;
			}
			$staffNoList[] = $v->staff_no;
		}

		//スタッフ希望休マスタを取得
		$mStaffRequestModel = new MStaffRequestModel();
		$requestList = $mStaffRequestModel->listInStaffNo([
			'request_date >= ' => $this->header->getFirstDay()->format('Y-m-d'),
			'request_date <= ' => $this->header->getLastDay()->format('Y-m-d'),
		], $staffNoList);

		//スタッフマスタを取得
		$mStaffModel = new MStaffModel();
		$mStaff = $mStaffModel->listInStaffNo($staffNoList);

		//希望休とスタッフマスタを結果へセット
		foreach ($result as $staffNeedAbility) {
			$staffNeedAbility->setStaffRequest($requestList);
			$staffNeedAbility->setStaffMaster($mStaff);
		}

		$this->shiftList = $result;
	}

	/**
	 * 実働時間を取得する
	 */
	private function _getWorktime(array $needStaffs): array
	{
		$result = [];

		// エラーを設定
		$apiError = false;

		// 勤怠連携FLGが立っている場合には、APIレスポンスデータを取得して勤務時間データをセット
		// 勤怠連携FLGが立っていなければ、DBから予定勤務時間データだけを取得してセット
		if ($this->siteSettings->getAttendanceIntegrationFlg() == 1) {
			try {
				// APIクライアント
				$client = \Config\Services::curlrequest();

				// APIリクエストデータを取得(1カ月分)
				$requestData = [
					'base_ym' => $this->header->shift_ym,
					'month_range' => 1,
					'months_before' => 0,
					'staffs' => $needStaffs,
				];

				$response = $client->post(
					$this->siteSettings->getWorkTimeBaseURL() . '/get_monthly_working_time',
					[
						'headers' => [
							'X-Fixie-Token' => getenv('fixie.token'),
							'Accept' => 'application/json',
						],
						'json' => $requestData,
					]
				);

				// 通信失敗した場合
				if ($response->getStatusCode() !== 200) {
					$apiError = true;
				}

				$apiResponse = json_decode($response->getBody(), true);
				$result = $this->_fillToMonthlyWorkTimeEntity($apiResponse['body']);
			} catch (\Throwable $e) {
				$apiError = true;
				log_message('error', $e->getMessage());
			}
		} else {
			$result = $this->_fillToMonthlyWorkTimeEntityNoAttendance($needStaffs);
		}

		// もしもAPIとの通信中に実働時間の取得に失敗した場合には、予定勤務時間だけを詰めて返す
		if ($apiError) {
			$result = $this->_fillToMonthlyWorkTimeEntityNoAttendance($needStaffs);
		}

		// APIとの接続結果をセット
		$this->isApiError = $apiError;

		return $result;
	}

	/**
	 * データを勤務時間配列に詰める(勤怠連携ありver)
	 */
	private function _fillToMonthlyWorkTimeEntity(array $apiResponse): array
	{
		$result = [];

		// 予定勤務時間データを取得
		$plannedWorkTime = $this->_getPlannedWorkTime();

		foreach ($apiResponse as $v) {
			$mwt = new TargetMonthWorkTimeEntity($this->header->shift_type_cd, $this->header->shift_ym, $this->header->rev);
			$mwt->setData($v);

			// 対象シフトの予定勤務時間配列を取得
			$planned = array_filter(
				$plannedWorkTime,
				function ($v) use ($mwt) {
					return $v->staff_no == $mwt->shift_staff_no;
				}
			);

			// 予定勤務時間をセット
			$mwt->setPlannedWorktime($planned);

			$result[] = $mwt;
		}

		return $result;
	}

	/**
	 * データを勤務時間配列に詰める(勤怠連携無しver)
	 */
	public function _fillToMonthlyWorkTimeEntityNoAttendance(array $needStaffs): array
	{
		$result = [];

		// 予定勤務時間データを取得
		$plannedWorkTime = $this->_getPlannedWorkTime();

		foreach ($needStaffs as $v) {
			$mwt = new TargetMonthWorkTimeEntity($this->header->shift_type_cd, $this->header->shift_ym, $this->header->rev);

			// スタッフの基本情報をセット
			$mwt->shift_staff_no = $v["shift_staff_no"];
			$mwt->shift_staff_name = (isset($v["shift_staff_name"])) ? $v["shift_staff_name"] : '';
			$mwt->weekly_standard_working_time = $v["weekly_standard_working_time"];

			// 対象シフトの予定勤務時間配列を取得
			$planned = array_filter(
				$plannedWorkTime,
				function ($v) use ($mwt) {
					return $v->staff_no == $mwt->shift_staff_no;
				}
			);

			// 予定勤務時間をセット
			$mwt->setPlannedWorktime($planned);

			$result[] = $mwt;
		}

		return $result;
	}

	/**
	 * 他シフトタイプと現在のシフトの予定勤務時間を取得
	 */
	private function _getPlannedWorkTime(): array
	{
		$result = [];

		// 基準表示年月の書式が不正の時
		if (!is_numeric($this->header->shift_ym)) {
			$this->header->shift_ym = (int)date('Ym');
		}

		//基準年月のnカ月前～基準年月のmカ月後まで表示
		$start_date = uGetYmMinusMonths((int)$this->header->shift_ym, 0);
		$end_date = (clone $start_date)->modify('last day of this month');

		// 今日以降の予定勤務時間を日付単位で取得する
		$sql = "";

		$sql .= " SELECT ";
		$sql .= "     BASE.staff_no, ";
		$sql .= "     BASE.shift_type_cd, ";
		$sql .= "     DATE_FORMAT(BASE.target_date, '%Y%m') AS target_ym, ";
		$sql .= "     BASE.target_date, ";
		$sql .= "     DATE_SUB( ";
		$sql .= "         BASE.target_date, ";
		$sql .= "         INTERVAL WEEKDAY(BASE.target_date) DAY ";
		$sql .= "     ) AS week_start_date, ";

		$sql .= "     DATE_ADD( ";
		$sql .= "         BASE.target_date, ";
		$sql .= "         INTERVAL (6 - WEEKDAY(BASE.target_date)) DAY ";
		$sql .= "     ) AS week_end_date, ";

		// 予定勤務時間は小数点以下を6進数に
		$sql .= "     ( ";
		$sql .= "         SUM( ";
		$sql .= "             FLOOR(COALESCE(BASE.planned_working_time, 0)) * 60 ";
		$sql .= "             + ";
		$sql .= "             ROUND( ";
		$sql .= "                 (COALESCE(BASE.planned_working_time, 0) ";
		$sql .= "                  - FLOOR(COALESCE(BASE.planned_working_time, 0))) * 100 ";
		$sql .= "             ) ";
		$sql .= "         ) DIV 60 ";
		$sql .= "         + ";
		$sql .= "         MOD( ";
		$sql .= "             SUM( ";
		$sql .= "                 FLOOR(COALESCE(BASE.planned_working_time, 0)) * 60 ";
		$sql .= "                 + ";
		$sql .= "                 ROUND( ";
		$sql .= "                     (COALESCE(BASE.planned_working_time, 0) ";
		$sql .= "                      - FLOOR(COALESCE(BASE.planned_working_time, 0))) * 100 ";
		$sql .= "                 ) ";
		$sql .= "             ), 60 ";
		$sql .= "         ) / 100 ";
		$sql .= "     ) AS planned_work_time ";

		$sql .= " FROM ( ";

		$sql .= " 	SELECT ";
		$sql .= " 		TSR.staff_no, ";
		$sql .= " 		TSR.shift_type_cd, ";
		$sql .= " 		TSR.ability_cd, ";
		$sql .= " 		TSR.shift_ym, ";
		$sql .= " 		TSR.target_date, ";
		$sql .= " 		COALESCE((CASE WHEN MSA.planned_working_time IS NULL THEN MST.planned_working_time ";
		$sql .= " 		ELSE MSA.planned_working_time ";
		$sql .= " 		END), 0) AS planned_working_time ";
		// $sql .= " 		COALESCE(WORKTIME.planned_working_time, 0) AS planned_working_time ";
		$sql .= " 	FROM ";
		$sql .= " 		( ";
		$sql .= " 			 ";

		// 下でシフトリソースを取得対象となるシフト鑑(t_shift)で絞る
		$sql .= " 			SELECT ";
		$sql .= " 				t_shift_resource.staff_no, ";
		$sql .= " 				t_shift_resource.shift_type_cd, ";
		$sql .= " 				t_shift_resource.ability_cd, ";
		$sql .= " 				t_shift_resource.shift_ym, ";
		$sql .= " 				t_shift_resource.target_date ";
		$sql .= " 			FROM ";
		$sql .= " 				t_shift_resource ";
		$sql .= " 				INNER JOIN ( ";

		// 他のシフトタイプで公開済みのシフトを取得(他シフト予定勤務時間)
		$sql .= " 					SELECT ";
		$sql .= " 						shift_ym, ";
		$sql .= " 						shift_type_cd, ";
		$sql .= " 						rev ";
		$sql .= " 					FROM ";
		$sql .= " 						t_shift ";
		$sql .= " 					WHERE ";
		$sql .= " 						open_flg = 1 ";
		$sql .= " 						AND shift_type_cd != " . $this->db->escape($this->header->shift_type_cd) . "";
		$sql .= " 						AND shift_ym = " . $this->db->escape($end_date->format('Ym')) . "";
		// $sql .= " 						AND shift_ym <= " . $this->db->escape($end_date->format('Ym')) . "";

		$sql .= "					UNION ";

		// 選択中のシフトタイプのシフトデータを取得(予定勤務時間)
		$sql .= "					SELECT ";
		$sql .= "						shift_ym, ";
		$sql .= "						shift_type_cd, ";
		$sql .= "						rev  ";
		$sql .= "					FROM  ";
		$sql .= "						t_shift ";
		$sql .= "					WHERE  ";
		$sql .= " 						 shift_type_cd = " . $this->db->escape($this->header->shift_type_cd) . "";
		$sql .= " 						AND shift_ym = " . $this->db->escape($end_date->format('Ym')) . "";
		// $sql .= " 						AND shift_ym <= " . $this->db->escape($end_date->format('Ym')) . "";
		$sql .= " 						AND rev = " . $this->db->escape($this->header->rev) . "";

		$sql .= " 				) AS TS ON TS.shift_ym = t_shift_resource.shift_ym ";
		$sql .= " 				AND TS.shift_type_cd = t_shift_resource.shift_type_cd ";
		$sql .= " 				AND TS.rev = t_shift_resource.rev ";

		// 対象日を現在以降のデータに、スタッフは現在対象としているシフトに必要なスタッフに絞る
		// スタッフは無効FLGで絞らず、表示されているシフト履歴を正としつつ予定勤務時間を算定
		$sql .= " 			WHERE ";
		$sql .= " 				target_date >= CURRENT_DATE ";
		// $sql .= " 				AND staff_no IN ( ";
		// $sql .= " 					SELECT ";
		// $sql .= " 						DISTINCT MSA.staff_no	 ";
		// $sql .= " 					FROM ";
		// $sql .= " 						m_staff_ability AS MSA ";
		// $sql .= " 						INNER JOIN( ";
		// $sql .= " 							SELECT ";
		// $sql .= " 								staff_no ";
		// $sql .= " 							FROM ";
		// $sql .= " 								m_staff ";
		// // $sql .= " 							WHERE ";
		// // $sql .= " 								disabled_flg = 0 ";
		// $sql .= " 						) AS MS ON MS.staff_no = MSA.staff_no ";
		// $sql .= " 					WHERE ";
		// $sql .= " 						MSA.shift_type_cd = " . $this->db->escape($this->header->shift_type_cd) . "";
		// $sql .= " 				) ";

		$sql .= " 			GROUP BY ";
		$sql .= " 				t_shift_resource.staff_no, ";
		$sql .= " 				t_shift_resource.shift_type_cd, ";
		$sql .= " 				t_shift_resource.ability_cd, ";
		$sql .= " 				t_shift_resource.shift_ym, ";
		$sql .= " 				t_shift_resource.target_date ";

		$sql .= " 		) AS TSR ";

		// 予定勤務時間をマスタから取得して結合する
		$sql .= " 		LEFT JOIN m_shift_type AS MST ON MST.shift_type_cd = TSR.shift_type_cd ";
		$sql .= " 		LEFT JOIN m_shift_ability AS MSA ON MSA.shift_type_cd = TSR.shift_type_cd AND MSA.ability_cd = TSR.ability_cd ";
		// $sql .= " 			SELECT ";
		// $sql .= " 				ABILITIES.shift_type_cd, ";
		// $sql .= " 				ABILITIES.ability_cd, ";
		// $sql .= " 				ABILITIES.planned_working_time ";
		// $sql .= " 			FROM ";
		// $sql .= " 				( ";
		// $sql .= " 					SELECT ";
		// $sql .= " 						MSA.shift_type_cd, ";
		// $sql .= " 						MSA.ability_cd, ";
		// $sql .= " 						COALESCE( ";
		// $sql .= " 							( ";
		// $sql .= " 								CASE ";
		// $sql .= " 									 ";
		// $sql .= " 									WHEN MSA.planned_working_time IS NULL THEN MST.planned_working_time ";
		// $sql .= " 									ELSE MSA.planned_working_time ";
		// $sql .= " 								END ";
		// $sql .= " 							), ";
		// $sql .= " 							0 ";
		// $sql .= " 						) AS planned_working_time ";
		// $sql .= " 					FROM ";
		// $sql .= " 						m_shift_ability AS MSA ";
		// $sql .= " 						LEFT JOIN m_shift_type AS MST ON MST.shift_type_cd = MSA.shift_type_cd ";
		// $sql .= " 				) AS ABILITIES ";
		// $sql .= " 		) AS WORKTIME ON WORKTIME.shift_type_cd = TSR.shift_type_cd ";
		// $sql .= " 			AND WORKTIME.ability_cd = TSR.ability_cd ";

		$sql .= " ) AS BASE ";

		$sql .= " GROUP BY ";
		$sql .= "     BASE.staff_no, ";
		$sql .= "     BASE.shift_type_cd, ";
		$sql .= "     BASE.target_date ";

		$sql .= " ORDER BY ";
		$sql .= "     BASE.staff_no, ";
		$sql .= "     BASE.shift_type_cd, ";
		$sql .= "     BASE.target_date ";

		$query = $this->db->query($sql);
		$result = $query->getResult();

		return $result;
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
		$sql .= " 	SH.open_flg, ";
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
		$sql .= " 			AND disabled_flg = 0 ";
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

	/**
	 * シフトを論理削除する
	 *
	 * @param $loginStaff ログイン者
	 * @return bool
	 */
	public function remove($loginStaff): bool
	{

		$now = new DateTime();
		$ymd = $now->format('Y-m-d H:i:s');


		//トランザクション開始
		$this->db->transStart();

		$tShiftModel = new TShiftModel();

		//次に現在の年月、シフトタイプ、リビジョンを持っているシフトのopenFlgを1に変更
		$tShift = new TShift();
		$tShift->fill($this->header);

		$tShift->disabled_flg = 1;
		$tShift->last_modify = $ymd;
		$tShift->last_modify_user = $loginStaff->staff_name;

		$tShiftModel->edit($tShift);

		//トランザクション終了
		$this->db->transComplete();

		$result = $this->db->transStatus();

		//メッセージのために6桁の数値shift_ymをdatetime型にしておく。
		$dt = uGetDateForYmString($this->header->__get('shift_ym'));

		//成否
		if ($result) {
			//成功
			$message	= "シフトタイプ「";
			$message	.= $this->header->__get('shift_type_name');
			$message	.= "」のシフト「";
			$message .= $dt->format('Y') . "年" . $dt->format('n') . "月分 リビジョン";
			$message	.= $this->header->__get('rev');
			$message	.= "」を削除しました。";
		} else {
			//失敗時			
			$message	= "シフトタイプ「";
			$message	.= $this->header->__get('shift_type_name');
			$message	.= "」のシフト「";
			$message .= $dt->format('Y') . "年" . $dt->format('n') . "月分 リビジョン";
			$message	.= $this->header->__get('rev');
			$message	.= "」の削除に失敗しました。";
		}


		//履歴用モデル
		$historyModel = new HistoryModel($loginStaff);

		//履歴とメッセージをセット
		$historyModel->add($message, $result);
		$this->message = $message;

		return $result;
	}


	/**
	 * シフト公開ボタンを押した際に、シフト公開フラグをオンにする
	 *
	 * @param $loginStaff ログイン者
	 * @return bool
	 */
	public function openShift($loginStaff): bool
	{

		$now = new DateTime();
		$ymd = $now->format('Y-m-d H:i:s');


		//トランザクション開始
		$this->db->transStart();

		$tShiftModel = new TShiftModel();

		$where = [
			'shift_ym' => $this->header->shift_ym,
			'shift_type_cd' => $this->header->shift_type_cd,
		];

		$shiftList = $tShiftModel->list($where);

		foreach ($shiftList as $v) {
			// 公開FLGをONにしたデータのみ更新日時を書き換えたいので、ここでは更新日時を書き換えない
			$v->open_flg = 0;
			$tShiftModel->edit($v);
		}


		//次に現在の年月、シフトタイプ、リビジョンを持っているシフトのopenFlgを1に変更
		$tShift = new TShift();
		$tShift->fill($this->header);

		$tShift->open_flg = 1;
		$tShift->last_modify = $ymd;
		$tShift->last_modify_user = $loginStaff->staff_name;

		$tShiftModel->edit($tShift);


		//トランザクション終了
		$this->db->transComplete();

		$result = $this->db->transStatus();

		//メッセージのために6桁の数値shift_ymをdatetime型にしておく。
		$dt = uGetDateForYmString($this->header->__get('shift_ym'));

		//成否
		if ($result) {
			//成功
			$message	= "シフトタイプ「";
			$message	.= $this->header->__get('shift_type_name');
			$message	.= "」のシフト「";
			$message .= $dt->format('Y') . "年" . $dt->format('n') . "月分 リビジョン";
			$message	.= $this->header->__get('rev');
			$message	.= "」を公開しました。";
		} else {
			//失敗時			
			$message	= "シフトタイプ「";
			$message	.= $this->header->__get('shift_type_name');
			$message	.= "」のシフト「";
			$message .= $dt->format('Y') . "年" . $dt->format('n') . "月分 リビジョン";
			$message	.= $this->header->__get('rev');
			$message	.= "」の公開に失敗しました。";
		}


		//履歴用モデル
		$historyModel = new HistoryModel($loginStaff);

		//履歴とメッセージをセット
		$historyModel->add($message, $result);
		$this->message = $message;

		return $result;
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
