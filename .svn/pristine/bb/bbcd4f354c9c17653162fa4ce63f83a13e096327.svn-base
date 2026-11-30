<?php

namespace App\Entities\Api;

use App\Entities\BaseEntity;
use DateTime;


class ApiCalendar extends BaseEntity
{
	protected DateTime $target_date;
	protected int $week_type_cd;


	public function __construct(int $year, int $month, int $day)
	{
		//対象日をセット
		$this->target_date =  new DateTime($year . '-' . $month . '-' . $day);
	}

	/**
	 * 曜日タイプCDをプロパティにセットする
	 *
	 * @param boolean $isHoliday 祝日かどうか
	 * @return void
	 */
	public function setWeekType(bool $isHoliday = false)
	{
		//曜日タイプ列挙値のキーと値を反転する
		$eWeekType = array_flip(eWeekType());

		switch ($this->getTargetDateFormat('w')) {

			case 0:
				$this->week_type_cd = $eWeekType['日祝'];
				break;

			case 6:
				$this->week_type_cd = $eWeekType['土'];
				break;

			default:
				$this->week_type_cd = $eWeekType['平日'];
				break;
		}

		if ($isHoliday) {
			$this->week_type_cd = $eWeekType['日祝'];
		}
	}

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
