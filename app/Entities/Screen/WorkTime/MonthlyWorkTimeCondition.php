<?php

namespace App\Entities\Screen\WorkTime;

use DateTime;
use App\Entities\BaseConditionEntity;
use App\Models\StaffListModel;
use Config\SiteSettings;

/**
 * 月別勤務時間取得　検索条件
 */
class MonthlyWorkTimeCondition extends BaseConditionEntity
{
	protected string $base_ym = '';
	protected ?int $month_range = null;
	protected ?int $months_before = null;
	protected ?int $shift_type_cd = null;

	/**
	 * @var array<MonthlyWorkTimeStaff>
	 */
	protected array $staffs;

	public function __construct(DateTime $targetMonth)
	{
		// 初期化
		$this->initCondition($targetMonth);
	}

	/**
	 * 検索条件を初期化
	 */
	private function initCondition(DateTime $targetMonth)
	{
		// 検索条件の初期値をセット
		$this->base_ym = $targetMonth->format('Ym');

		// 表示月範囲の初期値をセット
		$this->month_range = config(SiteSettings::class)->getWorkTimeMonthRange();

		// 遡及月数をセット
		$this->months_before = 0;
	}

	/**
	 * 検索条件をセットする
	 */
	public function setCondition(array $condition = []): void
	{
		// //表示基準年月
		// if (isset($condition['base_ym']) && is_numeric($condition['base_ym'])) {
		// 	$this->base_ym = $condition['base_ym'];
		// }

		// //年月範囲
		// if (isset($condition['month_range']) && is_numeric($condition['month_range'])) {
		// 	$this->month_range = (int)$condition['month_range'];
		// }

		// //遡及月数
		// if (isset($condition['months_before']) && is_numeric($condition['months_before'])) {

		// 	$this->months_before = (int)$condition['months_before'];
		// }

		//ソート順
		// if (
		// 	isset($condition['sort'])
		// 	&& array_key_exists($condition['sort'], $this->sortList)
		// ) {
		// 	$this->sort = $condition['sort'];
		// }

		// シフトタイプ
		if (isset($condition['shifttype']) && is_numeric($condition['shifttype'])) {
			// var_dump($condition);
			// die;
			$this->shift_type_cd = (int)$condition['shifttype'];
		}

		//オフセット
		if (
			isset($condition['page'])
			&& is_numeric($condition['page'])
		) {
			$offset = $condition['page'];
			$this->offset = ($offset > 0) ? $offset : 1;
		}
	}

	/**
	 * 検索条件をセットする
	 */
	public function setHomeCondition(array $condition = []): void
	{
		//表示基準年月
		if (isset($condition['base_ym']) && is_numeric($condition['base_ym'])) {
			$this->base_ym = $condition['base_ym'];
		}

		//年月範囲
		if (isset($condition['month_range']) && is_numeric($condition['month_range'])) {
			$this->month_range = (int)$condition['month_range'];
		}

		//遡及月数
		if (isset($condition['months_before']) && is_numeric($condition['months_before'])) {
			$this->months_before = (int)$condition['months_before'];
		}
	}

	/**
	 * シフトタイプCDを取得
	 */
	public function getShiftTypeCD()
	{
		return $this->shift_type_cd;
	}

	public function setStaffs(array $staffs)
	{
		// スタッフリストをセット
		$this->staffs = $staffs;
	}

	/**
	 * スタッフリストを取得
	 */
	public function getStaffList(): array
	{
		return $this->staffs;
	}
}
