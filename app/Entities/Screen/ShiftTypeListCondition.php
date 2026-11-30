<?php

namespace App\Entities\Screen;

use App\Entities\BaseConditionEntity;

class ShiftTypeListCondition extends BaseConditionEntity
{
   protected ?string $shift_type_name = null;

   public function __construct()
   {
      //初期値
      $this->sort_key = 'sort';
      $this->sort = 'asc';

      //ソート選択肢
      $this->sortKeyList = [
         'sort' => '表示順',
         'shift_type_cd' => 'シフトタイプCD',
         'shift_type_name' => 'シフトタイプ名',
      ];
   }

   public function setCondition(array $condition = [])
   {
      //シフトタイプ名
      if (isset($condition['shift_type_name'])) {
         $this->shift_type_name = esc($condition['shift_type_name']);
      }

      //ソートキー
      if (
         isset($condition['sort_key'])
         && array_key_exists($condition['sort_key'], $this->sortKeyList)
      ) {
         $this->sort_key = $condition['sort_key'];
      }

      //ソート順
      if (
         isset($condition['sort'])
         && array_key_exists($condition['sort'], $this->sortList)
      ) {
         $this->sort = $condition['sort'];
      }

      //オフセット
      if (
         isset($condition['page'])
         && is_numeric($condition['page'])
      ) {
         $offset = $condition['page'];
         $this->offset = ($offset > 0) ? $offset : 1;
      }
   }

   public function getShiftTypeListCondition(): array
   {
      if (!$this->shift_type_name) {
         return [];
      }
      $shiftTypeName = str_replace([' ', '　'], ",", $this->shift_type_name);
      return explode(',', $shiftTypeName);
   }
}
