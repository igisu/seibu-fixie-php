<?php

namespace App\Models;

use App\Entities\Data\MShiftAbility;
use App\Entities\Data\MShiftResource;
use App\Entities\Data\MStaffAbility;
use App\Entities\Data\MShiftType;
use App\Entities\Data\MStaff;
use App\Entities\Screen\MShiftTypeError;
use App\Entities\Screen\ShiftAbility;
use App\Entities\Screen\ShiftResource;
use App\Models\Data\MShiftAbilityModel;
use App\Models\Data\MShiftResourceModel;
use App\Models\Data\MShiftTypeModel;
use App\Models\Data\MStaffAbilityModel;
use App\Models\Data\MStaffShiftModel;
use App\Models\Data\TShiftModel;
use App\Models\Data\TShiftProductionModel;
use App\Models\Data\TShiftResourceModel;
use App\Models\Data\TShiftSettingsModel;
use App\Models\Data\TShiftStaffModel;
use DateTime;

/**
 * シフトタイプ情報（1件）
 */
class ShiftTypeModel extends BaseModel
{

   /**
    * ログインユーザー
    *
    * @var MStaff
    */
   private MStaff $loginStaff;

   /**
    * シフトタイプDB取得モデル
    *
    * @var MShiftTypeModel
    */
   private MShiftTypeModel $mShiftTypeModel;

   /**
    * シフトタイプ情報
    *
    * @var MShiftType
    */
   private MShiftType $mShiftType;

   /**
    * エラー情報
    *
    * @var MShiftTypeError
    */
   private MShiftTypeError $mShiftTypeError;

   /**
    * バリデーションルール
    *
    * @var array
    */
   private array $rule = [
      'shift_type_name' => [
         'label' => 'シフトタイプ名',
         'rules' => 'required|max_length[25]'
      ],
      'multi_flg' => [
         'label' => 'モード',
         'rules' => 'required|is_natural|max_length[1]'
      ],
      'planned_working_time' => [
         'label' => '予定勤務時間',
         'rules' => 'permit_empty|decimal|less_than[24]'
      ],
      'sort' => [
         'label' => '表示順',
         'rules' => 'max_length[3]'
      ],
   ];

   public function __construct(MStaff $loginStaff)
   {
      parent::__construct();

      //初期化
      $this->mShiftType = new MShiftType();
      $this->mShiftTypeError = new MShiftTypeError();
      $this->mShiftTypeModel = new MShiftTypeModel();

      //ログインユーザー情報を受取
      $this->loginStaff = $loginStaff;

      //履歴用モデル
      $this->historyModel = new HistoryModel($loginStaff);
   }

   public function getErrors(): MShiftTypeError
   {
      return $this->mShiftTypeError;
   }

   public function getShiftType(): MShiftType
   {
      return $this->mShiftType;
   }

   /**
    * シフトタイプを検索する
    *
    * @param integer $shiftTypeCD
    * @return boolean
    */
   public function doSearch(int $shiftTypeCD): bool
   {

      //シフトタイプを取得
      $mShiftType = $this->mShiftTypeModel->read(['shift_type_cd' => $shiftTypeCD]);
      if (!$mShiftType) {
         return false;
      }

      $this->mShiftType = $mShiftType;

      return true;
   }

   /**
    * 入力値をセットする
    *
    * @param array $data
    * @return void
    */
   public function setData(array $data): void
   {
      foreach ($data as $k => $v) {
         //シフトタイプCDはセットしない
         if ($k == 'shift_type_cd') {
            continue;
         }
         //データをセット
         if (property_exists($this->mShiftType, $k)) {
            $this->mShiftType->{$k} = esc($v);
         }
      }
   }

   /**
    * バリデーション処理
    *
    * @return void
    */
   public function validate()
   {

      //基本バリデーション
      $validation = service('validation');
      $validation->setRules($this->rule);
      if (!$validation->run($this->mShiftType->toArray())) {
         $errors = $validation->getErrors();
         $this->mShiftTypeError->fill($errors);
         $this->message = "入力に不備があります。";
         return false;
      }

      //個別バリデーション
      $isError = false;

      if ($isError) {
         return false;
      }

      return true;
   }

   /**
    * 登録処理
    *
    * @return boolean
    */
   public function add(): bool
   {

      $now = new DateTime();

      //メタをセット
      $this->mShiftType->create_date = $now->format('Y-m-d H:i:s');
      $this->mShiftType->create_user = $this->loginStaff->staff_name;
      $this->mShiftType->last_modify = $now->format('Y-m-d H:i:s');
      $this->mShiftType->last_modify_user = $this->loginStaff->staff_name;

      //登録実行
      $result = $this->mShiftTypeModel->add($this->mShiftType);

      //成否
      if ($result) {
         //成功
         $message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」を新規登録しました。";
      } else {
         //失敗時
         $message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」の新規登録処理に失敗しました。";
      }

      //履歴とメッセージをセット
      $this->historyModel->add($message, $result);
      $this->message = $message;

      return $result;
   }

   /**
    * 更新処理
    *
    * @return boolean
    */
   public function edit(): bool
   {

      $now = new DateTime();

      //メタをセット
      $this->mShiftType->last_modify = $now->format('Y-m-d H:i:s');
      $this->mShiftType->last_modify_user = $this->loginStaff->staff_name;

      //更新実行
      $result = $this->mShiftTypeModel->edit($this->mShiftType);

      //成否
      if ($result) {
         //成功
         $message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」を更新しました。";
      } else {
         //失敗時
         $message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」の更新処理に失敗しました。";
      }

      //履歴とメッセージをセット
      $this->historyModel->add($message, $result);
      $this->message = $message;

      return $result;
   }

   /**
    * モードチェンジを許可するかどうか
    *
    * @return boolean
    */
   public function isModeChange(): bool
   {
      // シングルの場合は許可
      if ($this->mShiftType->multi_flg != 1) {
         return true;
      }

      // マルチの場合は、スタッフ能力が2つ以上登録されていれば許可しない
      $sql = "";

      $sql .= " SELECT ";
      $sql .= " 	staff_no, ";
      $sql .= " 	COUNT(ability_cd) AS cnt ";
      $sql .= " FROM ";
      $sql .= " 	m_staff_ability ";
      $sql .= " WHERE ";
      $sql .= " 	shift_type_cd = " . $this->db->escape($this->mShiftType->shift_type_cd) . " ";
      $sql .= " GROUP BY ";
      $sql .= " 	staff_no ";

      $query = $this->db->query($sql);

      foreach ($query->getResult() as $v) {
         if ($v->cnt > 1) {
            return false;
         }
      }

      return true;
   }

   /**
    * 削除処理
    * - 関連する全てのマスタを削除する
    * - 関連する全てのトランザクションを削除する（過去分含め全てのデータが対象）
    *
    * @return boolean
    */
   public function remove(): bool
   {
      $where = [
         'shift_type_cd' => $this->mShiftType->shift_type_cd
      ];

      //トランザクション開始
      $this->db->transStart();

      //マスタ系を削除

      // m_shift_type
      $this->mShiftTypeModel->remove($this->mShiftType);

      // m_shift_resource
      $mShiftResourceModel = new MShiftResourceModel();
      $mShiftResourceModel->removeWhere($where);

      // m_staff_ability
      $mStaffAbilityModel = new MStaffAbilityModel();
      $mStaffAbilityModel->removeWhere($where);

      // m_shift_ability
      $mShiftAbilityModel = new MShiftAbilityModel();
      $mShiftAbilityModel->removeWhere($where);

      // m_staff_shift
      $mStaffShiftModel = new MStaffShiftModel();
      $mStaffShiftModel->removeWhere($where);

      //トランザクション系も削除

      // t_shift
      $tShiftModel = new TShiftModel();
      $tShiftModel->removeWhere($where);

      // t_shift_production
      $tShiftProductionModel = new TShiftProductionModel();
      $tShiftProductionModel->removeWhere($where);

      // t_shift_resource
      $tShiftResourceModel = new TShiftResourceModel();
      $tShiftResourceModel->removeWhere($where);

      // t_shift_settings
      $tShiftSettingsModel = new TShiftSettingsModel();
      $tShiftSettingsModel->removeWhere($where);

      // t_shift_staff
      $tShiftStaffModel = new TShiftStaffModel();
      $tShiftStaffModel->removeWhere($where);

      //トランザクション終了
      $this->db->transComplete();

      $result = $this->db->transStatus();

      //成否
      if ($result) {
         //成功
         $message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」および関連する全てのデータを削除しました。";
      } else {
         //失敗時
         $message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」および関連する全てのデータの削除に失敗しました。";
      }

      //履歴とメッセージをセット
      $this->historyModel->add($message, $result);
      $this->message = $message;

      return $result;
   }

   /**
    * シフトタイプが所持するリソースを取得する
    *
    * @return array
    */
   public function getShiftResourceList(): array
   {
      if (!$this->mShiftType) {
         return [];
      }

      $sql = "";

      $sql .= " SELECT ";
      $sql .= " 	SA.shift_type_cd, ";
      $sql .= " 	SA.ability_cd, ";
      $sql .= " 	SA.ability_name, ";
      $sql .= " 	SA.sort, ";
      $sql .= " 	IFNULL(SR.he_cnt, 0) AS he_cnt, ";
      $sql .= " 	IFNULL(SR.do_cnt, 0) AS do_cnt, ";
      $sql .= " 	IFNULL(SR.ni_cnt, 0) AS ni_cnt, ";
      $sql .= " 	IFNULL(SR.to_cnt, 0) AS to_cnt ";
      $sql .= " FROM ";
      $sql .= " 	m_shift_ability AS SA ";
      $sql .= " 	LEFT JOIN ( ";
      $sql .= "     SELECT ";
      $sql .= "       ability_cd, ";
      $sql .= "       SUM(CASE WHEN week_type_cd = 1 THEN require_resource ELSE NULL END) AS he_cnt, ";
      $sql .= "       SUM(CASE WHEN week_type_cd = 2 THEN require_resource ELSE NULL END) AS do_cnt, ";
      $sql .= "       SUM(CASE WHEN week_type_cd = 3 THEN require_resource ELSE NULL END) AS ni_cnt, ";
      $sql .= "       SUM(CASE WHEN week_type_cd = 9 THEN require_resource ELSE NULL END) AS to_cnt ";
      $sql .= "     FROM ";
      $sql .= "       m_shift_resource ";
      $sql .= "     WHERE ";
      $sql .= " 		shift_type_cd = " . $this->db->escape($this->mShiftType->shift_type_cd) . " ";
      $sql .= "     GROUP BY ";
      $sql .= "       ability_cd ";
      $sql .= "   ) AS SR ON SR.ability_cd = SA.ability_cd ";
      $sql .= " WHERE ";
      $sql .= " 	SA.shift_type_cd = " . $this->db->escape($this->mShiftType->shift_type_cd) . " ";
      $sql .= " ORDER BY ";
      $sql .= " 	SA.sort ASC ";

      $query = $this->db->query($sql);

      $result = [];
      foreach ($query->getResult() as $v) {
         $shiftResource = new ShiftResource();
         $shiftResource->fill($v);

         $result[] = $shiftResource;
      }

      return $result;
   }

   /**
    * シフトタイプが所持する能力を取得する
    *
    * @return array
    */
   public function getShiftAbilityList(): array
   {
      $mShiftAbilityModel = new MShiftAbilityModel();
      $list = $mShiftAbilityModel->list(['shift_type_cd' => $this->mShiftType->shift_type_cd]);

      $result = [];
      foreach ($list as $v) {

         $shiftAbility = new ShiftAbility();
         $shiftAbility->fill($v);
         $shiftAbility->can_delete = $this->canDeleteAbility($v->ability_cd);

         $result[] = $shiftAbility;
      }

      return $result;
   }

   /**
    * シフト能力登録処理
    *
    * @param array $data
    * @return boolean
    */
   public function addShiftAbility(array $data): bool
   {
      if (!$this->mShiftType) {
         $this->message = "対象シフトタイプが存在しません。";
         return false;
      }

      if (
         !is_numeric($data['shift_type_cd'])
         || empty($data['ability_name'])
      ) {
         $this->message = "入力されたデータが不正です。";
         return false;
      }

      $now = new DateTime();

      //データセット
      $mShiftAbility = new MShiftAbility();
      $mShiftAbility->fill($data);

      //メタをセット
      $mShiftAbility->create_date = $now->format('Y-m-d H:i:s');
      $mShiftAbility->create_user = $this->loginStaff->staff_name;
      $mShiftAbility->last_modify = $now->format('Y-m-d H:i:s');
      $mShiftAbility->last_modify_user = $this->loginStaff->staff_name;

      //データ登録処理
      $mShiftAbilityModel = new MShiftAbilityModel();
      $result = $mShiftAbilityModel->add($mShiftAbility);

      //成否
      if ($result) {
         //成功
         $message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」の能力「" . $mShiftAbility->ability_name . "」を新規登録しました。";
      } else {
         //失敗時
         $message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」の能力の新規登録処理に失敗しました。";
      }

      //履歴とメッセージをセット
      $this->historyModel->add($message, $result);
      $this->message = $message;

      return $result;
   }

   /**
    * シフト能力更新処理
    *
    * @param array $data
    * @return boolean
    */
   public function editShiftAbility(array $data): bool
   {
      if (!$this->mShiftType) {
         $this->message = "対象シフトタイプが存在しません。";
         return false;
      }

      if (
         !is_numeric($data['shift_type_cd'])
         || !is_numeric($data['ability_cd'])
         || empty($data['ability_name'])
      ) {
         $this->message = "入力されたデータが不正です。";
         return false;
      }

      $now = new DateTime();

      //シフト能力を取得
      $mShiftAbilityModel = new MShiftAbilityModel();
      $mShiftAbility = $mShiftAbilityModel->read([
         'shift_type_cd' => $data['shift_type_cd'],
         'ability_cd' => $data['ability_cd']
      ]);

      //対象能力がない
      if (!$mShiftAbility) {
         $this->message = "選択された能力は削除された可能性があります。";
         return false;
      }

      $mShiftAbility->fill($data);

      //メタをセット
      $mShiftAbility->last_modify = $now->format('Y-m-d H:i:s');
      $mShiftAbility->last_modify_user = $this->loginStaff->staff_name;

      //データ更新処理
      $result = $mShiftAbilityModel->edit($mShiftAbility);

      //成否
      if ($result) {
         //成功
         $message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」の能力「" . $mShiftAbility->ability_name . "」を更新しました。";
      } else {
         //失敗時
         $message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」の能力の更新処理に失敗しました。";
      }

      //履歴とメッセージをセット
      $this->historyModel->add($message, $result);
      $this->message = $message;

      return $result;
   }

   /**
    * シフト能力削除処理
    *
    * @param array $data
    * @return boolean
    */
   public function deleteShiftAbility(array $data): bool
   {
      if (!$this->mShiftType) {
         $this->message = "対象シフトタイプが存在しません。";
         return false;
      }

      if (
         !is_numeric($data['shift_type_cd'])
         || !is_numeric($data['ability_cd'])
      ) {
         $this->message = "入力されたデータが不正です。";
         return false;
      }

      //条件
      $where = [
         'shift_type_cd' => $data['shift_type_cd'],
         'ability_cd' => $data['ability_cd'],
      ];

      //トランザクション開始
      $this->db->transStart();

      // m_shift_resource
      $resuorceModel = new MShiftResourceModel();
      $resuorceModel->removeWhere($where);

      // m_staff_ability
      $staffAbilityModel = new MStaffAbilityModel();
      $staffAbilityModel->removeWhere($where);

      // m_shift_ability
      $shiftAbilityModel = new MShiftAbilityModel();
      $shiftAbilityModel->removeWhere($where);

      //トランザクション終了
      $this->db->transComplete();

      $result = $this->db->transStatus();

      //成否
      if ($result) {
         //成功
         $message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」の能力を削除しました。";
      } else {
         //失敗時
         $message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」の能力の削除に失敗しました。";
      }

      //履歴とメッセージをセット
      $this->historyModel->add($message, $result);
      $this->message = $message;

      return $result;
   }


   /**
    * スタッフ能力を設定（追加・編集）する
    *
    * @param array $data
    * @return boolean
    */
   public function replaceStaffAbility(array $data): bool
   {

      $needKey = [
         'staff_no' => null,
         'shift_type_cd' => null,
         'ability_cd' => null,
      ];

      /**
       * DB処理
       */
      $now = new DateTime();

      // メタ情報
      $ymd = $now->format('Y-m-d H:i:s');
      $user = $this->loginStaff->staff_name;

      //初期化
      $mShiftTypeModel = new MShiftTypeModel();
      $mShiftAbilityModel = new MShiftAbilityModel();

      // 登録対象はスタッフリストだけに絞る
      $data = $data = json_decode($data['replace-data'], true);

      //編集対象のスタッフ以外の割当比率の合計を取得し、ポストされた割当比率との合計が100を超えていた場合はリダイレクト
      $total = array_sum(array_column($data, 'assign_rate'));
      if ($total > 100) {
         $this->message = "比率の和が100を超えています。";
         return false;
      }

      // トランザクション開始
      $this->db->transStart();

      // パラメーター判定
      foreach ($data as $d) {
         if (!$d || !is_array($d)) {

            $this->message = "パラメータが不正です。";
            return false;
         }

         //割当比率が範囲外か、1の桁が0ではない
         if ($d['assign_rate'] < 0 || $d['assign_rate'] > 100 || $d['assign_rate'] % 10 != 0) {
            $this->message = "比率の数値が不正です。";
            return false;
         }

         //最小割当回数が範囲外
         if ($d['min_assign_count'] < 0 || $d['min_assign_count'] > 99) {
            $this->message = "数値の表記が不正です。";
            return false;
         }

         foreach (array_keys($needKey) as $k) {
            if (
               !isset($d[$k]) || !is_numeric($d[$k])
            ) {
               $this->message = "パラメータが不正です。";
               return false;
            }

            $needKey[$k] = $d[$k];
         }

         //シフトタイプを取得
         $mShiftType = $mShiftTypeModel->read(['shift_type_cd' => $d['shift_type_cd']]);
         if (!$mShiftType) {
            $this->message = "対象のシフトタイプは削除された可能性があります。";
            return false;
         }

         //値が相応しくない場合は、初期値をセット
         $d['ability_pt'] = is_numeric($d['ability_pt']) ? $d['ability_pt'] : 100;
         $d['priority'] = is_numeric($d['priority']) ? $d['priority'] : 1;
         $d['assign_rate'] = is_numeric($d['assign_rate']) ? $d['assign_rate'] : 0;
         $d['min_assign_count'] = is_numeric($d['min_assign_count']) ? $d['min_assign_count'] : 0;

         //シフト能力を取得
         $mShiftAbility = $mShiftAbilityModel->read([
            'shift_type_cd' => $d['shift_type_cd'],
            'ability_cd' => $d['ability_cd'],
         ]);

         //対象の能力が存在することを確認
         if (!$mShiftAbility) {
            $this->message = "選択された能力は削除された可能性があります。";
            return false;
         }

         //スタッフ能力を取得
         $mStaffAbilityModel = new MStaffAbilityModel();
         $mStaffAbility = $mStaffAbilityModel->read([
            'shift_type_cd' => $d['shift_type_cd'],
            'ability_cd' => $d['ability_cd'],
            'staff_no' => $d['staff_no'],
         ]);

         $now = new DateTime();

         //登録か更新の判断（レコードが存在するかどうか）
         if (!$mStaffAbility) {
            //新規
            //データを作成
            $mStaffAbility = new MStaffAbility();

            //一旦セットして
            $mStaffAbility->fill($d);

            //メタをセット
            $mStaffAbility->create_date = $now->format('Y-m-d H:i:s');
            $mStaffAbility->create_user = $this->loginStaff->staff_name;
            $mStaffAbility->last_modify = $now->format('Y-m-d H:i:s');
            $mStaffAbility->last_modify_user = $this->loginStaff->staff_name;
         } else {
            //編集
            //セットして
            $mStaffAbility->fill($d);

            //メタをセット
            $mStaffAbility->last_modify = $now->format('Y-m-d H:i:s');
            $mStaffAbility->last_modify_user = $this->loginStaff->staff_name;
         }

         //処理実行
         $result = $mStaffAbilityModel->replace($mStaffAbility);
      }

      // トランザクション終了
      $this->db->transComplete();

      $result = $this->db->transStatus();

      //成否
      if ($result) {
         //成功
         $message = 'シフトタイプ「' . $mShiftType->shift_type_name . '」、能力「' . $mShiftAbility->ability_name . '」のスタッフ能力を設定しました。';
      } else {
         //失敗時
         $message = 'シフトタイプ「' . $mShiftType->shift_type_name . '」、能力「' . $mShiftAbility->ability_name . '」のスタッフ能力設定に失敗しました。';
      }

      //履歴とメッセージをセット
      $this->historyModel->add($message, $result);
      $this->message = $message;

      return $result;
   }

   /**
    * シフトリソース登録・更新処理
    *
    * @param array $data
    * @return boolean
    */
   public function replaceShiftResource(array $data): bool
   {
      if (!$this->mShiftType) {
         $this->message = "対象シフトタイプが存在しません。";
         return false;
      }

      if (
         !is_numeric($data['shift_type_cd'])
         || !is_numeric($data['ability_cd'])
         || !is_array($data['week_type'])
      ) {
         $this->message = "入力されたデータが不正です。";
         return false;
      }

      $now = new DateTime();

      $resource = [];
      $eWeekType = eWeekType();

      //曜日タイプごとにデータを作成
      foreach ($data['week_type'] as $k => $v) {

         //キーは曜日タイプCD
         if (!is_numeric($k) && !array_key_exists($k, $eWeekType)) {
            $this->message = "入力されたデータが不正です。";
            return false;
         }

         //対象リソースが存在するか
         $mShiftResourceModel = new MShiftResourceModel();
         $mShiftResource = $mShiftResourceModel->read([
            'shift_type_cd' => $data['shift_type_cd'],
            'ability_cd' => $data['ability_cd'],
            'week_type_cd' => $k,
         ]);

         //登録か更新の判断（レコードが存在するかどうか）
         if (!$mShiftResource) {

            //新規
            $mShiftResource = new MShiftResource();
            $mShiftResource->fill($data);
            $mShiftResource->week_type_cd = $k;
            $mShiftResource->sort = $k;

            //メタをセット
            $mShiftResource->create_date = $now->format('Y-m-d H:i:s');
            $mShiftResource->create_user = $this->loginStaff->staff_name;
            $mShiftResource->last_modify = $now->format('Y-m-d H:i:s');
            $mShiftResource->last_modify_user = $this->loginStaff->staff_name;
         } else {

            //編集
            $mShiftResource->fill($data);

            //メタをセット
            $mShiftResource->last_modify = $now->format('Y-m-d H:i:s');
            $mShiftResource->last_modify_user = $this->loginStaff->staff_name;
         }

         //必要人数とPTをセット
         $cnt = is_numeric($v) ? $v : 0;
         $mShiftResource->require_resource = $cnt;
         $mShiftResource->require_ability_pt = $cnt * 100;

         $resource[] = $mShiftResource;
      }

      //トランザクション開始
      $this->db->transStart();

      foreach ($resource as $v) {
         //処理実行
         $mShiftResourceModel->replace($v);
      }

      //トランザクション終了
      $this->db->transComplete();

      $result = $this->db->transStatus();

      //成否
      if ($result) {
         //成功
         $message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」のリソースを設定しました。";
      } else {
         //失敗時
         $message = "シフトタイプ「" . $this->mShiftType->shift_type_name . "」のリソース設定に失敗しました。";
      }

      //履歴とメッセージをセット
      $this->historyModel->add($message, $result);
      $this->message = $message;

      return $result;
   }

   /**
    * シフトタイプが削除可能か返却する
    *
    * @return boolean
    */
   public function canDeleteShiftType()
   {
      //シフト
      $tShiftModel = new TShiftModel();
      if ($tShiftModel->read(['shift_type_cd' => $this->mShiftType->shift_type_cd])) {
         return false;
      }

      return true;
   }

   /**
    * シフトタイプ能力が削除可能か返却する
    *
    * @param integer $abilityCD
    * @return boolean
    */
   public function canDeleteAbility(int $abilityCD)
   {
      $where = [
         'shift_type_cd' => $this->mShiftType->shift_type_cd,
         'ability_cd' => $abilityCD
      ];

      //シフト設定
      $settingModel = new TShiftSettingsModel();
      if ($settingModel->read($where)) {
         return false;
      }

      //対応スタッフ
      $shiftStaffModel = new TShiftStaffModel();
      if ($shiftStaffModel->read($where)) {
         return false;
      }

      //シフトリソース
      $shiftResourceModel = new TShiftResourceModel();
      if ($shiftResourceModel->read($where)) {
         return false;
      }

      return true;
   }
}
