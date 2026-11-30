<?php

namespace App\Entities\Screen\Home;

use App\Entities\BaseEntity;
use App\Entities\Data\MShiftType;

class ShiftSettingsSummary extends MShiftType
{
   // protected $shift_type_cd;
   // protected $shift_type_name;

   protected $ability_list = [];
   protected $staff_list = [];
   protected $latest_shift;
   protected $staff_count = 0;

   public function getStaffCount()
   {
      return count($this->staff_list);
   }

   public function hasLatestShift()
   {
      return ($this->latest_shift == null) ? false : true;
   }

   public function getLatestShift()
   {
      return $this->latest_shift;
   }
}
