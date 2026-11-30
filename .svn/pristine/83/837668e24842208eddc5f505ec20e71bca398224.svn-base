<?php

namespace App\Entities\Screen\ShiftDetail;

use App\Entities\BaseEntity;
use App\Entities\Data\MStaffRequest;
use App\Entities\Data\TShiftResource;
use App\Entities\Data\TShiftSettings;
use App\Entities\Data\TShiftStaff;
use DateTime;

class ShiftNeedAbility extends BaseEntity
{
	protected int $ability_cd;
	protected ?string $ability_name;
	protected ?string $ability_name_abbr;

	/**
	 * シフトに必要なリソースのリスト
	 *
	 * @var array<ShiftNeedResource>
	 */
	protected array $needResource = [];

	/**
	 * 対応スタッフのリスト
	 *
	 * @var array<ShiftNeedStaff>
	 */
	protected array $needStaff = [];

	private DateTime $lastDay;

	/**
	 * コンストラクタ
	 *
	 * @param DateTime $to 期間最終日（末日）
	 */
	public function __construct(DateTime $to)
	{
		//空のリソースを作成する
		for ($i = 1; $i <= $to->format('j'); $i++) {
			$res = new ShiftNeedResource();
			$this->needResource[$i] = $res;
		}

		$this->lastDay = $to;
	}

	/**
	 * 必要なリソースをセットする
	 *
	 * @param TShiftSettings $data
	 * @return void
	 */
	public function setNeedResource(TShiftSettings $data): void
	{
		$day = $data->getTargetDateFormat("j");
		if (array_key_exists($day, $this->needResource)) {
			$this->needResource[$day]->require = $data->require_resource;
			$this->needResource[$day]->require_ability_pt = $data->require_ability_pt;
		}
	}

	/**
	 * 必要なリソースを取得する
	 *
	 * @return array
	 */
	public function getNeedResource(): array
	{
		return $this->needResource;
	}

	/**
	 * 対応スタッフをセット
	 *
	 * @param TShiftStaff $data
	 * @return void
	 */
	public function setNeedStaff(TShiftStaff $data, ?array $staffWorktimeList = null): void
	{
		$staff = new ShiftNeedStaff($this->lastDay);
		$staff->fill($data);

		if ($staffWorktimeList && !empty($staffWorktimeList)) {

			// 対象のスタッフの勤務時間を取得してセット
			$target = current(array_values(
				array_filter(
					$staffWorktimeList,
					function ($item) use ($staff) {
						return $item->shift_staff_no == $staff->staff_no;
					}
				)
			));

			$staff->worktimeEntity = $target;
		}

		$this->needStaff[$staff->staff_no] = $staff;
	}

	/**
	 * 勤務実績をセット
	 *
	 * @param TShiftResource $data
	 * @return void
	 */
	public function setResultResource(TShiftResource $data): void
	{
		if (array_key_exists($data->staff_no, $this->needStaff)) {
			$this->needStaff[$data->staff_no]->setResult($data);
		}

		//必要リソースに実績PTを加算していく
		$day = $data->getTargetDay();
		if (array_key_exists($day, $this->needResource)) {
			$this->needResource[$day]->result_pt += $data->ability_pt;
		}
	}

	/**
	 * 予定勤務時間をセット
	 *
	 * @param TShiftResource $data
	 * @return void
	 */
	public function setPlannedWorktime(TShiftResource $data, array $plannedWorktime): void
	{
		if (array_key_exists($data->staff_no, $this->needStaff)) {
			$this->needStaff[$data->staff_no]->setResult($data);
		}
	}

	/**
	 * スタッフ希望休をセット
	 *
	 * @param array<MStaffRequest> $data
	 * @return void
	 */
	public function setStaffRequest(array $data): void
	{
		foreach ($data as $v) {
			if (array_key_exists($v->staff_no, $this->needStaff)) {
				$this->needStaff[$v->staff_no]->setStaffRequest($v);
			}
		}
	}

	/**
	 * Undocumented function
	 *
	 * @param array $data
	 * @return void
	 */
	public function setStaffMaster(array $data): void
	{
		foreach ($data as $v) {
			if (array_key_exists($v->staff_no, $this->needStaff)) {
				$this->needStaff[$v->staff_no]->setStaffMaster($v);
			}
		}
	}

	/**
	 * 削除を考慮したシフトタイプ名を取得する
	 *
	 * @return string
	 */
	public function getAbilityName(): string
	{
		return $this->ability_name ? $this->ability_name : '（削除された能力）';
	}

	/**
	 * 削除を考慮したシフトタイプ略称を取得する
	 *
	 * @return string
	 */
	public function getAbilityNameAbbr(): string
	{
		if (!$this->ability_name) {
			return '（削除された能力）';
		} else if (!$this->ability_name_abbr) {
			return '（略称未設定）';
		}

		return $this->ability_name_abbr;
	}
}
