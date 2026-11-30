<?php

namespace App\Entities\Screen\ReportStaff;

use App\Entities\BaseEntity;
use DateTime;

class ReportStaffResult extends BaseEntity
{
	protected int $staff_no;
	protected int $shift_type_cd;
	protected int $workdays;
}
