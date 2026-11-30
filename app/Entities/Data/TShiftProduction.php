<?php

namespace App\Entities\Data;

use App\Entities\BaseTranEntity;

/**
 * シフト生産数
 * t_shift_production
 */
class TShiftProduction extends BaseTranEntity
{
   protected string $shift_ym;
   protected int $shift_type_cd;
   protected int $rev;
   protected string $target_date;
   protected int $production;
}
