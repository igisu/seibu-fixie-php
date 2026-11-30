<?php

namespace App\Entities\Screen;

use App\Entities\BaseEntity;

/**
 * シフトタイプマスタのエラー
 * m_shift_type
 */
class MShiftTypeError extends BaseEntity
{
   protected ?string $shift_type_cd = null;
   protected ?string $shift_type_name = null;
   protected ?string $multi_flg = null;
   protected ?string $assign_method = null;
   protected ?string $planned_working_time = null;
   protected ?string $sort = null;
}
