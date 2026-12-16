<?php

namespace App\Entities\Screen\WorkTimeDaily;

use App\Entities\BaseEntity;
use App\Entities\Data\MShiftType;

class DailyWorkTimeShiftTypeEntity extends BaseEntity
{
   /**
    * シフトタイプCD
    *
    * @var integer
    */
   protected int $shift_type_cd;

   /**
    * シフトタイプ名
    *
    * @var string
    */
   protected string $shift_type_name;

   /**
    * シフト能力
    * @var array<int, DailyWorkTimeShiftAbilityEntity>
    */
   protected array $shiftAbility = [];

   /**
    * カレンダー情報
    *
    * @var array<DailyWorkTimeCalendarEntity>
    */
   private array $calendar;

   /**
    * コンストラクタ
    *
    * @param array<DailyWorkTimeCalendarEntity> $calendar
    */
   public function __construct(array $calendar)
   {
      $this->calendar = $calendar;
   }

   public function setAbility(object $entity): void
   {
      if (!array_key_exists($entity->ability_cd, $this->shiftAbility)) {
         $ability = new DailyWorkTimeShiftAbilityEntity($this->calendar);
         $ability->fill($entity);
         $this->shiftAbility[$entity->ability_cd] = $ability;
      }

      $this->shiftAbility[$entity->ability_cd]->setCalendar($entity);
   }
}
