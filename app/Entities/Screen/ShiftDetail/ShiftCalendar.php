<?php

namespace App\Entities\Screen\ShiftDetail;

use App\Entities\BaseEntity;

class ShiftCalendar extends BaseEntity
{
	protected string $target_date;
	protected int $week_type_cd;
	protected bool $isHoliday = false;


	public function getDay(): string
	{
		return $this->_formatDateTime($this->target_date, 'j');
	}

	/**
	 * 対象日がシステム日かを判定
	 */
	public function getIsToday(): bool
	{
		return $this->target_date == date('Y-m-d');
	}

	public function getWeekName(): string
	{
		return $this->_getWeekName($this->target_date);
	}

	/**
	 * CSSクラス名を取得する
	 *
	 * @return string
	 */
	public function getCssClassName(): string
	{
		return uGetWeekCssClass($this->week_type_cd);
	}
}
