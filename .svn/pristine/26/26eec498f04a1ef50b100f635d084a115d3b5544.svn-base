<?php

namespace App\Entities\Data;

use App\Entities\BaseEntity;
use DateTime;

class MHoliday extends BaseEntity
{
	protected string $holiday;
	protected string $holiday_name;

	/**
	 * 年を取得する
	 *
	 * @return integer
	 */
	public function getYear(): int
	{
		return $this->_formatDateTime($this->holiday, "Y");
	}

	/**
	 * 日を取得する
	 *
	 * @return integer
	 */
	public function getDay(): int
	{
		return $this->_formatDateTime($this->holiday, "j");
	}

	/**
	 * フォーマットされた祝日を取得する
	 *
	 * @return string
	 */
	public function getFormatHoliday(string $format = "Y年m月d日"): string
	{
		return $this->_formatDateTime($this->holiday, $format);
	}

	/**
	 * 曜日を取得する
	 *
	 * @return string
	 */
	public function getWeek(): string
	{
		return $this->_getWeekName($this->holiday);
	}

	/**
	 * 過去かどうかを判定する
	 *
	 * @return boolean
	 */
	public function isPast(): bool
	{
		$now = new DateTime();
		$holiday = new DateTime($this->holiday);
		$holiday->setTime(0, 0, 0);
		return ($now > $holiday);
	}
}
