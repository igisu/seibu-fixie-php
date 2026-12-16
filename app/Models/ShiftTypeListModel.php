<?php

namespace App\Models;

use App\Entities\Data\MShiftType;
use App\Entities\Screen\ShiftResource;
use App\Entities\Screen\ShiftTypeList;
use App\Entities\Screen\ShiftTypeListCondition;
use App\Models\Data\MShiftTypeModel;

class ShiftTypeListModel extends BaseModel
{

   /**
    * 検索条件
    *
    * @var ShiftTypeListCondition
    */
   private ShiftTypeListCondition $condition;

   /**
    * 結果リスト
    *
    * @var array
    */
   private array $list = [];

   /**
    * 結果数
    *
    * @var integer
    */
   private int $count = 0;

   public function __construct()
   {
      parent::__construct();

      //検索条件の初期化
      $this->condition = new ShiftTypeListCondition();
   }

   /**
    * 検索条件を取得する
    *
    * @return ShiftTypeListCondition
    */
   public function getCondition(): ShiftTypeListCondition
   {
      return $this->condition;
   }

   /**
    * 検索条件をセットする
    *
    * @param array $condition
    * @return void
    */
   public function setCondition(array $condition = []): void
   {
      $this->condition->setCondition($condition);
   }

   /**
    * 検索を実行する
    *
    * @return void
    */
   public function doSearch(): void
   {
      //WHERE条件抽出
      $where = [];

      //LIKE条件抽出
      $shiftTypeName = $this->condition->getShiftTypeListCondition();

      $like = [];
      if ($shiftTypeName) {
         $like = ['shift_type_name' => $shiftTypeName];
      }

      //1ページあたりの最大表示数
      $limit = $this->siteSettings->getPerPage();

      $mShiftTypeModel = new MShiftTypeModel();

      //検索実行
      $this->list = $this->list($where, $like, $limit, $this->condition->offset);

      //カウント取得
      $this->count = $this->count($where, $like);
   }

   /**
    * 結果リストを取得する
    *
    * @return array
    */
   public function getList(): array
   {
      return $this->list;
   }

   /**
    * 結果データ数を取得する
    *
    * @return integer
    */
   public function getCount(): int
   {
      return number_format($this->count);
   }

   /**
    * ページネーションを取得する
    *
    * @return string
    */
   public function getPager(): string
   {
      $pager = service('pager');

      return $pager->makeLinks(
         $this->condition->offset,
         $this->siteSettings->getPerPage(),
         $this->count,
         'custom'
      );
   }

   /**
    * シフトタイプリストを取得する
    *
    * @param array $where 条件
    * @param array $like LIKE条件
    * @param integer|null $limit 取得数
    * @param integer|null $offset
    * @return array
    */
   public function list(array $where = [], array $like = [], ?int $limit = null, ?int $offset = null): array
   {
      $query = $this->createSql($where, $like, $limit, $offset);

      $result = [];
      foreach ($query->getResult() as $v) {
         $shiftType = new ShiftTypeList();
         $shiftType->fill($v);

         $result[] = $shiftType;
      }

      return $result;
   }

   /**
    * 総件数を取得する
    *
    * @param array $where 条件
    * @param array $like LIKE条件
    * @return integer
    */
   public function count(array $where = [], array $like = []): int
   {
      return $this->createSql($where, $like)->getNumRows();
   }

   /**
    * クエリ生成
    *
    * @param array $where 条件
    * @param array $like LIKE条件
    * @param integer|null $limit 取得数
    * @param integer|null $offset
    * @return object
    */
   private function createSql(array $where = [], array $like = [], ?int $limit = null, ?int $offset = null): object
   {
      $sql = "";
      $sql .= " SELECT ";
      $sql .= "   ST.shift_type_cd, ";
      $sql .= "   ST.shift_type_name, ";
      $sql .= " 	ST.multi_flg, ";
      $sql .= "   ST.assign_method, ";
      $sql .= "   ST.planned_working_time, ";
      $sql .= "   ST.sort, ";
      $sql .= "   IFNULL(AB.ability_count, 0) AS ability_cnt, ";
      $sql .= "   IFNULL(SR.he_count, 0) AS he_cnt, ";
      $sql .= "   IFNULL(SR.do_count, 0) AS do_cnt, ";
      $sql .= "   IFNULL(SR.ni_count, 0) AS ni_cnt, ";
      $sql .= "   IFNULL(SR.to_count, 0) AS to_cnt ";
      $sql .= " FROM ";
      $sql .= "   m_shift_type AS ST ";

      // -- 設定能力数集計
      $sql .= "   LEFT JOIN ( ";
      $sql .= "     SELECT ";
      $sql .= "       shift_type_cd, ";
      $sql .= "       COUNT(ability_cd) AS ability_count ";
      $sql .= "     FROM ";
      $sql .= "       m_shift_ability ";
      $sql .= "     GROUP BY ";
      $sql .= "       shift_type_cd ";
      $sql .= "   ) AS AB ON ST.shift_type_cd = AB.shift_type_cd ";

      // -- 曜日タイプ別リソース数集計
      $sql .= "   LEFT JOIN ( ";
      $sql .= "     SELECT ";
      $sql .= "       shift_type_cd, ";
      $sql .= "       SUM(CASE WHEN week_type_cd = 1 THEN require_resource ELSE NULL END) AS he_count, ";
      $sql .= "       SUM(CASE WHEN week_type_cd = 2 THEN require_resource ELSE NULL END) AS do_count, ";
      $sql .= "       SUM(CASE WHEN week_type_cd = 3 THEN require_resource ELSE NULL END) AS ni_count, ";
      $sql .= "       SUM(CASE WHEN week_type_cd = 9 THEN require_resource ELSE NULL END) AS to_count ";
      $sql .= "     FROM ";
      $sql .= "       m_shift_resource ";
      $sql .= "     GROUP BY ";
      $sql .= "       shift_type_cd ";
      $sql .= "   ) AS SR ON ST.shift_type_cd = SR.shift_type_cd ";

      $sql .= " WHERE ";
      $sql .= "   1 = 1 ";

      //条件を設定
      foreach ($where as $k => $v) {
         $sql .= "   AND " . $k . " = " . $this->db->escape($v) . " ";
      }

      //LIKEを設定
      foreach ($like as $k => $v) {
         if (is_array($v)) {
            foreach ($v as $rv) {
               $sql .= "   AND " . $k . " LIKE '%" . $this->db->escapeLikeString($rv) . "%' ESCAPE '!'";
            }
         } else {
            $sql .= "   AND " . $k . " LIKE '%" . $this->db->escapeLikeString($v) . "%' ESCAPE '!'";
         }
      }

      //並び順
      $sql .= " ORDER BY ";
      $sql .= "   " . $this->condition->sort_key . " " . $this->condition->sort . " ";

      //取得数を設定
      if (is_numeric($limit) && is_numeric($offset)) {
         $sql .= " LIMIT ";
         $sql .= "   " . $this->db->escape(($offset - 1) * $limit) . ", " . $this->db->escape($limit) . " ";
      }

      return $this->db->query($sql);
   }
}
