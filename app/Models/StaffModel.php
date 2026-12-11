<?php

namespace App\Models;

use App\Entities\Data\MStaff;
use App\Entities\Data\MStaffAbility;
use App\Entities\Data\MStaffExclusion;
use App\Entities\Data\MStaffRequest;
use App\Entities\Data\MStaffRequestStatus;
use App\Entities\Data\MStaffShift;
use App\Entities\Screen\ExcludedStaff;
use App\Entities\Screen\MStaffError;
use App\Entities\Screen\StaffAbilityList;
use App\Entities\Screen\StaffShift;
use App\Models\Data\MShiftAbilityModel;
use App\Models\Data\MStaffAbilityModel;
use App\Models\Data\MShiftTypeModel;
use App\Models\Data\MStaffModel;
use App\Models\Data\MStaffRequestModel;
use App\Models\Data\MStaffRequestStatusModel;
use App\Models\Data\MStaffExclusionModel;
use App\Models\Data\MStaffShiftModel;
use App\Models\Data\TShiftResourceModel;
use App\Models\Data\TShiftStaffModel;
use DateTime;

/**
 * スタッフ情報（1件）
 */
class StaffModel extends BaseModel
{

	/**
	 * ログインユーザー
	 *
	 * @var MStaff
	 */
	private MStaff $loginStaff;

	/**
	 * スタッフDB取得モデル
	 *
	 * @var MStaffModel
	 */
	private MStaffModel $mStaffModel;

	/**
	 * スタッフ情報
	 *
	 * @var MStaff
	 */
	private MStaff $mStaff;

	/**
	 * エラー情報
	 *
	 * @var MStaffError
	 */
	private MStaffError $mStaffError;

	/**
	 * 所持能力リスト
	 *
	 * @var array
	 */
	private array $staffAbilityList = [];

	/**
	 * 希望休リスト
	 *
	 * @var array
	 */
	private array $staffHolidayList = [];

	/**
	 * 飛び石回避フラグ選択肢
	 *
	 * @var array
	 */
	private array $avoidStepstone = [
		1 => '回避する',
		0 => '回避しない'
	];

	/**
	 * 権限選択肢
	 *
	 * @var array
	 */
	private array $authLevel = [
		1 => '一般',
		9 => '管理者'
	];

	/**
	 * 1日2回勤務フラグ選択肢
	 *
	 * @var array
	 */
	private array $twiceWork = [
		0 => '1回',
		1 => '2回'
	];

	/**
	 * 一括登録用の処理
	 *
	 * @var array
	 */
	private array $holidayMonthlyList = [
		1 => '今月まで',
		2 => '来月まで',
		3 => '2ヶ月先まで'
	];

	/**
	 * バリデーションルール
	 *
	 * @var array
	 */
	private array $rule = [
		'staff_name' => [
			'label' => 'スタッフ名',
			'rules' => 'required|max_length[25]'
		],
		'staff_name_abbr' => [
			'label' => 'スタッフ名略称',
			'rules' => 'max_length[25]'
		],
		'attendance_staff_no' => [
			'label' => '勤怠スタッフ番号',
			'rules' => 'permit_empty|max_length[10]|alpha_numeric'
		],
		'avoid_stepstone_flg' => [
			'label' => '飛び石休日',
			'rules' => 'required|is_natural'
		],
		'twice_work_flg' => [
			'label' => '1日勤務数',
			'rules' => 'required|is_natural'
		],
		'auth_level' => [
			'label' => '権限',
			'rules' => 'required|is_natural'
		],
		'weekly_standard_working_time' => [
			'label' => '週基準勤務時間',
			'rules' => 'permit_empty|decimal|less_than[168]'
		],
		'login_id' => [
			'label' => 'ログインID',
			'rules' => 'max_length[20]'
		],
		'login_pw' => [
			'label' => 'パスワード',
			'rules' => 'max_length[20]'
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
		$this->mStaff = new MStaff();
		$this->mStaffError = new MStaffError();
		$this->mStaffModel = new MStaffModel();

		//ログインユーザー情報を受取
		$this->loginStaff = $loginStaff;

		//履歴用モデル
		$this->historyModel = new HistoryModel($loginStaff);
	}

	/**
	 * ログイン者自身のデータかどうか
	 *
	 * @return boolean
	 */
	public function isMySelf(): bool
	{
		return $this->mStaff->isMySelf($this->loginStaff->staff_no);
	}

	public function getErrors(): MStaffError
	{
		return $this->mStaffError;
	}

	public function getAvoidStepstone(): array
	{
		return $this->avoidStepstone;
	}

	public function getAuthLevel(): array
	{
		return $this->authLevel;
	}

	public function getTwiceWork(): array
	{
		return $this->twiceWork;
	}

	public function getHolidayMonthlyList(): array
	{
		return $this->holidayMonthlyList;
	}

	public function getStaff(): MStaff
	{
		return $this->mStaff;
	}

	/**
	 * スタッフを検索する
	 *
	 * @param integer $staffNo
	 * @return boolean
	 */
	public function doSearch(int $staffNo): bool
	{

		//スタッフを取得
		$mStaff = $this->mStaffModel->read(['staff_no' => $staffNo]);
		if (!$mStaff) {
			return false;
		}

		$this->mStaff = $mStaff;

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

		//まず固定休曜日をnullとする（全てチェックを外すとデータをセット出来ないため）
		$this->mStaff->week_holiday = null;

		foreach ($data as $k => $v) {
			//スタッフ番号はセットしない
			if ($k == 'staff_no') {
				continue;
			}

			//データをセット
			if (property_exists($this->mStaff, $k)) {
				//配列はカンマ区切り文字列でセット
				if (is_array($v)) {
					$this->mStaff->{$k} = esc(implode(",", $v));
				} else {
					$this->mStaff->{$k} = esc($v);
				}
			}
		}

		//削除フラグをセット
		$this->mStaff->disabled_flg = array_key_exists('disabled_flg', $data) ? 1 : 0;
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
		if (!$validation->run($this->mStaff->toArray())) {
			$errors = $validation->getErrors();
			$this->mStaffError->fill($errors);
			$this->message = "入力に不備があります。";
			return false;
		}

		//個別バリデーション
		$isError = false;

		if ($this->mStaff->week_workday) {
			if (
				!is_numeric($this->mStaff->week_workday)
				|| $this->mStaff->week_workday < 0
				|| $this->mStaff->week_workday > 7
			) {
				$this->mStaffError->week_workday = "週勤務日数は空欄か、1～7の整数のみ入力してください";
				$isError = true;
			}
		}


		//自身のデータの場合
		if ($this->isMySelf()) {
			//自身の権限は変更できない
			if ($this->mStaff->auth_level != $this->loginStaff->auth_level) {
				$this->mStaffError->auth_level = "自身の権限は変更できません";
				$isError = true;
			}
			//ログインIDとパスワードは必須とする
			if (!$this->mStaff->login_id || !$this->mStaff->login_pw) {
				$this->mStaffError->login_id = "自身のログインIDとパスワードは必須項目です";
				$isError = true;
			}
		}

		//ログインIDがある場合、一意性を判定する
		if ($this->mStaff->login_id) {

			//条件
			$where = [
				'login_id' => $this->mStaff->login_id
			];

			//更新時は「自分以外」という条件を付与
			if ($this->mStaff->staff_no && $this->mStaff->create_date) {
				$where['staff_no != '] = $this->mStaff->staff_no;
			}

			//ログインIDの一意性を判定
			$sameIdStaff = $this->mStaffModel->read($where);

			if ($sameIdStaff) {
				$this->mStaffError->login_id = "このIDは利用出来ません";
				$isError = true;
			}
		}

		if ($isError) {
			return false;
		}

		return true;
	}

	/**
	 * 登録処理
	 *
	 * @return void
	 */
	public function add()
	{

		$now = new DateTime();

		//週勤務日数が空欄ならnullを明記
		$this->mStaff->week_workday = is_numeric($this->mStaff->week_workday) ? $this->mStaff->week_workday : null;

		//IDとPWが空欄ならnullを明記（unique-key:nullは一意制約エラー対象外）
		if (empty(str_replace([' ', '　'], '', $this->mStaff->login_id))) {
			$this->mStaff->login_id = null;
		}
		if (empty(str_replace([' ', '　'], '', $this->mStaff->login_pw))) {
			$this->mStaff->login_pw = null;
		}

		//メタをセット
		$this->mStaff->create_date = $now->format('Y-m-d H:i:s');
		$this->mStaff->create_user = $this->loginStaff->staff_name;
		$this->mStaff->last_modify = $now->format('Y-m-d H:i:s');
		$this->mStaff->last_modify_user = $this->loginStaff->staff_name;

		//登録実行
		$result = $this->mStaffModel->add($this->mStaff);

		//成否
		if ($result) {
			//成功
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんを新規登録しました。';
		} else {
			//失敗時
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんの新規登録処理に失敗しました。';
		}

		//履歴とメッセージをセット
		$this->historyModel->add($message, $result);
		$this->message = $message;

		return $result;
	}

	/**
	 * スタッフ情報を更新する
	 *
	 * @return void
	 */
	public function edit()
	{
		$now = new DateTime();

		//週勤務日数が空欄ならnullを明記
		$this->mStaff->week_workday = is_numeric($this->mStaff->week_workday) ? $this->mStaff->week_workday : null;

		//IDとPWが空欄ならnullを明記（unique-key:nullは一意制約エラー対象外）
		if (empty(str_replace([' ', '　'], '', $this->mStaff->login_id))) {
			$this->mStaff->login_id = null;
		}
		if (empty(str_replace([' ', '　'], '', $this->mStaff->login_pw))) {
			$this->mStaff->login_pw = null;
		}

		//メタをセット
		$this->mStaff->last_modify = $now->format('Y-m-d H:i:s');
		$this->mStaff->last_modify_user = $this->loginStaff->staff_name;

		//更新実行
		$result = $this->mStaffModel->edit($this->mStaff);

		//成否
		if ($result) {
			//成功
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんを更新しました。';
		} else {
			//失敗時
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんの更新処理に失敗しました。';
		}

		//履歴とメッセージをセット
		$this->historyModel->add($message, $result);
		$this->message = $message;

		return $result;
	}

	/**
	 * スタッフ情報を無効化する
	 *
	 * @return boolean
	 */
	public function remove(): bool
	{
		//無効化確認
		if ($this->isMySelf()) {
			$this->message = '自分自身を無効化することはできません。';
			return false;
		}

		$now = new DateTime();

		//トランザクション開始
		// $this->db->transStart();

		// 削除 → 無効へと処理を変えるので、無効フラグを立てるだけに
		//m_staff_request
		// $mStaffRequestModel = new MStaffRequestModel();
		// $mStaffRequestModel->removeWhere(['staff_no' => $this->mStaff->staff_no]);

		//m_staff_ability
		// $mStaffAbilityModel = new MStaffAbilityModel();
		// $mStaffAbilityModel->removeWhere(['staff_no' => $this->mStaff->staff_no]);

		//m_staff
		//無効フラグをセット
		$this->mStaff->disabled_flg = 1;
		//メタをセット
		$this->mStaff->last_modify = $now->format('Y-m-d H:i:s');
		$this->mStaff->last_modify_user = $this->loginStaff->staff_name;

		//更新実行
		$result = $this->mStaffModel->edit($this->mStaff);

		//成否
		if ($result) {
			//成功
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんの設定を無効にしました。';
		} else {
			//失敗時
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんの設定の無効化に失敗しました。';
		}

		//履歴とメッセージをセット
		$this->historyModel->add($message, $result);
		$this->message = $message;

		return $result;
	}

	/**
	 * スタッフが無効化可能か返却する
	 *
	 * @return boolean
	 */
	public function canDeleteStaff(): bool
	{

		//対応スタッフ
		$tShiftStaffModel = new TShiftStaffModel();
		if ($tShiftStaffModel->read(['staff_no' => $this->mStaff->staff_no])) {
			return false;
		}

		//シフトリソース
		$tShiftResourceModel = new TShiftResourceModel();
		if ($tShiftResourceModel->read(['staff_no' => $this->mStaff->staff_no])) {
			return false;
		}

		return true;
	}

	/**
	 * 登録されているシフトタイプと能力をすべて取得する
	 *
	 * @return array
	 */
	public function getMasterShiftAbilityList(): array
	{

		if (!$this->mStaff) {
			return [];
		}

		$sql = "";

		$sql .= " SELECT ";
		$sql .= " 	ST.shift_type_cd, ";
		$sql .= " 	ST.shift_type_name, ";
		$sql .= " 	ST.multi_flg, ";
		$sql .= " 	ST.sort AS shift_type_sort, ";
		$sql .= " 	AB.ability_cd, ";
		$sql .= " 	AB.ability_name, ";
		$sql .= " 	AB.sort AS ability_sort, ";
		$sql .= " 	SAB.ability_pt, ";
		$sql .= " 	SAB.priority, ";
		$sql .= " 	SAB.assign_rate, ";
		$sql .= " 	SAB.min_assign_count, ";
		$sql .= " 	ST.assign_method, ";
		$sql .= " 	ARSUM.total_assign_rate ";
		$sql .= " FROM ";
		$sql .= " 	m_shift_ability AS AB ";

		//シフトタイプ
		$sql .= " 	INNER JOIN m_shift_type AS ST ON ST.shift_type_cd = AB.shift_type_cd ";

		//所持する能力を取得
		$sql .= " 	LEFT JOIN ( ";
		$sql .= " 		SELECT ";
		$sql .= " 			* ";
		$sql .= " 		FROM ";
		$sql .= " 			m_staff_ability ";
		$sql .= " 		WHERE ";
		$sql .= " 			staff_no =  " . $this->db->escape($this->mStaff->staff_no) . " ";
		$sql .= " 	) AS SAB ON SAB.shift_type_cd = AB.shift_type_cd AND SAB.ability_cd = AB.ability_cd ";

		//能力毎の割当比率の合計を取得
		$sql .= " 	LEFT JOIN ( ";
		$sql .= " 		SELECT ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			ability_cd, ";
		$sql .= " 			SUM(assign_rate) AS total_assign_rate ";
		$sql .= " 		FROM ";
		$sql .= " 			m_staff_ability ";
		$sql .= " 		GROUP BY ";
		$sql .= " 			shift_type_cd, ability_cd ";
		$sql .= " 	) AS ARSUM ON ST.shift_type_cd = ARSUM.shift_type_cd AND AB.ability_cd = ARSUM.ability_cd ";

		$sql .= " ORDER BY ";
		$sql .= " 	ST.sort ASC, AB.sort ASC ";

		$query = $this->db->query($sql);

		//2次元配列へ
		$result = [];

		foreach ($query->getResult() as $v) {

			$stc = $v->shift_type_cd;

			if (!array_key_exists($stc, $result)) {
				$result[$stc] = new StaffAbilityList();
				$result[$stc]->fill($v);
			}

			$result[$stc]->setStaffAbility($v);
		}

		return $result;
	}

	/**
	 * スタッフを所持する能力を取得する
	 *
	 * @return array
	 */
	public function getStaffAbilityList(): array
	{
		if (!$this->mStaff) {
			return [];
		}

		$sql = "";

		$sql .= " SELECT ";
		$sql .= " 	ST.shift_type_cd, ";
		$sql .= " 	ST.shift_type_name, ";
		$sql .= " 	ST.sort AS shift_type_sort, ";
		$sql .= " 	SA.ability_cd, ";
		$sql .= " 	SA.ability_name, ";
		$sql .= " 	SA.sort AS ability_sort, ";
		$sql .= " 	MS.ability_pt, ";
		$sql .= " 	MS.priority, ";
		$sql .= " 	MS.assign_rate, ";
		$sql .= " 	MS.min_assign_count, ";
		$sql .= " 	MS.create_date, ";
		$sql .= " 	MS.create_user, ";
		$sql .= " 	MS.last_modify, ";
		$sql .= " 	MS.last_modify_user, ";
		$sql .= " 	ST.assign_method ";
		$sql .= " FROM ";
		$sql .= " 	( ";
		$sql .= " 		SELECT ";
		$sql .= " 			* ";
		$sql .= " 		FROM ";
		$sql .= " 			m_staff_ability ";
		$sql .= " 		WHERE ";
		$sql .= " 			staff_no = " . $this->db->escape($this->mStaff->staff_no) . " ";
		$sql .= " 	) AS MS ";
		$sql .= " 	INNER JOIN m_shift_type AS ST ON ST.shift_type_cd = MS.shift_type_cd ";
		$sql .= " 	INNER JOIN m_shift_ability AS SA ON SA.shift_type_cd = MS.shift_type_cd AND SA.ability_cd = MS.ability_cd ";
		$sql .= " ORDER BY ";
		$sql .= " 	ST.sort ASC, SA.sort ASC ";

		$query = $this->db->query($sql);

		// シフトタイプ別の2次元配列へ変換
		$result = [];
		foreach ($query->getResult() as $v) {

			$stc = $v->shift_type_cd;

			if (!array_key_exists($stc, $result)) {
				$result[$stc] = new StaffAbilityList();
				$result[$stc]->fill($v);
			}

			$result[$stc]->setStaffAbility($v);
		}

		return $result;
	}

	/**
	 * 対象スタッフの今月以降の希望休リストを取得する
	 *
	 * @return array
	 */
	public function getStaffHolidayList(): array
	{
		if (!$this->mStaff) {
			return [];
		}

		//月初
		$now = new DateTime('first day of this month');

		//条件
		$where = [
			'staff_no' => $this->mStaff->staff_no,
			'request_date >= ' => $now->format('Y-m-d')
		];

		$query = $this->db->table('m_staff_request')->where($where)->orderBy('request_date', 'asc')->get();

		$result = [];
		foreach ($query->getResult() as $v) {
			$mStaffRequest = new MStaffRequest();
			$mStaffRequest->fill($v);
			$result[] = $mStaffRequest;
		}

		return $result;
	}

	/**
	 * 対象スタッフの今月以降の希望休無しリストを取得する
	 *
	 * @return array
	 */
	public function getStaffHolidayStatusList(): array
	{
		if (!$this->mStaff) {
			return [];
		}

		//月初
		$now = new DateTime('first day of this month');

		//条件
		$where = [
			'staff_no' => $this->mStaff->staff_no,
			'decline_ym >= ' => $now->format('Ym')
		];

		$query = $this->db->table('m_staff_request_status')->where($where)->orderBy('decline_ym', 'asc')->get();

		$result = [];
		foreach ($query->getResult() as $v) {
			$mStaffRequestStatus = new MStaffRequestStatus();
			$mStaffRequestStatus->fill($v);
			$result[] = $mStaffRequestStatus;
		}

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

		// 対象スタッフを逃がしておく(追加の場合)
		$targetStaff = $data['staff_no'];
		$mode = $data['mode'];

		// 登録対象はスタッフリストだけに絞る
		$data = json_decode($data['replace-data'], true);

		//編集対象のスタッフ以外の割当比率の合計を取得し、ポストされた割当比率との合計が100を超えていた場合はリダイレクト
		$total = array_sum(array_column($data, 'assign_rate'));
		if ($total > 100) {
			$this->message = "比率の和が100を超えています。";
			return false;
		}

		// 追加する際には対象スタッフ一件に絞る(全件リプレイスでもいいけど)
		if ($mode == "add") {
			foreach ($data as $d) {
				if ($d['staff_no'] == $targetStaff) {
					$data = [$d];
					break;
				}
			}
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

	public function deleteStaffAbility(array $data): bool
	{
		//おそらくありえないが
		if (!$this->mStaff) {
			$this->message = "対象者が存在しません。";
			return false;
		}

		//パラメータの精査
		if (
			!is_numeric($data['shift_type_cd'])
			||	!is_numeric($data['ability_cd'])
		) {
			$this->message = "入力されたデータが不正です。";
			return false;
		}

		//データセット
		$mStaffAbility = new MStaffAbility();
		$mStaffAbility->fill($data);

		$mStaffAbilityModel = new MStaffAbilityModel();
		$result = $mStaffAbilityModel->remove($mStaffAbility);

		//成否
		if ($result) {
			//成功
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんのスタッフ能力を削除しました。';
		} else {
			//失敗時
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんのスタッフ能力の削除に失敗しました。';
		}

		//履歴とメッセージをセット
		$this->historyModel->add($message, $result);
		$this->message = $message;

		return $result;
	}

	/**
	 * スタッフ希望休を1件登録
	 *
	 * @param array $data
	 * @return boolean
	 */
	public function addStaffHoliday(array $data): bool
	{
		//おそらくありえないが
		if (!$this->mStaff) {
			$this->message = "対象者が存在しません。";
			return false;
		}

		//パラメータの精査
		if (
			!is_numeric($data['staff_no'])
			||	!uCheckDate($data['request_date'])
		) {
			$this->message = "入力されたデータが不正です。";
			return false;
		}

		// 対象の日付がスタッフ希望休の登録不要月に設定されていた場合には登録失敗
		$staffDeclineList = $this->getStaffHolidayStatusList();
		foreach ($staffDeclineList as $staffDecline) {
			$ym = str_replace('-', '', substr($data['request_date'], 0, 7));
			if ($ym == $staffDecline->decline_ym) {
				$this->message = "この年月の希望休は登録不要に設定されています。";
				return false;
			}

			continue;
		}

		$requestDate = new DateTime($data['request_date']);

		$now = new DateTime();

		//データセット
		$mStaffRequest = new MStaffRequest();
		$mStaffRequest->fill($data);

		//メタをセット
		$mStaffRequest->create_date = $now->format('Y-m-d H:i:s');
		$mStaffRequest->create_user = $this->loginStaff->staff_name;
		$mStaffRequest->last_modify = $now->format('Y-m-d H:i:s');
		$mStaffRequest->last_modify_user = $this->loginStaff->staff_name;

		//データ登録処理
		$mStaffRequestModel = new MStaffRequestModel();
		$result = $mStaffRequestModel->replace($mStaffRequest);

		//成否
		if ($result) {
			//成功
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんの希望休「' . $requestDate->format('Y年m月d日') . '」を登録しました。';
		} else {
			//失敗時
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんの希望休「' . $requestDate->format('Y年m月d日') . '」の登録に失敗しました。';
		}

		//履歴とメッセージをセット
		$this->historyModel->add($message, $result);
		$this->message = $message;

		return $result;
	}

	/**
	 * 該当年月の希望休を、希望無として設定する
	 *
	 * @param array $data
	 * @return boolean
	 */
	public function declineStaffHoliday(array $data): bool
	{
		//おそらくありえないが
		if (!$this->mStaff) {
			$this->message = "対象者が存在しません。";
			return false;
		}

		//パラメータの精査
		if (
			!is_numeric($data['staff_no'])
			|| !is_numeric($data['decline_ym'])
			|| strlen($data['decline_ym']) != 6
			|| !uCheckDate(substr($data['decline_ym'], 0, 4) . '-' . substr($data['decline_ym'], 4, 2) . '-01')
		) {
			$this->message = "入力されたデータが不正です。";
			return false;
		}

		// もしも既にスタッフ希望休が存在した場合には、設定を失敗させる
		$staffRequestList = $this->getStaffHolidayList();
		foreach ($staffRequestList as $staffRequest) {
			$ym = str_replace('-', '', substr($staffRequest->request_date, 0, 7));
			if ($ym == $data['decline_ym']) {
				$this->message = "この年月の希望休は既に設定されています。";
				return false;
			}

			continue;
		}

		$requestDate = new DateTime(substr($data['decline_ym'], 0, 4) . '-' . substr($data['decline_ym'], 4, 2) . '-01');

		$now = new DateTime();

		//データセット
		$mStaffRequestStatus = new MStaffRequestStatus();
		$mStaffRequestStatus->fill($data);

		//メタをセット
		$mStaffRequestStatus->create_date = $now->format('Y-m-d H:i:s');
		$mStaffRequestStatus->create_user = $this->loginStaff->staff_name;
		$mStaffRequestStatus->last_modify = $now->format('Y-m-d H:i:s');
		$mStaffRequestStatus->last_modify_user = $this->loginStaff->staff_name;

		//データ登録処理
		$mStaffRequestStatusModel = new MStaffRequestStatusModel();
		$result = $mStaffRequestStatusModel->replace($mStaffRequestStatus);

		//成否
		if ($result) {
			//成功
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんの「' . $requestDate->format('Y年m月') . '」分希望休を登録不要で設定しました';
		} else {
			//失敗時
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんの「' . $requestDate->format('Y年m月') . '」分希望休の登録不要での設定に失敗しました。';
		}

		//履歴とメッセージをセット
		$this->historyModel->add($message, $result);
		$this->message = $message;

		return $result;
	}

	/**
	 * 曜日で複数の希望休を追加する
	 *
	 * @param array $data
	 * @return boolean
	 */
	public function addStaffHolidayWeek(array $data): bool
	{
		//おそらくありえないが
		if (!$this->mStaff) {
			$this->message = "対象者が存在しません。";
			return false;
		}

		$eWeek = eWeek();

		//パラメータの精査
		if (
			!is_numeric($data['staff_no'])
			||	!is_numeric($data['target_week'])
			||	!is_numeric($data['target_to'])
			|| !array_key_exists($data['target_week'], $eWeek)
			|| !array_key_exists($data['target_to'], $this->holidayMonthlyList)
		) {
			$this->message = "入力されたデータが不正です。";
			return false;
		}

		$targetWeek = $data['target_week'];
		$targetTo = $data['target_to'];

		//対象データを作成

		//開始日（今日）
		$from = new DateTime();
		$start = new DateTime();
		$start->modify('first day of this month');

		//終了日（いつまで定休日を作成するか）
		$to = new DateTime();
		$to->modify('last day of this month');
		$end = new DateTime();
		$end->modify('first day of this month');
		switch ($targetTo) {
			case 2:
				$tmp = new DateTime();
				$tmp->modify('+ 1 month');
				$ym = $tmp->format('Y-m');
				$to = new DateTime('last day of ' . $ym);
				$end = new DateTime('first day of ' . $ym);
				break;
			case 3:
				$tmp = new DateTime();
				$tmp->modify('+ 2 month');
				$ym = $tmp->format('Y-m');
				$to = new DateTime('last day of ' . $ym);
				$end = new DateTime('first day of ' . $ym);
				break;
			default:
				break;
		}

		// 範囲の中に、登録不要の年月が含まれていた場合には登録を失敗させる
		// 範囲の年月で6桁数値の配列を作成
		$ymList = [];
		$end->modify('+ 1 month');
		for ($i = $start; $i <= $end; $i->modify('+ 1 month')) {
			$ymList[] = $i->format('Ym');
		}

		$staffDeclineList = $this->getStaffHolidayStatusList();
		foreach ($staffDeclineList as $staffDecline) {
			if (in_array($staffDecline->decline_ym, $ymList)) {
				$this->message = "範囲内の年月に登録不要に設定された年月があります。";
				return false;
			}

			continue;
		}

		//データ登録処理
		$mStaffRequestModel = new MStaffRequestModel();

		//トランザクション開始
		$this->db->transStart();

		$now = new DateTime();

		for ($i = $from; $i <= $to; $i->modify('+ 1 day')) {
			//対象曜日だけをDBに登録する
			if ($i->format('w') == $targetWeek) {
				//データセット
				$mStaffRequest = new MStaffRequest();
				$mStaffRequest->staff_no = $this->mStaff->staff_no;
				$mStaffRequest->request_date = $i->format('Y-m-d');
				$mStaffRequest->create_date = $now->format('Y-m-d H:i:s');
				$mStaffRequest->create_user = $this->loginStaff->staff_name;
				$mStaffRequest->last_modify = $now->format('Y-m-d H:i:s');
				$mStaffRequest->last_modify_user = $this->loginStaff->staff_name;

				//DB登録
				$mStaffRequestModel->replace($mStaffRequest);
			}
		}

		//トランザクション終了
		$this->db->transComplete();

		//結果
		$result = $this->db->transStatus();

		//成否
		if ($result) {
			//成功
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんの希望休を一括登録しました。';
		} else {
			//失敗時
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんの希望休の一括登録に失敗しました。';
		}

		//履歴とメッセージをセット
		$this->historyModel->add($message, $result);
		$this->message = $message;

		return $result;
	}

	/**
	 * 希望休を1件削除する
	 *
	 * @param array $data
	 * @return boolean
	 */
	public function deleteStaffHoliday(array $data): bool
	{
		//おそらくありえないが
		if (!$this->mStaff) {
			$this->message = "対象者が存在しません。";
			return false;
		}

		//パラメータの精査
		if (
			!is_numeric($data['staff_no'])
			||	!uCheckDate($data['delete_date'])
		) {
			$this->message = "入力されたデータが不正です。";
			return false;
		}

		$deleteDate = new DateTime($data['delete_date']);

		//データ確認
		$mStaffRequestModel = new MStaffRequestModel();

		$targetData = $mStaffRequestModel->read([
			'staff_no' => $this->mStaff->staff_no,
			'request_date' => $deleteDate->format('Y-m-d')
		]);

		if (!$targetData) {
			$this->message = $deleteDate->format('Y年m月d日') . "の希望休は、既に削除されています。";
			return false;
		}

		//削除実行
		$result = $mStaffRequestModel->remove($targetData);

		//成否
		if ($result) {
			//成功
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんの希望休「' . $deleteDate->format('Y年m月d日') . '」を削除しました。';
		} else {
			//失敗時
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんの希望休「' . $deleteDate->format('Y年m月d日') . '」の削除に失敗しました。';
		}

		//履歴とメッセージをセット
		$this->historyModel->add($message, $result);
		$this->message = $message;

		return $result;
	}

	/**
	 * 希望休無年月を1件削除する
	 *
	 * @param array $data
	 * @return boolean
	 */
	public function deleteStaffHolidayDecline(array $data): bool
	{
		//おそらくありえないが
		if (!$this->mStaff) {
			$this->message = "対象者が存在しません。";
			return false;
		}

		//パラメータの精査
		if (
			!is_numeric($data['staff_no'])
			|| !is_numeric($data['delete_ym'])
			|| strlen($data['delete_ym']) != 6
			|| !uCheckDate(substr($data['delete_ym'], 0, 4) . '-' . substr($data['delete_ym'], 4, 2) . '-01')
		) {
			$this->message = "入力されたデータが不正です。";
			return false;
		}

		$deleteYm = uGetDateForYmString($data['delete_ym']);

		//データ確認
		$mStaffRequestStatusModel = new MStaffRequestStatusModel();

		$targetData = $mStaffRequestStatusModel->read([
			'staff_no' => $this->mStaff->staff_no,
			'decline_ym' => $deleteYm->format('Ym')
		]);

		if (!$targetData) {
			$this->message = $deleteYm->format('Y年m月') . "の希望休の登録対象外とされた年月データは、既に削除されています。";
			return false;
		}

		//削除実行
		$result = $mStaffRequestStatusModel->remove($targetData);

		//成否
		if ($result) {
			//成功
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんの希望休の登録不要とされた年月「' . $deleteYm->format('Y年m月') . '」を削除しました。';
		} else {
			//失敗時
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんの希望休の登録不要とされた年月「' . $deleteYm->format('Y年m月') . '」の削除に失敗しました。';
		}

		//履歴とメッセージをセット
		$this->historyModel->add($message, $result);
		$this->message = $message;

		return $result;
	}

	/**
	 * 直近の数か月間の年月を返却する
	 *
	 * @return array
	 */
	public function getCloseYearList(): array
	{
		// 6桁数値で年月を取得
		$to_month = date("Ym");
		// 3カ月後
		$limit_month = date("Ym", strtotime(date("Ymd") . " +3 month"));

		$result = [];
		// 各年月を年/月に分割してそれぞれ配列にセット
		for ($m = $to_month; $m <= $limit_month; $m = date("Ym", strtotime($m . "01 +1 month"))) {
			$result[$m] = date("Y年m月", strtotime($m . "01"));
		}

		return $result;
	}

	/**
	 * シフトタイプ一覧（担当シフトかどうかも表示）を取得
	 * （担当シフト設定画面で使用）
	 *
	 * @return array
	 */
	public function getStaffShiftList(): array
	{
		if (!$this->mStaff) {
			return [];
		}

		$sql = "";

		$sql .= " SELECT ";
		$sql .= "	MST.shift_type_cd,";
		$sql .= "	MST.shift_type_name, ";
		$sql .= "	MST.multi_flg, ";
		$sql .= "	MST.assign_method, ";
		$sql .= "	MST.sort, ";
		$sql .= " 	MSS.shift_type_cd AS on_shift ";
		$sql .= " FROM ";
		$sql .= " 	m_shift_type AS MST ";
		$sql .= " 	LEFT JOIN ( ";
		$sql .= " 		SELECT ";
		$sql .= " 			shift_type_cd ";
		$sql .= " 		FROM ";
		$sql .= " 			m_staff_shift ";
		$sql .= " 		WHERE ";
		$sql .= " 			staff_no = " . $this->db->escape($this->mStaff->staff_no) . " ";
		$sql .= " 	) AS MSS ON MSS.shift_type_cd = MST.shift_type_cd ";
		$sql .= " ORDER BY ";
		$sql .= " 	MST.sort ASC ";


		$query = $this->db->query($sql);

		$result = [];

		foreach ($query->getResult() as $v) {
			$staffShift = new StaffShift();
			$staffShift->fill($v);
			$result[$v->shift_type_cd] = $staffShift;
		}

		return $result;
	}

	/**
	 * あるスタッフの担当シフトを取得
	 * （シフト詳細画面で使用）
	 *
	 * @return array
	 */
	public function getStaffShiftListByStaffNo(): array
	{
		if (!$this->mStaff) {
			return [];
		}

		$sql = "";

		$sql .= " SELECT ";
		$sql .= "	MST.shift_type_cd,";
		$sql .= "	MST.shift_type_name, ";
		$sql .= "	MST.multi_flg, ";
		$sql .= "	MST.sort, ";
		$sql .= " 	MSS.shift_type_cd AS on_shift ";
		$sql .= " FROM ";
		$sql .= " 	( ";
		$sql .= " 	SELECT ";
		$sql .= " 		shift_type_cd ";
		$sql .= " 	FROM ";
		$sql .= " 		m_staff_shift ";
		$sql .= " 	WHERE ";
		$sql .= " 		staff_no = " . $this->db->escape($this->mStaff->staff_no) . " ";
		$sql .= " 	) AS MSS ";
		$sql .= " 	INNER JOIN ";
		$sql .= " 		m_shift_type AS MST ON MST.shift_type_cd = MSS.shift_type_cd ";
		$sql .= " ORDER BY ";
		$sql .= " 	MST.sort ASC ";


		$query = $this->db->query($sql);

		$result = [];

		foreach ($query->getResult() as $v) {
			$staffShift = new StaffShift();
			$staffShift->fill($v);
			$result[$v->shift_type_cd] = $staffShift;
		}

		return $result;
	}

	public function addStaffShift(array $data): bool
	{

		//おそらくありえないが
		if (!$this->mStaff) {
			$this->message = "対象者が存在しません。";
			return false;
		}

		$staffNo = $this->mStaff->staff_no;

		//チェックボックスで1つも選択されていない場合の考慮
		$shiftTypeCds = [];
		if (array_key_exists('shift_type_cd', $data)) {
			$shiftTypeCds = $data['shift_type_cd'];
		}

		//処理時刻
		$now = new DateTime();

		//トランザクション開始
		$this->db->transStart();

		$mStaffShiftModel = new MStaffShiftModel();

		//対象スタッフの設定を全て削除
		$mStaffShiftModel->remove($staffNo);


		//選択されたシフトがあれば追加する
		foreach ($shiftTypeCds as $v) {
			if (!is_numeric($v)) {
				continue;
			}
			$mStaffShift = new MStaffShift();
			$mStaffShift->staff_no = $staffNo;
			$mStaffShift->shift_type_cd = $v;
			$mStaffShift->create_date = $now->format('Y-m-d H:i:s');
			$mStaffShift->create_user = $this->loginStaff->staff_name;
			$mStaffShift->last_modify = $now->format('Y-m-d H:i:s');
			$mStaffShift->last_modify_user = $this->loginStaff->staff_name;

			//インサート処理
			$mStaffShiftModel->add($mStaffShift);
		}


		$this->db->transComplete();

		//結果
		$result = $this->db->transStatus();

		//成否
		if ($result) {
			//成功
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんの担当シフトを設定しました。';
		} else {
			//失敗時
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんの担当シフトの設定に失敗しました。';
		}

		//履歴とメッセージをセット
		$this->historyModel->add($message, $result);
		$this->message = $message;


		return $result;
	}

	/**
	 * 同日への割り当てを避けるスタッフ（担当シフトかどうかも表示）を取得
	 * （スタッフ相性設定画面で使用）
	 *
	 * @return array
	 */
	public function getExcludedStaffList(): array
	{
		if (!$this->mStaff) {
			return [];
		}

		$sql = "";

		$sql .= " SELECT ";
		$sql .= "	joined.staff_no AS staff_no,";
		$sql .= "	joined.staff_name AS staff_name, ";
		$sql .= "	joined.sort AS sort, ";
		$sql .= "	joining.excluded_staff AS on_staff ";
		$sql .= " FROM ";
		$sql .= "	m_staff AS joined ";
		$sql .= " 	LEFT JOIN ( ";
		$sql .= "   	SELECT ";
		$sql .= "			CASE ";
		$sql .= "				WHEN staff_no_a = " . $this->db->escape($this->mStaff->staff_no) . "THEN staff_no_b ";
		$sql .= " 				ELSE staff_no_a ";
		$sql .= " 			END AS excluded_staff ";
		$sql .= " 		FROM ";
		$sql .= "			m_staff_exclusion ";
		$sql .= " 		WHERE ";
		$sql .= "   		staff_no_a = " . $this->db->escape($this->mStaff->staff_no) . " ";
		$sql .= "			OR staff_no_b = " . $this->db->escape($this->mStaff->staff_no) . " ";
		$sql .= "	) AS joining ON joined.staff_no = joining.excluded_staff";
		$sql .= " WHERE ";
		$sql .= " 	joined.staff_no != " . $this->db->escape($this->mStaff->staff_no) . " ";
		$sql .= " 	AND joined.disabled_flg = 0 ";
		$sql .= " ORDER BY ";
		$sql .= "   joined.staff_name, ";
		$sql .= "   joined.sort ASC, joined.staff_no ASC ";

		$query = $this->db->query($sql);

		$result = [];
		foreach ($query->getResult() as $v) {
			$excludedStaff = new ExcludedStaff();
			$excludedStaff->fill($v);
			$result[$v->staff_no] = $excludedStaff;
		}

		return $result;
	}

	/**
	 * 特定スタッフに関して、同日への割り当てを避けるスタッフを取得
	 * （詳細画面で使用）
	 *
	 * @return array
	 */
	public function getExcludedStaffListByStaffNo(): array
	{
		if (!$this->mStaff) {
			return [];
		}

		$sql = "";

		$sql .= " SELECT ";
		$sql .= " 	ES.staff_no AS staff_no, ";
		$sql .= " 	MS.staff_name AS staff_name, ";
		$sql .= " 	MS.sort AS sort ";
		$sql .= " FROM( ";
		$sql .= " 	SELECT ";
		$sql .= " 		CASE ";
		$sql .= "			WHEN staff_no_a = " . $this->db->escape($this->mStaff->staff_no) . " THEN staff_no_b ";
		$sql .= " 			ELSE staff_no_a ";
		$sql .= " 		END AS staff_no ";
		$sql .= " 	FROM ";
		$sql .= " 		m_staff_exclusion ";
		$sql .= " 		WHERE ";
		$sql .= "   		staff_no_a = " . $this->db->escape($this->mStaff->staff_no) . " ";
		$sql .= "			OR staff_no_b = " . $this->db->escape($this->mStaff->staff_no) . " ";
		$sql .= " ) AS ES ";
		$sql .= " 	INNER JOIN m_staff AS MS ON ES.staff_no = MS.staff_no ";
		$sql .= " WHERE ";
		$sql .= " 	MS.disabled_flg = 0 ";
		$sql .= " ORDER BY ";
		$sql .= " 	MS.sort ASC; ";

		$query = $this->db->query($sql);

		$result = [];
		foreach ($query->getResult() as $v) {
			$excludedStaff = new ExcludedStaff();
			$excludedStaff->fill($v);
			$result[] = $excludedStaff;
		}

		return $result;
	}

	public function addAffinity(array $data): bool
	{

		//おそらくありえないが
		if (!$this->mStaff) {
			$this->message = "対象者が存在しません。";
			return false;
		}

		$staffNo = $this->mStaff->staff_no;

		//チェックボックスで1つも選択されていない場合の考慮
		$staffNums = [];
		if (array_key_exists('staff_nums', $data)) {
			$staffNums = $data['staff_nums'];
		}

		//処理時刻
		$now = new DateTime();

		//トランザクション開始
		$this->db->transStart();

		$mStaffExclusionModel = new MStaffExclusionModel();

		//対象スタッフの設定を全て削除
		$mStaffExclusionModel->remove($staffNo);


		//選択されたシフトがあれば追加する
		foreach ($staffNums as $v) {
			$mStaffExclusion = new MStaffExclusion();
			$mStaffExclusion->staff_no_a = $staffNo;
			$mStaffExclusion->staff_no_b = $v;
			$mStaffExclusion->create_date = $now->format('Y-m-d H:i:s');
			$mStaffExclusion->create_user = $this->loginStaff->staff_name;
			$mStaffExclusion->last_modify = $now->format('Y-m-d H:i:s');
			$mStaffExclusion->last_modify_user = $this->loginStaff->staff_name;

			//インサート処理
			$mStaffExclusionModel->add($mStaffExclusion);
		}


		$this->db->transComplete();

		//結果
		$result = $this->db->transStatus();

		//成否
		if ($result) {
			//成功
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんと他スタッフの相性を設定しました。';
		} else {
			//失敗時
			$message = 'スタッフ「' . $this->mStaff->staff_name . '」さんと他スタッフの相性の設定に失敗しました。';
		}

		//履歴とメッセージをセット
		$this->historyModel->add($message, $result);
		$this->message = $message;


		return $result;
	}
}
