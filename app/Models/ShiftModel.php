<?php

namespace App\Models;

use App\Entities\Data\MShiftType;
use App\Entities\Data\TShift;
use App\Models\Data\MShiftTypeModel;
use App\Models\Data\TShiftModel;
use CodeIgniter\Database\BaseBuilder;

class ShiftModel extends BaseModel
{
	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * 対象シフトを取得する
	 *
	 * @param integer $shiftYm シフト年月
	 * @param integer $shiftTypeCD シフトタイプCD
	 * @param integer $rev リビジョン
	 * @return TShift|null
	 */
	public function getShift(int $shiftYm, int $shiftTypeCD, int $rev): ?TShift
	{
		$where = [
			'shift_ym' => $shiftYm,
			'shift_type_cd' => $shiftTypeCD,
			'rev' => $rev
		];

		$tShiftModel = new TShiftModel();
		return $tShiftModel->read($where);
	}

	/**
	 * シフトタイプリストを取得する
	 *
	 * @return array
	 */
	public function getShiftTypeList(): array
	{
		//シフトタイプリストを取得
		$mShiftTypeModel = new MShiftTypeModel();
		return $mShiftTypeModel->list();
	}

	/**
	 * 対象シフトタイプを取得する
	 *
	 * @param integer $shiftTypeCD シフトタイプCD
	 * @return MShiftType|null
	 */
	public function getShiftType(int $shiftTypeCD): ?MShiftType
	{
		//シフトタイプを取得
		$mShiftTypeModel = new MShiftTypeModel();
		return $mShiftTypeModel->read(['shift_type_cd' => $shiftTypeCD]);
	}
}
