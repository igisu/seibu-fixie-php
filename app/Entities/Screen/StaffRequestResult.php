<?php

namespace App\Entities\Screen;

use App\Entities\BaseEntity;

class StaffRequestResult extends BaseEntity
{
   /**
    * 希望休になっているかどうか
    *
    * @var boolean
    */
   protected ?bool $isRequested;

   /**
    * 画面表示用アイコンを取得
    *
    * @return string
    */
   public function getIcon(): string
   {
      if (isset($this->isRequested)) {
         return ($this->isRequested) ? '' : '×';
      }

      return '';
   }

   public function getCssClassName(): string
   {
      $class = "";

      if (isset($this->isRequested)) {
         $class .= ($this->isRequested) ? "requested" : "deleted";
      }

      return $class;
   }
}
