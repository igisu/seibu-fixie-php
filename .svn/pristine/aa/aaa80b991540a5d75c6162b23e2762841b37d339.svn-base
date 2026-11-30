<?php

namespace App\Entities\Screen\WorkTime;

use App\Entities\BaseEntity;
use DateTime;

class WeeklyPlannedWorkTime extends BaseEntity
{
   protected string $target_ym;
   protected ?DateTime $target_date;
   protected int $staff_no;
   protected ?DateTime $week_start_date;
   protected ?DateTime $week_end_date;
   protected float $planned_work_time = 0;

   /**
    * 年月をセット
    */
   public function setYm(string $ym)
   {
      $this->target_ym = $ym;
   }

   /**
    * DBから取得したデータをセット
    */
   public function setData(?array $data)
   {
      if (!$data || count($data) == 0) return;

      if (array_key_exists('target_ym', $data)) {
         $this->target_ym = $data['target_ym'];
      }

      if (array_key_exists('staff_no', $data) && is_numeric($data['staff_no'])) {
         $this->staff_no = (int) $data['staff_no'];
      }

      if (array_key_exists('target_date', $data)) {
         $this->target_date = (uCheckDate($data['target_date']))
            ? DateTime::createFromFormat('!Y-m-d', $data['target_date'])
            : null;
      }

      if (array_key_exists('week_start_date', $data)) {
         $this->week_start_date = (uCheckDate($data['week_start_date']))
            ? DateTime::createFromFormat('!Y-m-d', $data['week_start_date'])
            : null;
      }

      if (array_key_exists('week_end_date', $data)) {
         $this->week_end_date = (uCheckDate($data['week_end_date']))
            ? DateTime::createFromFormat('!Y-m-d', $data['week_end_date'])
            : null;
      }

      if (array_key_exists('today_work_time', $data)) {
         $this->today_work_time = $data['today_work_time'];
      }

      if (array_key_exists('planned_work_time', $data)) {
         $this->planned_work_time = $data['planned_work_time'];
      }
   }
}
