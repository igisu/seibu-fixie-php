<?php

namespace App\Entities\Data;

use App\Entities\BaseMasterEntity;

/**
 * シフトタイプマスタ
 * m_shift_type
 */
class MShiftType extends BaseMasterEntity
{
	protected $shift_type_cd = null;
	protected $shift_type_name = "";
	protected $multi_flg = 0;
	protected $assign_method = 0;
	protected $planned_working_time = 0;
	protected $sort = null;

	/**
	 * シフトタイプCDを取得する
	 */
	public function getShiftTypeCD(): int
	{

		return $this->shift_type_cd;
	}

	/**
	 * シフトタイプ名を取得する
	 *
	 * @return string
	 */
	public function getShiftTypeName(): string
	{
		return $this->shift_type_name ? $this->shift_type_name : '（削除されたシフトタイプ）';
	}

	/**
	 * シフトタイプモード名を取得する
	 *
	 * @return string
	 */
	public function getModeName(): string
	{
		$eShiftTypeMode = eShiftTypeMode();
		if (array_key_exists($this->multi_flg, $eShiftTypeMode)) {
			return $eShiftTypeMode[$this->multi_flg];
		}

		return "--";
	}

	public function getModeList(): array
	{
		return eShiftTypeMode();
	}

	/**
	 * シフトタイプモード名を取得する
	 *
	 * @return string
	 */
	public function getAssignMethodName(): string
	{
		$eShiftTypeAssignMethod = eShiftTypeAssignMethod();
		if (array_key_exists($this->assign_method, $eShiftTypeAssignMethod)) {
			return $eShiftTypeAssignMethod[$this->assign_method];
		}

		return "--";
	}

	public function getAssignMethodList(): array
	{
		return eShiftTypeAssignMethod();
	}

	public function isAssignRate()
	{
		if ($this->assign_method == 1) {
			return true;
		}
		return false;
	}
}
