<?php

namespace App\Entities\Api;

use App\Entities\BaseEntity;
use DateTime;

class ApiWorkableStaff extends BaseEntity
{
   protected ?int $ability_cd;
   protected ?string $ability_name;
   protected ?int $staff_no;
   protected ?string $staff_name;
   protected ?int $ability_pt;
   protected ?int $week_workday;
   protected ?bool $avoid_stepstone_flg;
   protected ?bool $twice_work_flg;
   protected ?int $priority;
   protected ?int $sort;
   protected ?array $shift;
   protected bool $can_work = true;


   /**
    * コンストラクタ(BaseEntityのfillだと、shift配列がコピーできないので明示的に配列にデータを詰め込む処理を記述)
    *
    * @param array $data
    */
   public function __construct(array $data)
   {
      if (!$data || !is_array($data) || count($data) == 0) return;

      if (array_key_exists('ability_cd', $data)) {
         $this->ability_cd = $data['ability_cd'];
      }

      if (array_key_exists('ability_name', $data)) {
         $this->ability_name = $data['ability_name'];
      }

      if (array_key_exists('staff_no', $data)) {
         $this->staff_no = $data['staff_no'];
      }

      if (array_key_exists('staff_name', $data)) {
         $this->staff_name = $data['staff_name'];
      }

      if (array_key_exists('ability_pt', $data)) {
         $this->ability_pt = $data['ability_pt'];
      }

      if (array_key_exists('week_workday', $data)) {
         $this->week_workday = $data['week_workday'];
      }

      if (array_key_exists('avoid_stepstone_flg', $data)) {
         $this->avoid_stepstone_flg = $data['avoid_stepstone_flg'];
      }

      if (array_key_exists('twice_work_flg', $data)) {
         $this->twice_work_flg = $data['twice_work_flg'];
      }

      if (array_key_exists('priority', $data)) {
         $this->priority = $data['priority'];
      }

      if (array_key_exists('sort', $data)) {
         $this->sort = $data['sort'];
      }

      if (array_key_exists('shift', $data)) {
         foreach ($data['shift'] as $v) {
            $staffCalendar = new ApiStaffCalendar();
            $staffCalendar->setProperties(new DateTime($v['target_date']['date']), (bool)$v['holiday_flg'], (bool)$v['requestday_flg'], (bool)$v['workday_flg'], $v['other_works'], $v['present_works'], $v['planned_working_time']);
            $this->shift[] = $staffCalendar;
         }
      }
   }

   /**
    * スタッフNOを取得する
    *
    * @return int
    */
   public function getStaffNo()
   {
      return $this->staff_no;
   }

   /**
    * シフトを取得する
    *
    * @return array
    */
   public function getShift(): array
   {
      return $this->shift ?? [];
   }

   public function setCanWork(bool $can_work)
   {
      $this->can_work = $can_work;
   }

   /**
    * 勤務上限をチェックし、勤務可能かどうかをセットする
    *
    * @return void
    */
   public function setIsOverUpperWorks(string $target_day)
   {
      // 既に勤務上限に達している場合には勤務不可
      $oneDayWork = array_filter(
         $this->shift,
         fn($item) => $item->target_date->format('d') == $target_day
      );
      $oneDayWork = array_values($oneDayWork);

      // 勤務上限の場合、もしくはその日が休みの場合、そしてその日が既に勤務されている場合
      if (!$oneDayWork[0]->checkCanWork($this->twice_work_flg)) {

         $this->can_work = false;
         return;
      }

      // // 該当の勤務が入ったら5連勤になるかをチェック
      // $start = ($target_day - 6 > 0) ? $target_day - 6 : 1;
      // //shift配列の中のtarget_dateが最大のものを取得
      // $max = array_reduce($this->shift, function ($carry, $item) {
      //    if ($item->target_date > $carry->target_date) {
      //       return $item;
      //    }
      //    return $carry;
      // });
      // $max_date = (int)$max->target_date->format('j');
      // $end = ($target_day + 6 < $max_date) ? $target_day + 6 : $max_date;
   }
}
