<?php

namespace App\Entities\Screen\WorkTimeDaily;

use App\Entities\BaseEntity;
use DateTime;

class DailyWorkTimeCalendarEntity extends BaseEntity
{
   protected string $target_date;
   protected bool $isHoliday = false;

   public function getDay(): string
   {
      return $this->_formatDateTime($this->target_date, 'j');
   }

   public function getDateTime(): DateTime
   {
      return new DateTime($this->target_date);
   }

   public function getWeekName(): string
   {
      return $this->_getWeekName($this->target_date);
   }

   /**
    * CSSクラス名を取得する
    *
    * @return string
    */
   public function getCssClassName(): string
   {
      //曜日CDから曜日タイプCDへ変換し、曜日タイプCDからCSSクラス名を取得
      $weekTypeCd = uGetWeekTypeCd($this->getDateTime()->format('w'), $this->isHoliday);

      //曜日タイプCDからCSSクラス名を取得
      $class = uGetWeekCssClass($weekTypeCd);

      if ($this->isToday()) {
         $class .= ' today';
      }

      if ($this->isPast()) {
         $class .= ' past';
      }

      if ($this->isFuture()) {
         $class .= ' future';
      }

      return $class;
   }

   /**
    * 本日かどうか
    *
    * @return boolean
    */
   public function isToday(): bool
   {
      return (new DateTime($this->target_date))->format('Ymd') === (new DateTime())->format('Ymd');
   }

   /**
    * 過去かどうか
    *
    * @return boolean
    */
   public function isPast(): bool
   {
      return (new DateTime($this->target_date))->format('Ymd') < (new DateTime())->format('Ymd');
   }

   /**
    * 未来かどうか
    *
    * @return boolean
    */
   public function isFuture(): bool
   {
      return (new DateTime($this->target_date))->format('Ymd') > (new DateTime())->format('Ymd');
   }

   /**
    * 対象年月かどうか
    *
    * @param string $targetYm
    * @return boolean
    */
   public function isTargetMonth(string $targetYm): bool
   {
      return $this->getDateTime()->format('Ym') === $targetYm;
   }
}
