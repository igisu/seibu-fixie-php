<?php

namespace App\Entities\Api;

use App\Entities\BaseEntity;
use DateTime;

class ApiShiftCalendar extends BaseEntity
{
	protected DateTime $target_date;
	protected int $week_type_cd;

	protected int $require_resource = 0;
	protected int $require_ability_pt = 0;
	protected int $input_ability_pt = 0;
	protected int $sort;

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
}
