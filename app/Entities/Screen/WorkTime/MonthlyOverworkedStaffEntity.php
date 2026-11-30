<?php

namespace App\Entities\Screen\WorkTime;

use App\Entities\BaseEntity;
use App\Entities\Screen\WorkTime\MonthlyWorkTimeDetailEntity;

use DateTime;

class MonthlyOverworkedStaffEntity extends BaseEntity
{
   public $ym = null;

   /**
    * @var list<MonthlyWorkTimeDetailEntity>
    */
   public array $monthly_work_times = [];


   /**
    * スタッフ勤務時間リストを取得
    */
   public function getStaffs(): array
   {
      return $this->monthly_work_times;
   }
}
