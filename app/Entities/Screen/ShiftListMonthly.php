<?php

namespace App\Entities\Screen;

use App\Entities\BaseEntity;
use DateTime;

class ShiftListMonthly extends BaseEntity
{
	protected string $shift_ym;

	/**
	 * シフトリスト
	 *
	 * @var array<ShiftList>
	 */
	private array $shiftList = [];

	/**
	 * 年を取得
	 *
	 * @return void
	 */
	public function getShiftYear()
	{
		return (strlen($this->shift_ym) == 6) ? substr($this->shift_ym, 0, 4)  : "";
	}

	/**
	 * 月を取得
	 *
	 * @return void
	 */
	public function getShiftMonth()
	{
		return (strlen($this->shift_ym) == 6) ? substr($this->shift_ym, 4, 2) . "月" : "";
	}

	/**
	 * シフトタイプリストを返却
	 *
	 * @return array
	 */
	public function getShiftList(): array
	{
		return $this->shiftList;
	}

	/**
	 * シフトタイプを追加する
	 *
	 * @param ShiftList $shiftList
	 * @return void
	 */
	public function setShiftList(ShiftList $shiftList): void
	{
		$this->shiftList[] = $shiftList;
	}

	/**
	 * javascriptによってシフトリストの表示切り替えをする際に使用
	 *
	 * @return void
	 */
	public function getIsOpened()
	{
		foreach ($this->shiftList as $shift) {
			//一つでも公開されていたら
			if ($shift->isOpen()) return true;
		}
		return false;
	}
}
