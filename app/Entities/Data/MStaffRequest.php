<?php

namespace App\Entities\Data;

use App\Entities\BaseMasterEntity;
use DateTime;

/**
 * スタッフ希望休
 * m_staff_request
 */
class MStaffRequest extends BaseMasterEntity
{
	protected int $staff_no;
	protected string $request_date;

	/**
	 * フォーマットされた希望日を取得する
	 *
	 * @param string|null $format
	 * @return string
	 */
	public function getRequestDateFormat(string $format = null): ?string
	{
		return $this->_formatDateTime($this->request_date, $format);
	}

	/**
	 * 曜日名を取得する
	 *
	 * @return string
	 */
	public function getRequestDateWeekName(): string
	{
		return $this->_getWeekName($this->request_date);
	}
}
