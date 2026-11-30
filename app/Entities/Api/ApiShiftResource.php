<?php

namespace App\Entities\Api;

use App\Entities\BaseEntity;
use DateTime;

class ApiShiftResource extends BaseEntity
{
	protected ?int $ability_cd;
	protected ?string $ability_name;
	protected ?array $shift;

	public function __construct(?array $calendar = [])
	{
		//空のリソースを作成
		foreach ($calendar as $v) {
			$shiftCalendar = new ApiShiftCalendar();
			$shiftCalendar->fill($v);
			$this->shift[] = $shiftCalendar;
		}
	}

	public function setResult(array $data, int $sort)
	{
		foreach ($this->shift as $k => $v) {

			$v->sort = $sort;

			if (array_key_exists($v->week_type_cd, $data)) {
				$v->require_resource = $data[$v->week_type_cd]['require_resource'];
				$v->require_ability_pt = $data[$v->week_type_cd]['require_ability_pt'];
			}

			$this->shift[$k] = $v->toArray();
		}
	}

	/**
	 * 削除を考慮したシフトタイプ名をセットする
	 *
	 * @return void
	 */
	public function setAbilityName(): void
	{
		if (!$this->ability_name) {
			$this->ability_name = '（削除された能力）';
		}
	}
}
