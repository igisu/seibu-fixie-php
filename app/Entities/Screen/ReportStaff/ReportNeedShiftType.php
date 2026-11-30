<?php

namespace App\Entities\Screen\ReportStaff;

use App\Entities\BaseEntity;
use DateTime;

/**
 * サマリー対象シフトタイプ
 */
class ReportNeedShiftType extends BaseEntity
{
	protected int $shift_type_cd;
	protected string $shift_type_name;
	protected int $rev;
}
