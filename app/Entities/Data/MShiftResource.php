<?php

namespace App\Entities\Data;

use App\Entities\BaseMasterEntity;

/**
 * シフトリソース
 * m_shift_resource
 */
class MShiftResource extends BaseMasterEntity
{
   protected int $shift_type_cd;
   protected int $ability_cd;
   protected int $week_type_cd;
   protected int $require_resource;
   protected int $require_ability_pt;
   protected int $sort;
}
