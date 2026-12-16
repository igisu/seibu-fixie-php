<?php

namespace App\Entities\Screen\WorkTimeDaily;

use App\Entities\BaseEntity;
use App\Entities\Data\MShiftAbility;
use DateTime;

class DailyWorkTimeShiftAbilityEntity extends BaseEntity
{
   /**
    * シフト能力CD
    *
    * @var integer
    */
   protected int $ability_cd;

   /**
    * シフト能力名
    *
    * @var string
    */
   protected string $ability_name;

   /**
    * シフトに入っているかどうか
    *
    * @var array<DailyWorkTimeShiftCalendarEntity>
    */
   protected array $calendar = [];

   /**
    * コンストラクタ
    *
    * @param array<DailyWorkTimeCalendarEntity> $calendar
    */
   public function __construct(array $calendar)
   {
      foreach ($calendar as $v) {
         $entity = new DailyWorkTimeShiftCalendarEntity();
         $entity->fill($v);
         $this->calendar[$entity->getDateTime()->format('Ymd')] = $entity;
      }
   }

   public function setCalendar(object $entity)
   {
      $targetDate = new DateTime($entity->target_date);
      if (array_key_exists($targetDate->format('Ymd'), $this->calendar)) {
         $this->calendar[$targetDate->format('Ymd')]->isShift = true;
         $this->calendar[$targetDate->format('Ymd')]->work_time = is_null($entity->planned_ability_wt) ? $entity->planned_shift_wt : $entity->planned_ability_wt;
      }
   }
}
