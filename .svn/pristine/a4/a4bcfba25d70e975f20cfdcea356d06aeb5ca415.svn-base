<?php

namespace App\Entities\Screen\ShiftDetail;

use App\Entities\Data\TShift;
use DateTime;

class ShiftHeader extends TShift
{
	protected $shift_type_name;

	/**
	 * 編集画面へのパラメーター
	 *
	 * @return string
	 */
	public function getLinkParam(): string
	{
		return $this->shift_ym . '/' . $this->shift_type_cd . '/' . $this->rev;
	}

	/**
	 * 年月の月初日を取得する
	 *
	 * @return DateTime
	 */
	public function getFirstDay(): DateTime
	{
		$dt = uGetDateForYmString($this->shift_ym);
		return new DateTime('first day of ' . $dt->format('Y-m'));
	}

	/**
	 * 年月の月末日を取得する
	 *
	 * @return DateTime
	 */
	public function getLastDay(): DateTime
	{
		$dt = uGetDateForYmString($this->shift_ym);
		return new DateTime('last day of ' . $dt->format('Y-m'));
	}

	/**
	 * 削除を考慮したシフトタイプ名を取得する
	 *
	 * @return string
	 */
	public function getShiftTypeName(): string
	{
		return $this->shift_type_name ? $this->shift_type_name : '（削除されたシフトタイプ）';
	}
}
