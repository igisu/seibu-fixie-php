<?php

namespace App\Entities\Screen\ReportStaff;

use App\Entities\BaseEntity;
use App\Entities\Screen\ReportStaff\ReportStaffResult;
use DateTime;

/**
 * サマリー対象スタッフ
 */
class ReportNeedStaff extends BaseEntity
{
	protected int $staff_no;
	protected string $staff_name;
	protected int $disabled_flg;

	protected array $resultList = [];
	protected int $total_workdays = 0;

	public function __construct(array $needShiftTypeList)
	{
		//空の配列を作成する
		foreach ($needShiftTypeList as $v) {
			$this->resultList[$v->shift_type_cd] = 0;
		}
	}

	/**
	 * スタッフ実績をセットする
	 *
	 * @param ReportStaffResult $staffResult
	 * @return void
	 */
	public function setStaffResult(ReportStaffResult $staffResult): void
	{
		if (array_key_exists($staffResult->shift_type_cd, $this->resultList)) {
			$this->resultList[$staffResult->shift_type_cd] = $staffResult->workdays;
			$this->total_workdays += $staffResult->workdays;
		}
	}

	/**
	 * スタッフの休日数を返却する
	 *
	 * @param DateTime $targetYm
	 * @return integer
	 */
	public function getTotalHolidays(DateTime $targetYm): int
	{
		$lastDay = new DateTime('last day of ' . $targetYm->format('Y-m'));
		$j = $lastDay->format('j');

		return $j - $this->total_workdays;
	}

	public function isDisabled(): bool
	{
		return ($this->disabled_flg == 1);
	}
}
