<?php

namespace App\Models;

use App\Controllers\Staff;
use App\Entities\Data\MStaff;
use App\Entities\Screen\WorkTime\MonthlyWorkTimeCondition;
use App\Entities\Screen\WorkTime\MonthlyWorkTimeStaff;
use App\Entities\Screen\WorkTime\MonthlyWorkTimeEntity;
use App\Entities\Screen\WorkTime\MonthlyOverworkedStaffEntity;
use App\Entities\Screen\WorkTime\WeeklyPlannedWorkTime;
use App\Helpers\Shift;
use Config\SiteSettings;
use DateTime;

class MonthlyWorkTimeModel extends BaseModel
{

   /**
    * ログインユーザー
    *
    * @var MStaff
    */
   private MStaff $loginStaff;

   /**
    * 検索条件
    *
    * @var MonthlyWorkTimeCondition
    */
   private MonthlyWorkTimeCondition $condition;

   /**
    * 取得データ
    *
    * @var MonthlyWorkTimeEntity[]
    */
   private array $result = [];

   /**
    * 検索条件
    *
    * @var array
    */
   private array $key = [
      'base_ym' => null,
      'month_range' => null,
      'months_before' => null,
      'staffs' => []
   ];

   /**
    * 結果数
    *
    * @var integer
    */
   private int $count = 0;

   /**
    * コンストラクタ
    *
    */
   public function __construct(DateTime $targetMonth)
   {
      parent::__construct();

      //検索条件の初期化
      $this->condition = new MonthlyWorkTimeCondition($targetMonth);
   }

   /**
    * キーを取得する
    */
   public function getKeys()
   {
      return $this->key;
   }

   /**
    * キーをセット
    *
    * @return void
    */
   public function setKeys(array $data): void
   {
      foreach ($data as $k => $v) {
         if (array_key_exists($k, $this->key)) {
            $this->key[$k] = $v;
         }
         continue;
      }
   }

   /**
    * 検索条件を取得する
    *
    * @return MonthlyWorkTimeCondition
    */
   public function getCondition(): MonthlyWorkTimeCondition
   {
      return $this->condition;
   }

   /**
    * 検索条件をセットする
    *
    * @param array $condition
    * @return void
    */
   public function setCondition(?array $condition = []): void
   {
      // getパラメータがなければ、シフトタイプの条件をセットしない
      if (!empty($condition)) {
         // スタッフを取得
         $this->condition->setCondition($condition);
      }

      // スタッフは常に検索してセット
      $staffs = $this->getStaffs();
      $this->condition->setStaffs($staffs);
   }

   /**
    * ダッシュボード用の条件をセット
    */
   public function setHomeCondition(?array $condition = [])
   {
      // getパラメータがなければ、シフトタイプの条件をセットしない
      if (!empty($condition)) {
         // スタッフを取得
         $this->condition->setHomeCondition($condition);
      }

      // スタッフは常に検索してセット
      $staffs = $this->getStaffs();
      $this->condition->setStaffs($staffs);
   }


   /**
    * 結果配列を返す
    */
   public function getResult()
   {
      return $this->result;
   }

   /**
    * 推定勤務時間がoverworkedのデータを取得する
    */
   public function getOverworkedResult(): array
   {
      //基準年月のnカ月前～基準年月のmカ月後まで表示
      $start_date = uGetYmMinusMonths((int)$this->condition->base_ym, $this->condition->months_before);
      $end_date = uGetYmPlusMonths((int)$this->condition->base_ym, $this->condition->month_range - $this->condition->months_before - 1);

      $result = [];

      // 年月一覧を取得
      while ($start_date <= $end_date) {
         $workArray = [
            'ym' => $start_date->format('Ym'),
            'works' => []
         ];

         foreach ($this->getResult() as $staff) {

            // 現在月のデータで、overWorkedになっているデータを取得する
            // 月別勤務時間配列から、現在月データを取得
            $monthly = current(array_filter(
               $staff->monthly_work_times,
               function ($v) use ($start_date) {
                  return $v->ym === $start_date->format('Ym');
               }
            ));

            // overWorkedになっていれば
            if ($monthly && $monthly->getWillOverwork()) {
               $workArray['works'][] = [
                  'staff_no' => $staff->shift_staff_no,
                  'staff_name' => $staff->shift_staff_name,
                  'insurance' => $staff->social_insurance_flg,
                  'attendance' => $staff->attendance_staff_exist,
                  'works' => $monthly
               ];
            }
         }

         if (count($workArray['works']) > 0) {
            $result[] = $workArray;
         }

         $start_date->modify('+1 month');
      }

      return $result;
   }

   /**
    * 件数を返す
    */
   public function getCount()
   {
      return $this->count;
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
    * カレンダーのヘッダに表示する年月を取得
    */
   public function getYmList(): array
   {

      // 基準表示年月の書式が不正の時
      if (!is_numeric($this->condition->base_ym)) {
         $this->condition->base_ym = (int)date('Ym');
      }

      //基準年月のnカ月前～基準年月のmカ月後まで表示
      $start_date = uGetYmMinusMonths((int)$this->condition->base_ym, $this->condition->months_before);
      $end_date = uGetYmPlusMonths((int)$this->condition->base_ym, $this->condition->month_range - $this->condition->months_before - 1);

      $ymList = [];

      //勤務時間データを初期化する
      $current_date = clone $start_date;
      $end_date_clone = clone $end_date;
      while ($current_date <= $end_date_clone) {
         $ymList[] = clone $current_date;
         $current_date->modify('+1 month');
      }

      return $ymList;
   }

   /**
    * 対象スタッフを取得する
    *
    * @return MonthlyWorkTimeStaff[]
    */
   public function getStaffs(): array
   {
      // スタッフリストを取得
      $staffs = $this->getStaffList();

      $staffList = [];

      foreach ($staffs as $v) {
         $staff = new MonthlyWorkTimeStaff();

         $staff->shift_staff_no = $v->staff_no;
         $staff->shift_staff_name = $v->staff_name;
         $staff->attendance_staff_no = $v->attendance_staff_no;
         $staff->weekly_standard_working_time = $v->weekly_standard_working_time;

         $staffList[] = $staff->toArray();
      }

      return $staffList;
   }

   /**
    * スタッフをエンティティのリストで取得
    */
   public function getStaffEntities()
   {
      // スタッフリスト全件
      $staffs = $this->getStaffList();

      $staffList = [];

      foreach ($staffs as $v) {
         $staff = new MonthlyWorkTimeStaff();

         $staff->shift_staff_no = $v->staff_no;
         $staff->shift_staff_name = $v->staff_name;
         $staff->attendance_staff_no = $v->attendance_staff_no;
         $staff->weekly_standard_working_time = $v->weekly_standard_working_time;

         $staffList[] = $staff;
      }

      return $staffList;
   }

   /**
    * データを勤務時間配列に詰める(勤怠連携ありver)
    */
   public function fillToMonthlyWorkTimeEntity(array $apiResponse): void
   {
      $this->result = [];

      // 予定勤務時間データを取得
      $plannedWorkTime = $this->_getPlannedWorkTime();

      // 基準表示年月の書式が不正の時
      if (!is_numeric($this->condition->base_ym)) {
         $this->condition->base_ym = (int)date('Ym');
      }

      //基準年月のnカ月前～基準年月のmカ月後まで表示
      $start_date = uGetYmMinusMonths((int)$this->condition->base_ym, $this->condition->months_before);
      $end_date = uGetYmPlusMonths((int)$this->condition->base_ym, $this->condition->month_range - $this->condition->months_before - 1);

      foreach ($apiResponse as $v) {
         $mwt = new MonthlyWorkTimeEntity($start_date, $end_date);
         $mwt->setData($v);

         // 予定勤務時間配列を取得
         $planned = array_filter(
            $plannedWorkTime,
            function ($v) use ($mwt) {
               return $v->staff_no == $mwt->shift_staff_no;
            }
         );

         // $mwt->updateAssumedWorkTime();

         // 予定勤務時間データを考慮して勤務時間を上書き
         // 勤怠APIから取得した実働時間を取得
         $mwt->applyPlannedWorkTime($planned);

         $this->result[] = $mwt;
      }

      // 件数をセット
      $this->count = count($this->result);
   }

   /**
    * データを勤務時間配列に詰める（勤怠連携なしver）
    */
   public function fillToMonthlyWorkTimeEntityNoAttendance(): void
   {
      $this->result = [];

      // 予定勤務時間データを取得
      // これはスタッフで絞る
      $plannedWorkTime = $this->_getPlannedWorkTime();

      // 基準表示年月の書式が不正の時
      if (!is_numeric($this->condition->base_ym)) {
         $this->condition->base_ym = (int)date('Ym');
      }

      //基準年月のnカ月前～基準年月のmカ月後まで表示
      $start_date = uGetYmMinusMonths((int)$this->condition->base_ym, $this->condition->months_before);
      $end_date = uGetYmPlusMonths((int)$this->condition->base_ym, $this->condition->month_range - $this->condition->months_before - 1);

      // スタッフごとにDBから取得した予定勤務時間データをセットしていく
      foreach ($this->getStaffEntities() as $v) {
         // オブジェクトを初期化
         $mwt = new MonthlyWorkTimeEntity($start_date, $end_date);

         // 基本情報をセット
         $mwt->shift_staff_no = $v->shift_staff_no;
         $mwt->shift_staff_name = $v->shift_staff_name;
         // if ($mwt->shift_staff_no == 2) {
         //    var_dump($v);
         //    die;
         // }
         $mwt->weekly_standard_working_time = $v->weekly_standard_working_time;

         // 予定勤務時間配列を取得
         $planned = array_filter(
            $plannedWorkTime,
            function ($v) use ($mwt) {
               return $v->staff_no == $mwt->shift_staff_no;
            }
         );

         // 予定勤務時間データを考慮して勤務時間を上書き
         // 勤怠APIから取得した実働時間を取得
         if ($planned) {
            $mwt->applyPlannedWorkTime($planned);
         }

         $this->result[] = $mwt;
      }

      // 件数をセット
      $this->count = count($this->result);
   }

   /**
    * スタッフを取得する
    */
   public function getStaffList(): array
   {
      // 今日以降のデータで、かつ開始年月～終了年月の範囲で予定勤務時間を集計する
      $sql = "";

      $sql .= " SELECT";
      $sql .= " 	MS.*";
      $sql .= " FROM";
      $sql .= " 	m_staff AS MS";
      if ($this->condition->shift_type_cd) {
         $sql .= " 	INNER JOIN(";
         $sql .= " 		SELECT";
         $sql .= " 			staff_no";
         $sql .= " 		FROM";
         $sql .= " 			m_staff_ability";
         $sql .= " 		WHERE";
         $sql .= "			shift_type_cd = " . $this->db->escape($this->condition->shift_type_cd) . " 	";
         $sql .= " 		GROUP BY";
         $sql .= " 			staff_no";
         $sql .= " 	) AS MSA ON MSA.staff_no = MS.staff_no";
      }

      $sql .= " 		WHERE";
      $sql .= " 		   MS.disabled_flg = 0 ";

      $query = $this->db->query($sql);
      $sqlResult = $query->getResult();

      // 予定勤務時間配列
      $staffList = [];
      foreach ($sqlResult as $v) {
         $w = new MStaff();
         $w->fill($v);
         $staffList[] = $w;
      }

      return $staffList;
   }

   /**
    * シフト側DBから週別予定勤務時間データを取得する
    */
   private function _getPlannedWorkTime(): array
   {
      // 基準表示年月の書式が不正の時
      if (!is_numeric($this->condition->base_ym)) {
         $this->condition->base_ym = (int)date('Ym');
      }

      //基準年月のnカ月前～基準年月のmカ月後まで表示
      $start_date = uGetYmMinusMonths((int)$this->condition->base_ym, $this->condition->months_before);
      $end_date = uGetYmPlusMonths((int)$this->condition->base_ym, $this->condition->month_range - $this->condition->months_before - 1);

      // 今日以降の予定勤務時間を日付単位で取得する
      $sql = "";

      $sql .= " SELECT ";
      $sql .= "     BASE.staff_no, ";
      $sql .= "     DATE_FORMAT(BASE.target_date, '%Y%m') AS target_ym, ";
      $sql .= "     BASE.target_date, ";
      $sql .= "     DATE_SUB( ";
      $sql .= "         BASE.target_date, ";
      $sql .= "         INTERVAL WEEKDAY(BASE.target_date) DAY ";
      $sql .= "     ) AS week_start_date, ";

      $sql .= "     DATE_ADD( ";
      $sql .= "         BASE.target_date, ";
      $sql .= "         INTERVAL (6 - WEEKDAY(BASE.target_date)) DAY ";
      $sql .= "     ) AS week_end_date, ";

      $sql .= "     ( ";
      $sql .= "         SUM( ";
      $sql .= "             FLOOR(COALESCE(BASE.planned_working_time, 0)) * 60 ";
      $sql .= "             + ";
      $sql .= "             ROUND( ";
      $sql .= "                 (COALESCE(BASE.planned_working_time, 0) ";
      $sql .= "                  - FLOOR(COALESCE(BASE.planned_working_time, 0))) * 100 ";
      $sql .= "             ) ";
      $sql .= "         ) DIV 60 ";
      $sql .= "         + ";
      $sql .= "         MOD( ";
      $sql .= "             SUM( ";
      $sql .= "                 FLOOR(COALESCE(BASE.planned_working_time, 0)) * 60 ";
      $sql .= "                 + ";
      $sql .= "                 ROUND( ";
      $sql .= "                     (COALESCE(BASE.planned_working_time, 0) ";
      $sql .= "                      - FLOOR(COALESCE(BASE.planned_working_time, 0))) * 100 ";
      $sql .= "                 ) ";
      $sql .= "             ), 60 ";
      $sql .= "         ) / 100 ";
      $sql .= "     ) AS planned_work_time ";

      $sql .= " FROM ( ";

      $sql .= " 	SELECT ";
      $sql .= " 		TSR.staff_no, ";
      $sql .= " 		TSR.shift_type_cd, ";
      $sql .= " 		TSR.ability_cd, ";
      $sql .= " 		TSR.shift_ym, ";
      $sql .= " 		TSR.target_date, ";
      $sql .= " 		WORKTIME.planned_working_time ";
      $sql .= " 	FROM ";
      $sql .= " 		( ";
      $sql .= " 			 ";
      $sql .= " 			SELECT ";
      $sql .= " 				t_shift_resource.staff_no, ";
      $sql .= " 				t_shift_resource.shift_type_cd, ";
      $sql .= " 				t_shift_resource.ability_cd, ";
      $sql .= " 				t_shift_resource.shift_ym, ";
      $sql .= " 				t_shift_resource.target_date ";
      $sql .= " 			FROM ";
      $sql .= " 				t_shift_resource ";
      $sql .= " 				INNER JOIN (					 ";
      $sql .= " 					SELECT ";
      $sql .= " 						shift_ym, ";
      $sql .= " 						shift_type_cd, ";
      $sql .= " 						rev ";
      $sql .= " 					FROM ";
      $sql .= " 						t_shift ";
      $sql .= " 					WHERE ";
      $sql .= " 						open_flg = 1 ";
      $sql .= " 						AND shift_ym >= DATE_FORMAT(CURDATE(), '%Y%m') ";
      $sql .= " 						AND shift_ym <= " . $this->db->escape($end_date->format('Ym')) . "";
      $sql .= " 				) AS TS ON TS.shift_ym = t_shift_resource.shift_ym ";
      $sql .= " 				AND TS.shift_type_cd = t_shift_resource.shift_type_cd ";
      $sql .= " 				AND TS.rev = t_shift_resource.rev ";
      $sql .= " 				WHERE ";
      $sql .= " 				 target_date >= CURRENT_DATE ";

      if (!empty($this->condition->getStaffList())) {
         $sql .= " AND t_shift_resource.staff_no IN :staff_nos: ";
      }
      $sql .= " 			GROUP BY ";
      $sql .= " 				t_shift_resource.staff_no, ";
      $sql .= " 				t_shift_resource.shift_type_cd, ";
      $sql .= " 				t_shift_resource.ability_cd, ";
      $sql .= " 				t_shift_resource.shift_ym, ";
      $sql .= " 				t_shift_resource.target_date ";
      $sql .= " 		) AS TSR ";
      $sql .= " 		LEFT JOIN ( ";
      $sql .= " 			SELECT ";
      $sql .= " 				ABILITIES.shift_type_cd, ";
      $sql .= " 				ABILITIES.ability_cd, ";
      $sql .= " 				ABILITIES.planned_working_time ";
      $sql .= " 			FROM ";
      $sql .= " 				( ";
      $sql .= " 					SELECT ";
      $sql .= " 						MSA.shift_type_cd, ";
      $sql .= " 						MSA.ability_cd, ";
      $sql .= " 						COALESCE( ";
      $sql .= " 							( ";
      $sql .= " 								CASE ";
      $sql .= " 									 ";
      $sql .= " 									WHEN MSA.planned_working_time IS NULL THEN MST.planned_working_time ";
      $sql .= " 									ELSE MSA.planned_working_time ";
      $sql .= " 								END ";
      $sql .= " 							), ";
      $sql .= " 							0 ";
      $sql .= " 						) AS planned_working_time ";
      $sql .= " 					FROM ";
      $sql .= " 						m_shift_ability AS MSA ";
      $sql .= " 						LEFT JOIN m_shift_type AS MST ON MST.shift_type_cd = MSA.shift_type_cd ";
      $sql .= " 				) AS ABILITIES ";
      $sql .= " 		) AS WORKTIME ON WORKTIME.shift_type_cd = TSR.shift_type_cd ";
      $sql .= " 			AND WORKTIME.ability_cd = TSR.ability_cd ";

      $sql .= " ) AS BASE ";

      $sql .= " GROUP BY ";
      $sql .= "     BASE.staff_no, ";
      $sql .= "     BASE.target_date ";

      $sql .= " ORDER BY ";
      $sql .= "     BASE.staff_no, ";
      $sql .= "     BASE.target_date ";


      $staffList = $this->condition->getStaffList();

      $binds = [];

      if (!empty($staffList)) {

         // エンティティからスタッフNOのみを取得
         $staffNos = array_column(
            $this->condition->getStaffList(),
            'shift_staff_no'
         );

         $binds['staff_nos'] = $staffNos;
      }

      $query = $this->db->query($sql, $binds);

      $sqlResult = $query->getResult();

      // 予定勤務時間配列
      $plannedWorkTime = [];
      foreach ($sqlResult as $v) {

         // 週終了日(日曜)を含む月に追加
         $w = new WeeklyPlannedWorkTime();
         $w->setData((array)$v);
         $plannedWorkTime[] = $w;
      }

      return $plannedWorkTime;
   }
}
