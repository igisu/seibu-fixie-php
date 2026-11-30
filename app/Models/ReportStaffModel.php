<?php

namespace App\Models;

use App\Entities\Data\MStaff;
use App\Entities\Screen\ReportStaff\ReportNeedShiftType;
use App\Entities\Screen\ReportStaff\ReportNeedStaff;
use App\Entities\Screen\ReportStaff\ReportStaffResult;
use DateTime;

class ReportStaffModel extends BaseModel
{
	/**
	 * 対象年月
	 *
	 * @var integer
	 */
	private int $ym;

	/**
	 * サマリー対象シフトタイプ一覧
	 *
	 * @var array<ReportNeedShiftType>
	 */
	private array $needShiftTypeList = [];

	/**
	 * サマリー対象スタッフ実績一覧
	 *
	 * @var array<ReportNeedStaff>
	 */
	private array $needStaffList = [];

	/**
	 * ログインユーザー
	 *
	 * @var MStaff
	 */
	private MStaff $loginStaff;

	/**
	 * シフトタイプ絞り込み
	 *
	 * @var array<int>
	 */
	private array $filterShiftType = [];

	public function __construct(DateTime $target, MStaff $loginStaff)
	{
		parent::__construct();

		//ログインユーザー情報を受取
		$this->loginStaff = $loginStaff;

		//対象年月を設定
		$this->ym = $target->format('Ym');

		//担当シフトを取得
		$this->_selectFilterShiftType();

		//シフトタイプを取得
		$this->_selectNeedShiftTypeList();

		//スタッフを取得
		$this->_selectNeedStaffList();
	}

	/**
	 * シフトタイプ一覧を取得する
	 *
	 * @return array<ReportNeedShiftType>
	 */
	public function getNeedShiftTypeList(): array
	{
		return $this->needShiftTypeList;
	}

	/**
	 * スタッフ実績一覧を取得する
	 *
	 * @return array<ReportNeedStaff>
	 */
	public function getNeedStaffList(): array
	{
		return $this->needStaffList;
	}



	/**
	 * 担当シフトを取得
	 *
	 * @return void
	 */
	private function _selectFilterShiftType()
	{
		//ログイン者が表示すべきシフトタイプを取得
		$shiftTypeCd = [];
		$query = $this->db->table('m_staff_shift')->select('shift_type_cd')->where('staff_no', $this->loginStaff->staff_no)->get();
		foreach ($query->getResult() as $v) {
			$shiftTypeCd[] = $v->shift_type_cd;
		}

		$this->filterShiftType = $shiftTypeCd;
	}

	/**
	 * シフトタイプ一覧を作成する
	 *
	 * @return void
	 */
	private function _selectNeedShiftTypeList(): void
	{

		//シフト公開されているシフトタイプのみを取得
		$sql = "";

		$sql .= " SELECT ";
		$sql .= " 	TS.shift_type_cd, ";
		$sql .= " 	MST.shift_type_name, ";
		$sql .= " 	TS.rev ";
		$sql .= " FROM ";
		$sql .= " 	 ";
		$sql .= " 	( ";
		$sql .= " 		SELECT ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			shift_ym, ";
		$sql .= " 			rev ";
		$sql .= " 		FROM ";
		$sql .= " 			t_shift ";
		$sql .= " 		WHERE ";
		$sql .= " 			shift_ym = " . $this->db->escape($this->ym) . " ";
		$sql .= " 			AND open_flg = 1 ";

		if ($this->filterShiftType) {
			$sql .= " 			AND shift_type_cd IN (" . implode(",", $this->filterShiftType) . ") ";
		}

		$sql .= " 		GROUP BY ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			shift_ym, ";
		$sql .= " 			rev ";
		$sql .= " 	) AS TS ";
		$sql .= " 	 ";
		$sql .= " 	INNER JOIN m_shift_type AS MST ON MST.shift_type_cd = TS.shift_type_cd ";
		$sql .= " ";
		// $sql .= " GROUP BY ";
		// $sql .= " 	TS.shift_type_cd ";
		$sql .= " ORDER BY ";
		$sql .= " 	MST.sort ASC ";



		// $sql .= " SELECT ";
		// $sql .= "   TS.shift_type_cd, ";
		// $sql .= "   MST.shift_type_name, ";
		// $sql .= "   MAX(TS.rev) AS maxrev ";
		// $sql .= " FROM ";
		// $sql .= "   t_shift AS TS ";
		// $sql .= "   INNER JOIN m_shift_type AS MST ON MST.shift_type_cd = TS.shift_type_cd ";
		// $sql .= " WHERE ";
		// $sql .= "   TS.shift_ym = " . $this->db->escape($this->ym) . " ";
		// $sql .= " GROUP BY ";
		// $sql .= "   TS.shift_type_cd ";
		// $sql .= " ORDER BY ";
		// $sql .= " 	MST.sort ASC ";

		$query = $this->db->query($sql);

		$result = [];

		foreach ($query->getResult() as $v) {
			$needShiftType = new ReportNeedShiftType();
			$needShiftType->fill($v);
			$result[] = $needShiftType;
		}

		$this->needShiftTypeList = $result;
	}

	/**
	 * スタッフ一覧を作成する
	 *
	 * @return void
	 */
	private function _selectNeedStaffList(): void
	{
		//対象シフトタイプがなければ何もしない
		if (!$this->needShiftTypeList) {
			return;
		}

		//対応スタッフを取得
		//スタッフはopen_flgが1になっているシフトに登録された人だけを抽出
		$sql = "";


		$sql .= " SELECT ";
		$sql .= " 	TS.staff_no, ";
		$sql .= " 	TS.staff_name, ";
		$sql .= " 	MS.disabled_flg, ";
		$sql .= " 	MS.sort ";
		$sql .= " FROM ";
		$sql .= " 	( ";
		$sql .= " ";
		$sql .= " 		SELECT ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			shift_ym, ";
		$sql .= " 			rev ";
		$sql .= " 		FROM ";
		$sql .= " 			t_shift ";
		$sql .= " 		WHERE ";
		$sql .= "       	shift_ym = " . $this->db->escape($this->ym) . " ";
		$sql .= " 			AND open_flg = 1 ";

		if ($this->filterShiftType) {
			$sql .= " 	AND shift_type_cd IN (" . implode(",", $this->filterShiftType) . ") ";
		}

		$sql .= " 		GROUP BY ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			shift_ym, ";
		$sql .= " 			rev ";
		$sql .= " 	) AS H ";
		$sql .= " 	INNER JOIN ( ";
		$sql .= " 		SELECT ";
		$sql .= " 			staff_no, ";
		$sql .= " 			staff_name, ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			shift_ym, ";
		$sql .= " 			rev ";
		$sql .= " 		FROM ";
		$sql .= " 			t_shift_staff ";
		$sql .= " 		GROUP BY ";
		$sql .= " 			staff_no, ";
		$sql .= " 			staff_name, ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			shift_ym, ";
		$sql .= " 			rev ";
		$sql .= " 	) AS TS ON H.shift_ym = TS.shift_ym ";
		$sql .= " 	AND H.shift_type_cd = TS.shift_type_cd ";
		$sql .= " 	AND H.rev = TS.rev ";
		$sql .= " 	LEFT JOIN m_staff AS MS ON MS.staff_no = TS.staff_no ";
		$sql .= " ORDER BY ";
		$sql .= " 	MS.sort ASC, ";
		$sql .= " 	TS.staff_no ASC ";


		// $sql .= " SELECT ";
		// $sql .= "   DISTINCT TSS.staff_no, ";
		// $sql .= "   MS.staff_name, ";
		// $sql .= "   MS.disabled_flg, ";
		// $sql .= "   MS.sort ";
		// $sql .= " FROM ";
		// $sql .= "   t_shift_staff AS TSS ";
		// $sql .= "   LEFT JOIN m_staff AS MS ON MS.staff_no = TSS.staff_no ";
		// $sql .= " WHERE ";
		// $sql .= "   TSS.shift_ym = " . $this->db->escape($this->ym) . " ";
		// $sql .= " ORDER BY ";
		// $sql .= "   MS.sort ASC, ";
		// $sql .= "   TSS.staff_no ASC ";

		$query = $this->db->query($sql);

		$result = [];

		//ベースを作成
		foreach ($query->getResult() as $v) {
			$needStaff = new ReportNeedStaff($this->needShiftTypeList);
			$needStaff->fill($v);
			$result[$v->staff_no] = $needStaff;
		}

		//スタッフ実績を取得
		$sql = "";

		$sql .= " SELECT ";
		$sql .= "   H.shift_type_cd, ";
		$sql .= "   R.staff_no, ";
		$sql .= "   R.workdays ";
		$sql .= " FROM ";

		//シフトタイプごとの最新リビジョン
		$sql .= "   ( ";
		$sql .= "     SELECT ";
		$sql .= "       shift_ym, ";
		$sql .= "       shift_type_cd, ";
		$sql .= "       rev ";
		$sql .= "     FROM ";
		$sql .= "       t_shift ";
		$sql .= "     WHERE ";
		$sql .= "       shift_ym = " . $this->db->escape($this->ym) . " ";
		$sql .= "       AND open_flg = 1 ";

		if ($this->filterShiftType) {
			$sql .= "       AND shift_type_cd IN (" . implode(",", $this->filterShiftType) . ") ";
		}

		$sql .= "     GROUP BY ";
		$sql .= "       shift_ym, ";
		$sql .= "       shift_type_cd, ";
		$sql .= "       rev ";
		$sql .= "   ) AS H ";

		//スタッフ実績（↑で取得したopan_flg = 1のものだけJOIN）
		$sql .= "   INNER JOIN ( ";
		$sql .= "     SELECT ";
		$sql .= "       staff_no, ";
		$sql .= "       shift_ym, ";
		$sql .= "       shift_type_cd, ";
		$sql .= "       rev, ";
		$sql .= "       COUNT(target_date) AS workdays ";
		$sql .= "     FROM ";
		$sql .= "       t_shift_resource ";
		$sql .= "     WHERE ";
		$sql .= "       shift_ym =  " . $this->db->escape($this->ym) . " ";

		$sql .= "     GROUP BY ";
		$sql .= "       staff_no, ";
		$sql .= "       shift_ym, ";
		$sql .= "       shift_type_cd, ";
		$sql .= "       rev ";
		$sql .= "   ) AS R ON R.shift_type_cd = H.shift_type_cd AND R.rev = H.rev ";

		$query = $this->db->query($sql);

		foreach ($query->getResult() as $v) {
			if (!array_key_exists($v->staff_no, $result)) {
				continue;
			}
			$staffResult = new ReportStaffResult();
			$staffResult->fill($v);
			//結果をセット
			$result[$v->staff_no]->setStaffResult($staffResult);
		}

		$this->needStaffList = $result;
	}
}
