<?php

namespace App\Entities\Screen\Home;

use App\Entities\BaseEntity;

class StaffAbilitySummary extends BaseEntity
{
   protected $ability_cd;
   protected $ability_name;
   protected $staff_no;
   protected $staff_name;
   protected $week_workday;
   protected $week_holiday;
   protected $avoid_stepstone_flg;
   protected $twice_work_flg;

   protected $workOrHoliday;

   /**
    * 表示する固定休曜日か週勤務数をセットする
    *
    * @return void
    */
   public function setWorkOrHoliday(): void
   {
      $this->workOrHoliday = '';

      //固定休曜日
      if (!is_null($this->week_holiday)) {

         $dayoff = explode(',', $this->week_holiday);
         $eWeek = eWeek();

         foreach ($dayoff as $v) {
            //曜日を並べる
            $this->workOrHoliday .= array_key_exists($v, $eWeek) ? $eWeek[$v] : '';
         }
      }

      //固定休曜日がなければ週勤務日数を設定
      if (!$this->workOrHoliday && is_numeric($this->week_workday)) {
         $this->workOrHoliday = '週' . $this->week_workday . '日';
      }
   }

   /**
    * 飛び石回避フラグによってCSSのクラス名を分ける
    *
    * @return string
    */
   public function getAvoidStepstoneFlgClassName(): string
   {
      return ($this->avoid_stepstone_flg == 1) ? 'on' : '';
   }

   /**
    * 1日2回勤務フラグによってCSSのクラス名を分ける
    *
    * @return string
    */
   public function getTwiceWorkFlgClassName(): string
   {
      return ($this->twice_work_flg == 1) ? 'on' : '';
   }
}
