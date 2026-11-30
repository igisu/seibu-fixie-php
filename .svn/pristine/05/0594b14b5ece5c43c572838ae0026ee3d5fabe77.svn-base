<?php

namespace App\Entities\Screen;

use App\Entities\BaseEntity;

class ExcludedStaff extends BaseEntity
{
   protected string $staff_no;
   protected string $staff_name;
   protected int $sort;
   protected ?int $on_staff;

   /**
    * そのスタッフが既に同日割り当て回避されていた場合trueを返却
    *
    * @return boolean
    */
   public function isOnStaff(): bool
   {
      if (is_numeric($this->on_staff)) {
         return true;
      }

      return false;
   }
}
