<?php

namespace App\Entities\Screen\ShiftDetail;

use App\Entities\BaseEntity;

class ShiftNeedResource extends BaseEntity
{
	/**
	 * 表示用必要リソース（人）
	 *
	 * @var integer
	 */
	protected int $require = 0;

	/**
	 * 内部算出用必要能力ポイント
	 *
	 * @var integer
	 */
	protected int $require_ability_pt = 0;

	/**
	 * 内部算出用実績能力ポイント
	 *
	 * @var integer
	 */
	protected int $result_pt = 0;

	/**
	 * CSSクラス名を取得する
	 *
	 * @return string
	 */
	public function getCssClassName(): string
	{

		//全て（必要値も実績値も）がゼロなら
		if (
			$this->require_ability_pt == 0
			&& $this->result_pt == 0
		) {
			return "zero";
		}

		//超過している場合
		if ($this->require_ability_pt < $this->result_pt) {
			return "over";
		}

		//満たしている場合
		if ($this->require_ability_pt == $this->result_pt) {
			return "full";
		}

		//満たしていない場合
		return "";
	}
}
