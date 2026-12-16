<?php

namespace App\Models;

use App\Entities\Data\MStaff;
use App\Entities\Screen\ShiftList;
use App\Entities\Screen\ShiftListMonthly;
use DateTime;

class ShiftListModel extends BaseModel
{
	/**
	 * ログインユーザー
	 *
	 * @var MStaff
	 */
	private MStaff $loginStaff;

	private int $year;

	public function __construct(MStaff $loginStaff)
	{
		parent::__construct();

		$now = new DateTime();

		//翌月
		$now->modify('+ 1 month');
		$this->year = $now->format('Y');

		$this->loginStaff = $loginStaff;
	}

	public function getYear()
	{
		return $this->year;
	}

	public function setYear(?int $year): void
	{
		//年指定があれば
		if (is_numeric($year) && $year >= 2000) {
			$this->year = $year;
		}
	}

	public function getYearLink(): array
	{
		return [
			'prev' => [
				'link' => $this->year - 1,
				'name' => ($this->year - 1) . '年'
			],
			'this' => [
				'link' => $this->year,
				'name' => $this->year . '年'
			],
			'next' => [
				'link' => $this->year + 1,
				'name' => ($this->year + 1) . '年'
			]
		];
	}

	public function getShiftList(): array
	{

		//ログイン者が表示すべき業務グループを取得
		$shiftTypeCd = [];
		$query = $this->db->table('m_staff_shift')->select('shift_type_cd')->where('staff_no', $this->loginStaff->staff_no)->get();
		foreach ($query->getResult() as $v) {
			$shiftTypeCd[] = $v->shift_type_cd;
		}

		$sql = "";

		$sql .= " SELECT ";
		$sql .= " 	MX.shift_ym, ";
		$sql .= " 	MX.shift_type_cd, ";
		$sql .= " 	MST.shift_type_name, ";
		$sql .= " 	MST.sort, ";
		$sql .= " 	MX.shift_name, ";
		$sql .= " 	MX.open_flg, ";
		$sql .= " 	MX.rev, ";
		$sql .= " 	MX.last_modify, ";
		$sql .= " 	MX.last_modify_user, ";
		$sql .= " 	IFNULL(TSS.sum_require_pt,0) AS require_pt, ";
		$sql .= " 	IFNULL(TSR.sum_result_pt,0) AS result_pt ";
		$sql .= " FROM ";

		//業務グループごとの最大リビジョンを取得
		$sql .= " 	( ";
		$sql .= " 		SELECT ";
		$sql .= " 			* ";
		$sql .= " 		FROM ";
		$sql .= " 			t_shift ";
		$sql .= " 		WHERE ";
		$sql .= " 			shift_ym LIKE '" . $this->year . "%' ";
		$sql .= " 			AND disabled_flg = 0 ";

		if ($shiftTypeCd) {
			$sql .= " 			AND shift_type_cd IN (" . implode(",", $shiftTypeCd) . ") ";
		}

		$sql .= " 	) AS MX ";
		$sql .= " 	 ";

		//必要ワークパワーの合算
		$sql .= " 	LEFT JOIN ( ";
		$sql .= " 		SELECT ";
		$sql .= " 			shift_ym, ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			rev, ";
		$sql .= " 			SUM(require_ability_pt) AS sum_require_pt ";
		$sql .= " 		FROM ";
		$sql .= " 			t_shift_settings ";
		$sql .= " 		WHERE ";
		$sql .= " 			shift_ym LIKE '" . $this->year . "%' ";
		$sql .= " 		GROUP BY ";
		$sql .= " 			shift_ym, ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			rev ";
		$sql .= " 	) AS TSS ";
		$sql .= " 	ON ";
		$sql .= " 		TSS.shift_ym = MX.shift_ym ";
		$sql .= " 		AND TSS.shift_type_cd = MX.shift_type_cd ";
		$sql .= " 		AND TSS.rev = MX.rev ";

		//実績ワークパワーの合算
		$sql .= " 	LEFT JOIN ( ";
		$sql .= " 		SELECT ";
		$sql .= " 			shift_ym, ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			rev, ";
		$sql .= " 			SUM(ability_pt) AS sum_result_pt ";
		$sql .= " 		FROM ";
		$sql .= " 			t_shift_resource ";
		$sql .= " 		WHERE ";
		$sql .= " 			shift_ym LIKE '" . $this->year . "%' ";
		$sql .= " 		GROUP BY ";
		$sql .= " 			shift_ym, ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			rev ";
		$sql .= " 	) AS TSR ";
		$sql .= " 	ON ";
		$sql .= " 		TSR.shift_ym = MX.shift_ym ";
		$sql .= " 		AND TSR.shift_type_cd = MX.shift_type_cd ";
		$sql .= " 		AND TSR.rev = MX.rev ";

		//業務グループマスタ
		$sql .= " 	LEFT JOIN m_shift_type AS MST ON MST.shift_type_cd = MX.shift_type_cd ";

		//ソート
		$sql .= " ORDER BY ";
		$sql .= " 	MX.shift_ym DESC, MST.sort ASC, MX.rev ASC, MX.shift_type_cd ASC  ";

		$query = $this->db->query($sql);

		$result = [];
		foreach ($query->getResult() as $v) {
			$ym = $v->shift_ym;

			if (!array_key_exists($ym, $result)) {
				$result[$ym] = new ShiftListMonthly();
				$result[$ym]->shift_ym = $ym;
			}

			//1データ
			$shiftList = new ShiftList();
			$shiftList->fill($v);

			//詰める
			$result[$ym]->setShiftList($shiftList);
		}


		return $result;
	}

	public function getShiftListForDashboard(): array
	{

		//ログイン者が表示すべき業務グループを取得
		$shiftTypeCd = [];
		$query = $this->db->table('m_staff_shift')->select('shift_type_cd')->where('staff_no', $this->loginStaff->staff_no)->get();
		foreach ($query->getResult() as $v) {
			$shiftTypeCd[] = $v->shift_type_cd;
		}

		$today = new DateTime();
		$todayYm = $today->format('Ym');

		$sql = "";

		$sql .= " SELECT ";
		$sql .= " 	MX.shift_ym, ";
		$sql .= " 	MX.shift_type_cd, ";
		$sql .= " 	MST.shift_type_name, ";
		$sql .= " 	MST.sort, ";
		$sql .= " 	MX.open_flg, ";
		$sql .= " 	MX.rev, ";
		$sql .= " 	MX.last_modify, ";
		$sql .= " 	MX.last_modify_user, ";
		$sql .= " 	IFNULL(TSS.sum_require_pt,0) AS require_pt, ";
		$sql .= " 	IFNULL(TSR.sum_result_pt,0) AS result_pt ";
		$sql .= " FROM ";

		//業務グループごとの最大リビジョンを取得
		$sql .= " 	( ";
		$sql .= " 		SELECT ";
		$sql .= " 			* ";
		$sql .= " 		FROM ";
		$sql .= " 			t_shift ";
		$sql .= " 		WHERE ";
		$sql .= " 			shift_ym >= '" . $todayYm . "'";
		$sql .= " 			AND open_flg = 1 ";

		if ($shiftTypeCd) {
			$sql .= " 			AND shift_type_cd IN (" . implode(",", $shiftTypeCd) . ") ";
		}

		$sql .= " 	) AS MX ";
		$sql .= " 	 ";

		//必要ワークパワーの合算
		$sql .= " 	LEFT JOIN ( ";
		$sql .= " 		SELECT ";
		$sql .= " 			shift_ym, ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			rev, ";
		$sql .= " 			SUM(require_ability_pt) AS sum_require_pt ";
		$sql .= " 		FROM ";
		$sql .= " 			t_shift_settings ";
		$sql .= " 		WHERE ";
		$sql .= " 			shift_ym >= '" . $todayYm . "'";
		$sql .= " 		GROUP BY ";
		$sql .= " 			shift_ym, ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			rev ";
		$sql .= " 	) AS TSS ";
		$sql .= " 	ON ";
		$sql .= " 		TSS.shift_ym = MX.shift_ym ";
		$sql .= " 		AND TSS.shift_type_cd = MX.shift_type_cd ";
		$sql .= " 		AND TSS.rev = MX.rev ";

		//実績ワークパワーの合算
		$sql .= " 	LEFT JOIN ( ";
		$sql .= " 		SELECT ";
		$sql .= " 			shift_ym, ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			rev, ";
		$sql .= " 			SUM(ability_pt) AS sum_result_pt ";
		$sql .= " 		FROM ";
		$sql .= " 			t_shift_resource ";
		$sql .= " 		WHERE ";
		$sql .= " 			shift_ym >= '" . $todayYm . "'";
		$sql .= " 		GROUP BY ";
		$sql .= " 			shift_ym, ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			rev ";
		$sql .= " 	) AS TSR ";
		$sql .= " 	ON ";
		$sql .= " 		TSR.shift_ym = MX.shift_ym ";
		$sql .= " 		AND TSR.shift_type_cd = MX.shift_type_cd ";
		$sql .= " 		AND TSR.rev = MX.rev ";

		//業務グループマスタ
		$sql .= " 	LEFT JOIN m_shift_type AS MST ON MST.shift_type_cd = MX.shift_type_cd ";

		//ソート
		$sql .= " ORDER BY ";
		$sql .= " 	MX.shift_ym ASC, MST.sort ASC, MX.rev ASC, MX.shift_type_cd ASC  ";

		$query = $this->db->query($sql);

		$result = [];
		foreach ($query->getResult() as $v) {
			$ym = $v->shift_ym;

			if (!array_key_exists($ym, $result)) {
				$result[$ym] = new ShiftListMonthly();
				$result[$ym]->shift_ym = $ym;
			}

			//1データ
			$shiftList = new ShiftList();
			$shiftList->fill($v);

			//詰める
			$result[$ym]->setShiftList($shiftList);
		}


		return $result;
	}
}
