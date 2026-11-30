<?php

namespace App\Models;

use App\Entities\Data\MStaff;
use CodeIgniter\Database\BaseBuilder;
use App\Models\Data\MShiftAbilityModel;
use App\Models\Data\MStaffAbilityModel;
use App\Models\Data\MShiftTypeModel;
use App\Entities\Data\MStaffAbility;
use DateTime;

class ApiStaffModel extends BaseModel
{
	/**
	 * ログインユーザー
	 *
	 * @var MStaff
	 */
	private MStaff $loginStaff;


	public function __construct(MStaff $loginStaff)
	{
		parent::__construct();

		//初期化

		//ログインユーザー情報を受取
		$this->loginStaff = $loginStaff;

		//履歴用モデル
		$this->historyModel = new HistoryModel($loginStaff);
	}

	/**
	 * 登録されているシフトタイプと能力をすべて取得する
	 *
	 * @return array
	 */
	public function getStaffListAttendedInAbility($shiftTypeCD, $abilityCD): array
	{

		if (!$this->loginStaff) {
			return [];
		}

		$sql = "";

		$sql .= " SELECT ";
		$sql .= " 	MStA.shift_type_cd, ";
		$sql .= " 	MST.shift_type_name, ";
		$sql .= " 	MStA.ability_cd, ";
		$sql .= " 	MShA.ability_name, ";
		$sql .= " 	MStA.staff_no, ";
		$sql .= " 	MS.staff_name, ";
		$sql .= " 	MStA.ability_pt, ";
		$sql .= " 	MStA.priority, ";
		$sql .= " 	MStA.assign_rate, ";
		$sql .= " 	MStA.min_assign_count ";
		$sql .= " FROM ";
		$sql .= " 	m_staff_ability AS MStA ";

		//スタッフ名
		$sql .= " 	LEFT JOIN m_staff AS MS ON MStA.staff_no = MS.staff_no ";

		//シフトタイプ名
		$sql .= " 	LEFT JOIN m_shift_type AS MST ON MStA.shift_type_cd = MST.shift_type_cd ";

		//能力名
		$sql .= " 	LEFT JOIN m_shift_ability AS MShA ON MStA.ability_cd = MShA.ability_cd AND MStA.shift_type_cd = MShA.shift_type_cd ";

		$sql .= " WHERE ";
		$sql .= " 	MStA.shift_type_cd =  " . $this->db->escape($shiftTypeCD) . " ";
		$sql .= " 	AND MStA.ability_cd =  " . $this->db->escape($abilityCD) . " ";
		$sql .= " 	AND disabled_flg = 0 ";

		$sql .= " ORDER BY ";
		$sql .= " 	MStA.staff_no ASC";

		$query = $this->db->query($sql);

		//2次元配列へ
		$result = [];

		foreach ($query->getResult() as $v) {
			$result[] = $v;
		}

		return $result;
	}
}
