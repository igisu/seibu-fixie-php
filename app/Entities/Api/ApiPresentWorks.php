<?php

namespace App\Entities\Api;

use App\Entities\BaseEntity;
use DateTime;


class ApiPresentWorks extends BaseEntity
{
   protected ?int $ability_cd;
   protected ?int $staff_no;
   protected array $shift;

   public function __construct(array $calendar)
   {
      //空のリソースを作成する
      foreach ($calendar as $v) {
         $staffCalendar = new ApiStaffPresentCalendar();
         $staffCalendar->fill($v);
         $this->shift[] = $staffCalendar;
      }
   }
}
