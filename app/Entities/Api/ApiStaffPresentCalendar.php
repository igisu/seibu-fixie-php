<?php

namespace App\Entities\Api;

use App\Entities\BaseEntity;
use DateTime;


class ApiStaffPresentCalendar extends BaseEntity
{
   protected DateTime $target_date;

   protected int $present_works = 0;

   /**
    * フォーマットされた対象日を取得する
    *
    * @param string|null $format
    * @return string
    */
   public function getTargetDateFormat(string $format = null): string
   {
      return $this->target_date->format($format);
   }
}
