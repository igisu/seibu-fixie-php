<?php

namespace App\Models;

use App\Entities\Data\MStaff;
use App\Entities\Screen\Home\AbilitySummary;
use App\Entities\Screen\Home\ShiftSettingsSummary;
use App\Entities\Screen\Home\StaffAbilitySummary;
use App\Entities\Screen\Home\ShiftLatestSummary;
use App\Models\Data\MShiftAbilityModel;
use App\Models\Data\MShiftResourceModel;
use App\Models\Data\MShiftTypeModel;
use App\Models\Data\MStaffAbilityModel;

class HomeModel extends BaseModel
{

	/**
	 * ログインユーザー
	 *
	 * @var MStaff
	 */
	private MStaff $loginStaff;

	private int $countShift = 0;
	private int $countShiftAbility = 0;
	private int $countShiftResource = 0;
	private int $countStaffAbility = 0;
	private int $countHoliday = 0;

	private array $shiftSettingsSummaryList;

	public function __construct(MStaff $loginStaff)
	{
		parent::__construct();

		//ログインユーザー情報を受取
		$this->loginStaff = $loginStaff;

		//シフトが登録されているか
		$this->countShift = $this->selectCountShift();

		//シフトに能力が設定されているか
		$this->countShiftAbility = $this->selectCountShiftAbility();

		//シフト能力にリソースが設定されているか
		$this->countShiftResource = $this->selectCountShiftResource();

		//スタッフに能力が登録されているか
		$this->countStaffAbility = $this->selectCountStaffAbility();

		if ($this->isAllReady()) {

			//シフト設定サマリーを取得
			$this->selectShiftSettingsSummary();
		}
	}

	/**
	 * 必須マスタの設定を全て満たしているか
	 *
	 * @return boolean
	 */
	public function isAllReady(): bool
	{
		return (
			$this->countShift > 0
			&& $this->countShiftAbility > 0
			&& $this->countShiftResource > 0
			&& $this->countStaffAbility > 0
		);
	}

	/**
	 * シフトデータが1件でも存在するか
	 *
	 * @return boolean
	 */
	public function isShift(): bool
	{
		return ($this->countShift > 0);
	}

	/**
	 * シフト能力データが1件でも存在するか
	 *
	 * @return boolean
	 */
	public function isShiftAbility(): bool
	{
		return ($this->countShiftAbility > 0);
	}

	/**
	 * シフト能力のリソースデータが1件でも存在するか
	 *
	 * @return boolean
	 */
	public function isShiftResource(): bool
	{
		return ($this->countShiftResource > 0);
	}

	/**
	 * スタッフ能力が1件でも設定されているか
	 *
	 * @return boolean
	 */
	public function isStaffAbility(): bool
	{
		return ($this->countStaffAbility > 0);
	}

	/**
	 * シフト設定サマリーを返却する
	 *
	 * @return array
	 */
	public function getShiftSettingsSummaryList(): array
	{
		return $this->shiftSettingsSummaryList;
	}



	private function selectCountShift(): int
	{
		$model = new MShiftTypeModel();
		return $model->count();
	}

	private function selectCountShiftAbility(): int
	{
		$model = new MShiftAbilityModel();
		return $model->count();
	}

	private function selectCountShiftResource(): int
	{
		$model = new MShiftResourceModel();
		return $model->count();
	}



	private function selectCountStaffAbility(): int
	{
		$model = new MStaffAbilityModel();
		return $model->count();
	}

	private function selectShiftSettingsSummary()
	{

		//ログイン者が表示すべきシフトタイプを取得
		$shiftTypeCd = [];
		$query = $this->db->table('m_staff_shift')->select('shift_type_cd')->where('staff_no', $this->loginStaff->staff_no)->get();
		foreach ($query->getResult() as $v) {
			$shiftTypeCd[] = $v->shift_type_cd;
		}

		//能力リソース
		$sql = "";

		$sql .= " SELECT ";
		$sql .= "   MSA.shift_type_cd, ";
		$sql .= "   MSA.ability_cd, ";
		$sql .= "   MSA.ability_name, ";
		$sql .= "   IFNULL(MSR.he_count, 0) AS he_count, ";
		$sql .= "   IFNULL(MSR.do_count, 0) AS do_count, ";
		$sql .= "   IFNULL(MSR.ni_count, 0) AS ni_count, ";
		$sql .= "   IFNULL(MSR.to_count, 0) AS to_count ";
		$sql .= " FROM ";

		$sql .= "   ( ";
		$sql .= "   	SELECT ";
		$sql .= "   		* ";
		$sql .= "   	FROM ";
		$sql .= "   		m_shift_ability ";

		if ($shiftTypeCd) {
			$sql .= "   	WHERE ";
			$sql .= "   		shift_type_cd IN (" . implode(",", $shiftTypeCd) . ") ";
		}

		$sql .= "   ) AS MSA ";

		$sql .= "   LEFT JOIN ( ";
		$sql .= "     SELECT ";
		$sql .= "       shift_type_cd, ";
		$sql .= "       ability_cd, ";
		$sql .= "       SUM(CASE WHEN week_type_cd = 1 THEN require_resource ELSE NULL END) AS he_count, ";
		$sql .= "       SUM(CASE WHEN week_type_cd = 2 THEN require_resource ELSE NULL END) AS do_count, ";
		$sql .= "       SUM(CASE WHEN week_type_cd = 3 THEN require_resource ELSE NULL END) AS ni_count, ";
		$sql .= "       SUM(CASE WHEN week_type_cd = 9 THEN require_resource ELSE NULL END) AS to_count ";
		$sql .= "     FROM ";
		$sql .= "       m_shift_resource ";
		$sql .= "     GROUP BY ";
		$sql .= "       shift_type_cd, ";
		$sql .= "       ability_cd ";
		$sql .= "   ) AS MSR ON MSR.shift_type_cd = MSA.shift_type_cd AND MSR.ability_cd = MSA.ability_cd ";
		$sql .= " ORDER BY ";
		$sql .= "   MSA.shift_type_cd ASC, ";
		$sql .= "   MSA.sort ASC, ";
		$sql .= "   MSA.ability_cd ASC ";

		$query = $this->db->query($sql);

		$ability = [];
		foreach ($query->getResult() as $v) {
			$abilitySummary = new AbilitySummary();
			$abilitySummary->fill($v);
			$ability[$v->shift_type_cd][] = $abilitySummary;
		}

		//スタッフ能力
		$sql = "";

		$sql .= " SELECT ";
		$sql .= " 	STA.shift_type_cd, ";
		$sql .= " 	STA.ability_cd, ";
		$sql .= " 	SFA.ability_name, ";
		$sql .= " 	STA.staff_no, ";
		$sql .= " 	MS.staff_name, ";
		$sql .= "   MS.week_workday, ";
		$sql .= "   MS.week_holiday, ";
		$sql .= "   MS.avoid_stepstone_flg, ";
		$sql .= "   MS.twice_work_flg ";
		$sql .= " FROM ";

		$sql .= "   ( ";
		$sql .= "   	SELECT ";
		$sql .= "   		* ";
		$sql .= "   	FROM ";
		$sql .= "   		m_staff_ability ";

		if ($shiftTypeCd) {
			$sql .= "   	WHERE ";
			$sql .= "   		shift_type_cd IN (" . implode(",", $shiftTypeCd) . ") ";
		}

		$sql .= "   ) AS STA ";

		$sql .= " 	LEFT JOIN m_shift_ability AS SFA ON SFA.shift_type_cd = STA.shift_type_cd AND SFA.ability_cd = STA.ability_cd ";
		$sql .= " 	INNER JOIN m_staff AS MS ON MS.staff_no = STA.staff_no AND MS.disabled_flg = 0 ";
		$sql .= " ORDER BY ";
		$sql .= " 	STA.shift_type_cd ASC, ";
		$sql .= " 	SFA.sort ASC, ";
		$sql .= " 	STA.ability_cd ASC, ";
		$sql .= " 	MS.sort ASC,  ";
		$sql .= " 	MS.staff_no ASC ";

		$query = $this->db->query($sql);

		$staff = [];
		foreach ($query->getResult() as $v) {
			$staffSummary = new StaffAbilitySummary();
			$staffSummary->fill($v);
			$staffSummary->setWorkOrHoliday();

			$staff[$v->shift_type_cd][] = $staffSummary;
		}

		// 各シフトタイプの最新リビジョンデータ
		// ただし、最新シフトの中で、公開されているものがあれば、リビジョンを無視して公開されたものを取得
		$latestShift = [];
		$sql = "";

		$sql .= " SELECT ";
		$sql .= " 	MAXOPEN.shift_ym, ";
		$sql .= " 	MAXOPEN.shift_type_cd, ";
		$sql .= " 	MAX(MAXOPEN.rev) AS rev ";
		$sql .= " FROM ";
		$sql .= " 	( ";
		$sql .= " 		SELECT ";
		$sql .= " 			TS.shift_ym, ";
		$sql .= " 			TS.shift_type_cd, ";
		$sql .= " 			TS.rev, ";
		$sql .= " 			open_flg ";
		$sql .= " 		FROM ( ";
		$sql .= " 			SELECT ";
		$sql .= " 				* ";
		$sql .= " 			FROM t_shift ";
		$sql .= " 			WHERE ";
		$sql .= " 				disabled_flg = 0 ";
		$sql .= " 	) AS TS ";
		$sql .= " 			INNER JOIN ( ";
		$sql .= " 				SELECT ";
		$sql .= " 					shift_type_cd, ";
		$sql .= " 					MAX(shift_ym) AS m_ym ";
		$sql .= " 				FROM ";
		$sql .= " 					t_shift ";
		$sql .= " 				WHERE ";
		$sql .= " 					disabled_flg = 0 ";
		$sql .= " 				GROUP BY ";
		$sql .= " 					shift_type_cd ";
		$sql .= " 			) AS MAXYM ON MAXYM.shift_type_cd = TS.shift_type_cd ";
		$sql .= " 			AND MAXYM.m_ym = TS.shift_ym ";
		$sql .= " 			INNER JOIN ( ";
		$sql .= " 				SELECT ";
		$sql .= " 					shift_type_cd, ";
		$sql .= " 					shift_ym, ";
		$sql .= " 					MAX(open_flg) AS m_open_flg ";
		$sql .= " 				FROM ";
		$sql .= " 					t_shift ";
		$sql .= " 				WHERE ";
		$sql .= " 					disabled_flg = 0 ";
		$sql .= " 				GROUP BY ";
		$sql .= " 					shift_type_cd, ";
		$sql .= " 					shift_ym ";
		$sql .= " 			) AS MAXOP ON MAXOP.shift_type_cd = TS.shift_type_cd ";
		$sql .= " 			AND MAXOP.shift_ym = TS.shift_ym ";
		$sql .= " 			AND MAXOP.m_open_flg = TS.open_flg ";
		$sql .= " 	) AS MAXOPEN ";

		if ($shiftTypeCd) {
			$sql .= "   	WHERE ";
			$sql .= "   		MAXOPEN.shift_type_cd IN (" . implode(",", $shiftTypeCd) . ") ";
		}

		$sql .= " GROUP BY ";
		$sql .= " 	MAXOPEN.shift_ym, ";
		$sql .= " 	MAXOPEN.shift_type_cd ";
		$sql .= " ORDER BY ";
		$sql .= " 	MAXOPEN.shift_type_cd, ";
		$sql .= " 	MAXOPEN.shift_ym ";

		$query = $this->db->query($sql);

		foreach ($query->getResult() as $v) {
			$shiftSummary = new ShiftLatestSummary();
			$shiftSummary->fill($v);

			$latestShift[$v->shift_type_cd] = $shiftSummary;
		}

		//シフトタイプ（鑑）
		$mShiftBuilder = $this->db->table('m_shift_type');

		//表示シフトの設定があれば、条件を付与する
		if ($shiftTypeCd) {
			$mShiftBuilder->whereIn('shift_type_cd', $shiftTypeCd);
		}

		$mShiftQuery = $mShiftBuilder->get();

		$result = [];
		foreach ($mShiftQuery->getResult() as $v) {
			$settingsSummary = new ShiftSettingsSummary();
			$settingsSummary->fill($v);
			$result[$v->shift_type_cd] = $settingsSummary;

			//リソースとスタッフをシフトタイプごとにセットする
			$result[$v->shift_type_cd]->ability_list = array_key_exists($v->shift_type_cd, $ability) ? $ability[$v->shift_type_cd] : [];
			$result[$v->shift_type_cd]->staff_list = array_key_exists($v->shift_type_cd, $staff) ? $staff[$v->shift_type_cd] : [];

			// 最新のshift_ymとrevを取得
			$result[$v->shift_type_cd]->latest_shift = array_key_exists($v->shift_type_cd, $latestShift) ? $latestShift[$v->shift_type_cd] : null;
		}

		$this->shiftSettingsSummaryList = $result;
	}
}
