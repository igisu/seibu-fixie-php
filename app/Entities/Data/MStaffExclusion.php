<?php

namespace App\Entities\Data;

use App\Entities\BaseMasterEntity;

/**
 * スタッフ相性
 * m_staff_exclusion
 */
class MStaffExclusion extends BaseMasterEntity
{
   protected int $staff_no_a;
   protected int $staff_no_b;
}
