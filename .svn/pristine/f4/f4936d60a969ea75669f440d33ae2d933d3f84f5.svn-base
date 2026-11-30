<?php

namespace App\Models;

use App\Entities\Api\ApiWorkableStaff;
use App\Entities\Data\MStaff;
use App\Entities\Data\MStaffExclusion;

use DateTime;

class ApiWorkableStaffModel extends BaseModel
{
   /**
    * ログインユーザー
    *
    * @var MStaff
    */
   private MStaff $loginStaff;

   /**
    * シフト必須キー
    *
    * @var array
    */
   private array $needKey = [
      'shift_ym' => null,
      'shift_type_cd' => null,
      'target_date' => null,
      'staff_resource' => null,
   ];

   /**
    * 表示時 - レスポンスボディ
    *
    * @var array
    */
   private array $resBody = [
      'staff_list' => null,
   ];

   public function __construct(MStaff $loginStaff)
   {
      parent::__construct();

      //ログインユーザー情報を受取
      $this->loginStaff = $loginStaff;

      //履歴用モデル
      $this->historyModel = new HistoryModel($loginStaff);
   }

   /**
    * レスポンスボディを返却する
    *
    * @return array
    */
   public function getResBody(): array
   {
      return $this->resBody;
   }

   /**
    * リソースを作成
    *
    * @param array|null $data
    * @return boolean
    */
   public function getStaffWorkable(?array $data)
   {
      // パラメーター判定
      foreach (array_keys($this->needKey) as $k) {
         if (
            !$data || !isset($data[$k])
            || (!is_numeric($data[$k]) && !is_array($data[$k]))
         ) {
            $this->message = "パラメータが不正です。";
            return false;
         }
         $this->needKey[$k] = $data[$k];
      }

      // スタッフ相性を取得
      $sql = " ";
      $sql .=   " SELECT ";
      $sql .=   " 	staff_no_a, ";
      $sql .=   " 	staff_no_b ";
      $sql .=   " FROM ";
      $sql .=   " 	m_staff_exclusion AS MSE ";
      $sql .=   " WHERE ";
      $sql .=   " 	staff_no_a IN ( ";
      $sql .=   " 		 ";
      $sql .=   " 		SELECT ";
      $sql .=   " 			DISTINCT MSA.staff_no ";
      $sql .=   " 		FROM ";
      $sql .=   " 			m_staff_ability AS MSA ";
      $sql .=   " 			INNER JOIN ( ";
      $sql .=   " 				 ";
      $sql .=   " 				SELECT ";
      $sql .=   " 					staff_no ";
      $sql .=   " 				FROM ";
      $sql .=   " 					m_staff ";
      $sql .=   " 				WHERE ";
      $sql .=   " 					disabled_flg = 0 ";
      $sql .=   " 			) AS MS ON MS.staff_no = MSA.staff_no ";
      $sql .=   " 		WHERE ";
      $sql .=   " 			shift_type_cd = " . $this->db->escape($this->needKey['shift_type_cd']) . " ";
      $sql .=   " 	) ";
      $sql .=   " 	OR staff_no_b IN ( ";
      $sql .=   " 		 ";
      $sql .=   " 		SELECT ";
      $sql .=   " 			DISTINCT MSA.staff_no ";
      $sql .=   " 		FROM ";
      $sql .=   " 			m_staff_ability AS MSA ";
      $sql .=   " 			INNER JOIN ( ";
      $sql .=   " 				 ";
      $sql .=   " 				SELECT ";
      $sql .=   " 					staff_no ";
      $sql .=   " 				FROM ";
      $sql .=   " 					m_staff ";
      $sql .=   " 				WHERE ";
      $sql .=   " 					disabled_flg = 0 ";
      $sql .=   " 			) AS MS ON MS.staff_no = MSA.staff_no ";
      $sql .=   " 		WHERE ";
      $sql .=   " 			shift_type_cd = " . $this->db->escape($this->needKey['shift_type_cd']) . " ";
      $sql .=   " 	) ";

      $query = $this->db->query($sql);



      $excludedStaffList = [];
      foreach ($query->getResult() as $v) {
         $excludedStaff = new MStaffExclusion();
         $excludedStaff->fill($v);
         $excludedStaffList[] = $excludedStaff;
      }

      $workableStaffList = [];
      foreach ($this->needKey['staff_resource'] as $staff) {
         // BaseEntityのfillを使うとtarget_date配列がオブジェクトではまってくれないので専用のコンストラクタで値を詰めなおします
         $workableStaff = new ApiWorkableStaff($staff);
         $workableStaffList[] = $workableStaff;
      }

      // 各スタッフの勤務日数を取得しておく
      $workCount = [];
      foreach ($workableStaffList as $ws) {
         // 既に存在するスタッフの場合は、何もしない
         if (isset($workCount[$ws->getStaffNo()])) {
            // 勤務可能性をセットする
            $ws->setIsOverUpperWorks($this->needKey['target_date']);
            continue;
         }

         // 存在しなかったら、現状の勤務を算出して格納する
         // 既に勤務上限に達している場合には勤務不可
         $oneDayWork = array_filter(
            $ws->getShift(),
            fn($item) =>
            $item->target_date->format('d') == $this->needKey['target_date']
         );
         $oneDayWork = array_values($oneDayWork);

         // 現在のシフトの勤務数をセット
         $workCount[$ws->getStaffNo()] = $oneDayWork[0]->getPresentWorkCount();

         // 勤務可能性をセットする
         $ws->setIsOverUpperWorks($this->needKey['target_date']);
      }

      // 相性を考慮してスタッフを除く
      foreach ($excludedStaffList as $excludeStaff) {
         foreach ($workableStaff as $staff) {
            if (
               $excludeStaff->staff_no_a == $staff->staff_no
               && $workCount[$excludeStaff->staff_no_b] > 0
            ) {
               $staff->SetCanWork(false);
            } else if (
               $excludeStaff->staff_no_b == $staff->staff_no
               && $workCount[$excludeStaff->staff_no_a] > 0
            ) {
               $staff->SetCanWork(false);
            }
         }
      }

      foreach ($workableStaffList as $staff) {
         $this->resBody['staff_list'][] = $staff->toArray();
      }

      return true;
   }
}
