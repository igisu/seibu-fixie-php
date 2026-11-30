<?php

namespace App\Entities\Screen\ShiftDetailPrint;

use App\Entities\BaseEntity;
use App\Entities\Data\TShiftSettings;
use App\Entities\Screen\ShiftDetail\ShiftNeedResource;
use DateTime;

class ShiftPrintAbility extends BaseEntity
{
	protected int $ability_cd;
	protected ?string $ability_name;
	protected ?string $ability_name_abbr;
	protected $lastDay;

	/**
	 * シフトに必要なリソースのリスト
	 *
	 * @var array<ShiftNeedResource>
	 */
	protected array $needResource = [];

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
