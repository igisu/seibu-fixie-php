<?php

namespace App\Entities\Api;

use App\Entities\BaseEntity;
use DateTime;


class ApiStaffCalendar extends BaseEntity
{
	protected DateTime $target_date;

	protected bool $holiday_flg = false;
	protected bool $requestday_flg = false;
	protected bool $workday_flg = false;
	protected int $other_works = 0;
	protected int $present_works = 0;
	protected float $planned_working_time = 0;

	/**
	 * フォーマットされた対象日を取得する
	 *
	 * @param string|null $format
	 * @return string
	 */
	public function getTargetDateFormat(string $format = null): string
	{
		return $this->target_date->format($format);
	}

	public function setProperties(DateTime $target_date, bool $holiday_flg, bool $requestday_flg, bool $workday_flg, int $other_works, int $present_works, float $planned_working_time): void
	{
		$this->target_date = $target_date;
		$this->holiday_flg = $holiday_flg;
		$this->requestday_flg = $requestday_flg;
		$this->workday_flg = $workday_flg;
		$this->other_works = $other_works;
		$this->present_works = $present_works;
		$this->planned_working_time = $planned_working_time;
	}

	/**
	 * 現在の勤務数を取得する
	 *
	 * @return void
	 */
	public function getPresentWorkCount()
	{
		return $this->present_works;
	}

	/**
	 * 勤務可能な日かをセット
	 *
	 * @param boolean $twice_work_flg
	 * @return void
	 */
	public function checkCanWork(bool $twice_work_flg)
	{
		// 勤務上限の場合、もしくはその日が休みの場合、そしてその日が既に勤務されている場合
		if (($twice_work_flg && ($this->other_works + $this->present_works >= 2))
			|| (!$twice_work_flg && ($this->other_works + $this->present_works >= 1))
			|| $this->holiday_flg
			|| $this->workday_flg
		) {
			return false;
		}

		return true;
	}
}
