<?php

namespace App\Entities\Screen;

use App\Entities\BaseConditionEntity;
use DateTime;

class MyHistoryListCondition extends BaseConditionEntity
{

   protected string $history_time_from;
   protected string $history_time_to;
   protected ?string $search_words = null;
   protected int $history_type = 0;

   /**
    * 操作履歴リスト
    *
    * @var array
    */
   protected array $historyTypeList = [];

   public function __construct()
   {

      //初期値
      $this->sort_key = 'history_time';
      $this->sort = 'desc';

      //ソート選択肢
      $this->sortKeyList = [
         'history_time' => '操作日時',
      ];

      //操作日期間の初期値
      $from = new DateTime('first day of this month');
      $to = new DateTime('last day of this month');
      $this->history_time_from = $from->format('Y-m-d');
      $this->history_time_to = $to->format('Y-m-d');

      //履歴タイプ
      $this->historyTypeList = eHistoryType();
   }

   public function setCondition(array $condition = [])
   {
      //操作日FROM
      if (
         isset($condition['history_time_from'])
         && uCheckDate($condition['history_time_from'])
      ) {
         $this->history_time_from = $condition['history_time_from'];
      }

      //操作日TO
      if (
         isset($condition['history_time_to'])
         && uCheckDate($condition['history_time_to'])
      ) {
         $this->history_time_to = $condition['history_time_to'];
      }

      //検索ワード
      if (isset($condition['search_words'])) {
         $this->search_words = $condition['search_words'];
      }

      //履歴タイプ
      if (
         isset($condition['history_type'])
         && array_key_exists($condition['history_type'], $this->historyTypeList)
      ) {
         $this->history_type = $condition['history_type'];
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

   public function getSearchWordsCondition(): array
   {
      if (!$this->search_words) {
         return [];
      }
      $words = str_replace([' ', '　'], ",", $this->search_words);
      return explode(',', $words);
   }

   /**
    * 履歴タイプの指定があるか
    *
    * @return boolean
    */
   public function isSelectHistoryType()
   {
      return !($this->history_type == 0);
   }
}
