<?php

namespace App\Entities\Data;

use App\Entities\BaseMasterEntity;

/**
 * シフトタイプ能力
 * m_shift_ability
 */
class MShiftAbility extends BaseMasterEntity
{
	// protected int $shift_type_cd;
	// protected int $ability_cd;
	// protected string $ability_name;
	// protected ?int $sort;

	protected $shift_type_cd;
	protected $ability_cd;
	protected $ability_name;
	protected $ability_name_abbr;
	protected $planned_working_time;
	protected $sort;
}
