<?php

namespace App\Entities\Screen\ShiftDetail;

use App\Entities\BaseEntity;

class ShiftRev extends BaseEntity
{
	protected int $shift_ym;
	protected int $shift_type_cd;
	protected int $rev;
	protected int $open_flg;
	protected ?string $last_modify = null;
	protected ?string $last_modify_user = null;
	protected int $require_pt = 0;
	protected int $result_pt = 0;

	public function getRate(): string
	{
		if (!$this->require_pt || !$this->result_pt) {
			return "0.00";
		}
		return number_format(($this->result_pt / $this->require_pt) * 100, 2);
	}

	public function getRateCssName(): string
	{

		if (!$this->require_pt || !$this->result_pt) {
			return "empty";
		}

		$rate = ($this->result_pt / $this->require_pt) * 100;

		if ($rate <= 50) {
			return "poor";
		}

		if ($rate <= 80) {
			return "more";
		}

		if ($rate <= 99) {
			return "shame";
		}

		if (99 < $rate && $rate <= 101) {
			return "excellent";
		}

		if (101 < $rate && $rate <= 120) {
			return "over";
		}

		if (120 < $rate) {
			return "excess";
		}

		return "";
	}

	public function getLastModifyFormat(): string
	{
		return $this->_formatDateTime($this->last_modify, 'Y年m月d日 H:i:s');
	}

	public function getLinkParam(): string
	{
		return $this->shift_ym . '/' . $this->shift_type_cd . '/' . $this->rev;
	}

	/**
	 * 自身のリビジョンかどうか
	 *
	 * @param integer $rev
	 * @return boolean
	 */
	public function isSelf(int $rev): bool
	{
		return ($rev == $this->rev);
	}

	/**
	 * 公開中のシフトかどうか
	 *
	 * @param integer $rev
	 * @return boolean
	 */
	public function isOpen(): bool
	{
		return ($this->open_flg == 1);
	}
}
