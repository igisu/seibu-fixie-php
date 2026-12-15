<?php

namespace App\Entities\Screen;

use App\Entities\Data\MShiftType;

class StaffAbilityList extends MShiftType
{

	/**
	 * スタッフアビリティ
	 *
	 * @var array<StaffAbility>
	 */
	protected array $abilityList = [];

	public function setStaffAbility(object $data): void
	{
		$staffAbility = new StaffAbility();
		$staffAbility->fill($data);
		$this->abilityList[] = $staffAbility;
	}

	/**
	 * 業務を追加可能かどうか
	 *
	 * @return boolean
	 */
	public function isAdd(): bool
	{
		//モードがマルチなら
		if ($this->multi_flg == 1) {
			return true;
		}

		//モードシングルの場合
		//1つでも業務が設定されていれば不可
		foreach ($this->abilityList as $v) {
			if ($v->isSetting()) {
				return false;
			}
		}
		return true;
	}
}
