<?php

namespace App\Entities\Screen\ShiftDetail;

use App\Entities\BaseEntity;

class ShiftStaffResult extends BaseEntity
{
	/**
	 * 出勤しているかどうか
	 *
	 * @var boolean
	 */
	protected bool $isWork = false;

	/**
	 * 希望休かどうか
	 *
	 * @var boolean
	 */
	protected bool $isRequestHoliday = false;

	/**
	 * 週の固定休かどうか
	 *
	 * @var boolean
	 */
	protected bool $isWeekHoliday = false;


	public function getIcon(): string
	{
		return ($this->isWork) ? '〇' : '';
	}

	public function getCssClassName(): string
	{
		$class = "";

		$class .= ($this->isWork) ? " work" : "";
		$class .= ($this->isRequestHoliday) ? " requestday" : "";
		$class .= ($this->isWeekHoliday) ? " holiday" : "";

		return $class;
	}
}
