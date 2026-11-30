<?php

namespace App\Entities\Screen\WorkTimeDaily;

use App\Entities\Data\MStaff;

class DailyWorkTimeStaffEntity extends MStaff
{
   protected int $social_insurance_flg = 0;
   protected int $attendance_staff_exist = 0;

   public function getWeeklyStandardWorkingTimeForScreen(): string
   {
      if (is_null($this->weekly_standard_working_time)) {
         return '設定なし';
      }

      return number_format($this->weekly_standard_working_time, 1) . " 時間";
   }

   public function getSocialInsurance(): string
   {
      if (!$this->attendance_staff_exist) {
         return "不明";
      }

      return $this->social_insurance_flg === 1 ? '加入' : '未加入';
   }

   public function getSocialInsuranceClassName(): string
   {
      if (!$this->attendance_staff_exist) {
         return "status-unknown";
      }

      return $this->social_insurance_flg === 1 ? 'status-join' : 'status-notjoin';
   }
}
