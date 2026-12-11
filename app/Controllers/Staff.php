<?php

namespace App\Controllers;

use App\Entities\Data\MStaff;
use App\Models\StaffAbilityModel;
use App\Models\StaffListModel;
use App\Models\StaffModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Exception;

class Staff extends BaseLoggedin
{

	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		parent::initController($request, $response, $logger);

		//bodyIDを付与
		$this->viewModel->setBodyId(__CLASS__);
	}

	/**
	 * スタッフ一覧
	 *
	 * @return string|RedirectResponse
	 */
	public function index(): string|RedirectResponse
	{

		//タイトル
		$this->viewModel->setPageTitle('スタッフ一覧');

		$staffListModel = new StaffListModel($this->viewModel->getLoginStaff());

		$get = $this->request->getGet();
		$session = session();
		$sessionKey = 'staffListCondition:' . $this->viewModel->getLoginStaff()->staff_no;

		if (($get['clear'] ?? null) === '1') {
			$session->remove($sessionKey);
			return redirect()->to('staff');
		}

		$saved = $session->get($sessionKey) ?? [];
		$submitted = array_intersect_key($get, array_flip([
			'staff_name', 'assigned_shift_type_flg', 'sort_key', 'sort',
		]));
		if (isset($submitted['staff_name'], $submitted['sort_key'], $submitted['sort'])) {
			// 旧フォームでは未チェックの項目が送信されない。
			$submitted['assigned_shift_type_flg'] ??= '0';
		}

		$conditions = array_replace($saved, array_filter($submitted, 'is_string'));
		if (isset($get['page']) && is_string($get['page'])) {
			$conditions['page'] = $get['page'];
		} elseif ($submitted) {
			unset($conditions['page']);
		}

		$staffListModel->setCondition($conditions);
		//検索実行
		$staffListModel->doSearch();

		$pageNumber = $staffListModel->getCondition()->offset;
		unset($conditions['page']);
		if ($pageNumber > 1) {
			$conditions['page'] = $pageNumber;
		}
		if ($conditions) {
			$session->set($sessionKey, $conditions);
		} else {
			$session->remove($sessionKey);
		}

		//ビューへ
		$page = [
			'condition' => $staffListModel->getCondition(),
			'list' => $staffListModel->getList(),
			'count' => $staffListModel->getCount(),
			'pager' => $staffListModel->getPager()
		];
		$this->viewModel->setPage($page);

		return view('staff/index', ['view' => $this->viewModel]);
	}

	/**
	 * スタッフ登録
	 *
	 * @return string|RedirectResponse
	 */
	public function add(): string|RedirectResponse
	{
		//タイトル
		$this->viewModel->setPageTitle('スタッフ登録');

		//対応モデル読込
		$staffModel = new StaffModel($this->viewModel->getLoginStaff());

		$post = $this->request->getPost();

		if ($post) {

			//データセット
			$staffModel->setData($post);

			//バリデーション
			if (!$staffModel->validate()) {
				$this->viewModel->setMessage($staffModel->getMessage(), 'alert-warning');
			} else {
				//DB登録
				if ($staffModel->add()) {
					//成功

					//メッセージ
					session()->setFlashdata('message',  $staffModel->getMessage());
					session()->setFlashdata('messageLevel', 'alert-success');

					//リダイレクト
					return redirect()->to('staff');
				} else {
					//失敗
					$this->viewModel->setMessage($staffModel->getMessage(), 'alert-danger');
				}
			}
		}

		//ビューへ
		$page = [
			'inputed' => $staffModel->getStaff(),
			'errors' => $staffModel->getErrors(),
			'avoidStepstone' => $staffModel->getAvoidStepstone(),
			'authLevel' => $staffModel->getAuthLevel(),
			'twiceWork' => $staffModel->getTwiceWork(),
		];

		$this->viewModel->setPage($page);

		//戻り先
		$this->viewModel->setBackUrl('staff', 'スタッフ一覧');

		return view('staff/add', ['view' => $this->viewModel]);
	}

	/**
	 * スタッフ詳細
	 *
	 * @param integer $staffNo
	 * @return string|RedirectResponse
	 */
	public function detail(int $staffNo): string|RedirectResponse
	{

		//対応モデル読込
		$staffModel = new StaffModel($this->viewModel->getLoginStaff());

		if (!$staffModel->doSearch($staffNo)) {
			return redirect()->to('staff');
		}

		$staff = $staffModel->getStaff();

		$page = [
			'row' => $staff,
			'abilityList' => $staffModel->getStaffAbilityList(),
			'holidayList' => $staffModel->getStaffHolidayList(),
			'shiftList' => $staffModel->getStaffShiftListByStaffNo(),
			'excludedStaffList' => $staffModel->getExcludedStaffListByStaffNo(),
			'canInvalidate' => $staffModel->isMySelf()
		];

		$this->viewModel->setPage($page);

		//タイトル
		$this->viewModel->setPageTitle('スタッフ詳細', $staff->staff_name);

		//戻り先
		$this->viewModel->setBackUrl('staff', 'スタッフ一覧');

		return view('staff/detail', ['view' => $this->viewModel]);
	}

	/**
	 * スタッフ編集
	 *
	 * @param integer $staffNo
	 * @return string|RedirectResponse
	 */
	public function edit(int $staffNo): string|RedirectResponse
	{

		//対応モデル読込
		$staffModel = new StaffModel($this->viewModel->getLoginStaff());

		if (!$staffModel->doSearch($staffNo)) {
			return redirect()->to('staff');
		}

		$post = $this->request->getPost();

		if ($post) {
			//データセット
			$staffModel->setData($post);

			//バリデーション
			if (!$staffModel->validate()) {
				$this->viewModel->setMessage($staffModel->getMessage(), 'alert-warning');
			} else {
				//DB更新
				if ($staffModel->edit()) {

					//成功
					$inputedStaff = $staffModel->getStaff();

					//メッセージ
					session()->setFlashdata('message', 'スタッフ「' . $inputedStaff->staff_name . '」さんの情報を更新しました。');
					session()->setFlashdata('messageLevel', 'alert-success');

					//リダイレクト
					return redirect()->to('staff/detail/' . $inputedStaff->staff_no);
				} else {
					//失敗
					$this->viewModel->setMessage($staffModel->getMessage(), 'alert-danger');
				}
			}
		}

		$staff = $staffModel->getStaff();

		$page = [
			'row' => $staff,
			'errors' => $staffModel->getErrors(),
			'avoidStepstone' => $staffModel->getAvoidStepstone(),
			'authLevel' => $staffModel->getAuthLevel(),
			'twiceWork' => $staffModel->getTwiceWork(),
			// 'isMySelf' => $staffModel->isMySelf(),  削除を無効化に変えたので、本来の無効化更新をなくした
		];

		$this->viewModel->setPage($page);

		//タイトル
		$this->viewModel->setPageTitle('スタッフ編集', $staff->staff_name);

		//戻り先
		$this->viewModel->setBackUrl('staff', 'スタッフ一覧');

		return view('staff/edit', ['view' => $this->viewModel]);
	}

	/**
	 * スタッフを無効化する(もともとはデータ削除だったが、論理削除にとどめる)
	 *
	 * @return RedirectResponse
	 */
	public function doDelete(): RedirectResponse
	{
		$post = $this->request->getPost();

		if (!is_array($post)) {
			return redirect()->to('staff');
		}

		//対応モデル読込
		$staffModel = new StaffModel($this->viewModel->getLoginStaff());

		if (!$staffModel->doSearch($post['staff_no'])) {
			return redirect()->to('staff');
		}

		//対象スタッフ
		$staff = $staffModel->getStaff();

		//削除処理実行
		if ($staffModel->remove()) {

			//成功
			session()->setFlashdata('messageLevel', 'alert-success');
			session()->setFlashdata('message', $staffModel->getMessage());

			//一覧へ
			return redirect()->to('staff');
		}

		//失敗
		session()->setFlashdata('messageLevel', 'alert-danger');
		session()->setFlashdata('message', $staffModel->getMessage());

		//詳細へ
		return redirect()->to('staff/detail/' . $staff->staff_no);
	}

	/**
	 * スタッフ能力設定
	 *
	 * @param integer $staffNo
	 * @return string|RedirectResponse
	 */
	public function ability(int $staffNo): string|RedirectResponse
	{

		//対応モデル読込
		$staffModel = new StaffModel($this->viewModel->getLoginStaff());

		if (!$staffModel->doSearch($staffNo)) {
			return redirect()->to('staff');
		}

		$staff = $staffModel->getStaff();

		$page = [
			'row' => $staff,
			'abilityList' => $staffModel->getMasterShiftAbilityList()
		];

		$this->viewModel->setPage($page);

		//タイトル
		$this->viewModel->setPageTitle('スタッフ能力設定', $staff->staff_name);

		//戻り先
		$this->viewModel->setBackUrl('staff', 'スタッフ一覧');

		return view('staff/ability', ['view' => $this->viewModel]);
	}

	/**
	 * 希望休設定
	 *
	 * @param integer $staffNo
	 * @return string|RedirectResponse
	 */
	public function holiday(int $staffNo): string|RedirectResponse
	{
		//対応モデル読込
		$staffModel = new StaffModel($this->viewModel->getLoginStaff());

		if (!$staffModel->doSearch($staffNo)) {
			return redirect()->to('staff');
		}

		$staff = $staffModel->getStaff();

		$page = [
			'row' => $staff,
			'monthlyList' => $staffModel->getHolidayMonthlyList(),
			'closeYearList' => $staffModel->getCloseYearList(),
			'holidayList' => $staffModel->getStaffHolidayList(),
			'holidayDeclineList' => $staffModel->getStaffHolidayStatusList()

		];

		$this->viewModel->setPage($page);

		//タイトル
		$this->viewModel->setPageTitle('希望休設定', $staff->staff_name);

		//戻り先
		$this->viewModel->setBackUrl('staff', 'スタッフ一覧');

		return view('staff/holiday', ['view' => $this->viewModel]);
	}

	/**
	 * スタッフ能力の設定を行う
	 * スタッフ能力をリストで全件セットする必要が出たため、formタグからポストしていた流れを全てApiに一任するよう変更(メソッドごとApiStaffへコピー)
	 * @return RedirectResponse
	 */
	public function doAbilitySetting(): RedirectResponse
	{
		$post = $this->request->getPost();

		if (!is_array($post)) {
			return redirect()->to('staff');
		}

		//必要なキー
		$needKeys = [
			'replace-data',
			'staff_no',
			'shift_type_cd',
			'ability_cd',
			'ability_pt',
			'priority',
			'assign_rate',
			'min_assign_count'
		];

		//必要なキーがすべて揃っているか
		foreach ($needKeys as $key) {
			if (!array_key_exists($key, $post)) {
				return redirect()->to('staff');
			}
		}

		//対応モデル読込
		$staffModel = new StaffModel($this->viewModel->getLoginStaff());

		if (!$staffModel->doSearch($post['staff_no'])) {
			return redirect()->to('staff');
		}

		//対象スタッフ
		$staff = $staffModel->getStaff();

		//設定処理
		if ($staffModel->replaceStaffAbility($post)) {
			session()->setFlashdata('messageLevel', 'alert-success');
		} else {
			session()->setFlashdata('messageLevel', 'alert-danger');
		}

		//メッセージ
		session()->setFlashdata('message', $staffModel->getMessage());

		return redirect()->to('staff/ability/' . $staff->staff_no);
	}


	/**
	 * スタッフ能力の削除を行う
	 *
	 * @return RedirectResponse
	 */
	public function doAbilityDelete(): RedirectResponse
	{
		$post = $this->request->getPost();

		if (!is_array($post)) {
			return redirect()->to('staff');
		}

		//必要なキー
		$needKeys = [
			'staff_no',
			'shift_type_cd',
			'ability_cd',
		];

		//必要なキーがすべて揃っているか
		foreach ($needKeys as $key) {
			if (!array_key_exists($key, $post)) {
				return redirect()->to('staff');
			}
		}

		//対応モデル読込
		$staffModel = new StaffModel($this->viewModel->getLoginStaff());

		if (!$staffModel->doSearch($post['staff_no'])) {
			return redirect()->to('staff');
		}

		//対象スタッフ
		$staff = $staffModel->getStaff();

		//削除処理実行
		if ($staffModel->deleteStaffAbility($post)) {
			session()->setFlashdata('messageLevel', 'alert-success');
		} else {
			session()->setFlashdata('messageLevel', 'alert-danger');
		}

		//メッセージ
		session()->setFlashdata('message', $staffModel->getMessage());

		return redirect()->to('staff/ability/' . $staff->staff_no);
	}

	/**
	 * 希望休を登録する
	 *
	 * @return RedirectResponse
	 */
	public function doHolidayAdd(): RedirectResponse
	{
		$post = $this->request->getPost();

		if (!is_array($post)) {
			return redirect()->to('staff');
		}

		//必要なキー
		$needKeys = [
			'staff_no',
			'request_date'
		];

		//必要なキーがすべて揃っているか
		foreach ($needKeys as $key) {
			if (!array_key_exists($key, $post)) {
				return redirect()->to('staff');
			}
		}

		//対応モデル読込
		$staffModel = new StaffModel($this->viewModel->getLoginStaff());

		if (!$staffModel->doSearch($post['staff_no'])) {
			return redirect()->to('staff');
		}

		//対象スタッフ
		$staff = $staffModel->getStaff();

		//追加実行
		if ($staffModel->addStaffHoliday($post)) {
			session()->setFlashdata('messageLevel', 'alert-success');
		} else {
			session()->setFlashdata('messageLevel', 'alert-danger');
		}

		//メッセージ
		session()->setFlashdata('message', $staffModel->getMessage());

		return redirect()->to('staff/holiday/' . $staff->staff_no);
	}

	/**
	 * 希望無しの年月を登録する(希望無しと希望休の設定漏れを区別する)
	 *
	 * @return RedirectResponse
	 */
	public function doHolidayDecline(): RedirectResponse
	{
		$post = $this->request->getPost();

		if (!is_array($post)) {
			return redirect()->to('staff');
		}

		//必要なキー
		$needKeys = [
			'staff_no',
			'decline_ym'
		];

		//必要なキーがすべて揃っているか
		foreach ($needKeys as $key) {
			if (!array_key_exists($key, $post)) {
				return redirect()->to('staff');
			}
		}

		//対応モデル読込
		$staffModel = new StaffModel($this->viewModel->getLoginStaff());

		if (!$staffModel->doSearch($post['staff_no'])) {
			return redirect()->to('staff');
		}

		//対象スタッフ
		$staff = $staffModel->getStaff();

		//追加実行
		if ($staffModel->declineStaffHoliday($post)) {
			session()->setFlashdata('messageLevel', 'alert-success');
		} else {
			session()->setFlashdata('messageLevel', 'alert-danger');
		}

		//メッセージ
		session()->setFlashdata('message', $staffModel->getMessage());

		return redirect()->to('staff/holiday/' . $staff->staff_no);
	}

	public function doHolidayAddWeek()
	{
		$post = $this->request->getPost();

		if (!is_array($post)) {
			return redirect()->to('staff');
		}

		//必要なキー
		$needKeys = [
			'staff_no',
			'target_week',
			'target_to',
		];

		//必要なキーがすべて揃っているか
		foreach ($needKeys as $key) {
			if (!array_key_exists($key, $post)) {
				return redirect()->to('staff');
			}
		}

		//対応モデル読込
		$staffModel = new StaffModel($this->viewModel->getLoginStaff());

		if (!$staffModel->doSearch($post['staff_no'])) {
			return redirect()->to('staff');
		}

		//対象スタッフ
		$staff = $staffModel->getStaff();

		//追加実行
		if ($staffModel->addStaffHolidayWeek($post)) {
			session()->setFlashdata('messageLevel', 'alert-success');
		} else {
			session()->setFlashdata('messageLevel', 'alert-danger');
		}

		//メッセージ
		session()->setFlashdata('message', $staffModel->getMessage());

		return redirect()->to('staff/holiday/' . $staff->staff_no);
	}

	/**
	 * 希望休を削除する
	 *
	 * @return RedirectResponse
	 */
	public function doHolidayDelete(): RedirectResponse
	{
		$post = $this->request->getPost();

		if (!is_array($post)) {
			return redirect()->to('staff');
		}

		//必要なキー
		$needKeys = [
			'staff_no',
			'delete_date'
		];

		//必要なキーがすべて揃っているか
		foreach ($needKeys as $key) {
			if (!array_key_exists($key, $post)) {
				return redirect()->to('staff');
			}
		}

		//対応モデル読込
		$staffModel = new StaffModel($this->viewModel->getLoginStaff());

		if (!$staffModel->doSearch($post['staff_no'])) {
			return redirect()->to('staff');
		}

		//対象スタッフ
		$staff = $staffModel->getStaff();

		//追加実行
		if ($staffModel->deleteStaffHoliday($post)) {
			session()->setFlashdata('messageLevel', 'alert-success');
		} else {
			session()->setFlashdata('messageLevel', 'alert-danger');
		}

		//メッセージ
		session()->setFlashdata('message', $staffModel->getMessage());

		return redirect()->to('staff/holiday/' . $staff->staff_no);
	}

	/**
	 * 希望休無登録を削除する
	 *
	 * @return RedirectResponse
	 */
	public function doHolidayDeleteDecline(): RedirectResponse
	{
		$post = $this->request->getPost();

		if (!is_array($post)) {
			return redirect()->to('staff');
		}

		//必要なキー
		$needKeys = [
			'staff_no',
			'delete_ym'
		];

		//必要なキーがすべて揃っているか
		foreach ($needKeys as $key) {
			if (!array_key_exists($key, $post)) {
				return redirect()->to('staff');
			}
		}

		//対応モデル読込
		$staffModel = new StaffModel($this->viewModel->getLoginStaff());

		if (!$staffModel->doSearch($post['staff_no'])) {
			return redirect()->to('staff');
		}

		//対象スタッフ
		$staff = $staffModel->getStaff();

		//追加実行
		if ($staffModel->deleteStaffHolidayDecline($post)) {
			session()->setFlashdata('messageLevel', 'alert-success');
		} else {
			session()->setFlashdata('messageLevel', 'alert-danger');
		}

		//メッセージ
		session()->setFlashdata('message', $staffModel->getMessage());

		return redirect()->to('staff/holiday/' . $staff->staff_no);
	}

	/**
	 * 担当シフト設定
	 *
	 * @param integer $staffNo
	 * @return string|RedirectResponse
	 */
	public function shift(int $staffNo): string|RedirectResponse
	{
		//対応モデル読込
		$staffModel = new StaffModel($this->viewModel->getLoginStaff());

		if (!$staffModel->doSearch($staffNo)) {
			return redirect()->to('staff');
		}

		$staff = $staffModel->getStaff();

		//シフト一覧取得


		$page = [
			'row' => $staff,
			'shiftList' => $staffModel->getStaffShiftList()
		];
		$this->viewModel->setPage($page);

		//タイトル
		$this->viewModel->setPageTitle('担当シフト設定', $staff->staff_name);

		//戻り先
		$this->viewModel->setBackUrl('staff', 'スタッフ一覧');

		return view('staff/shift', ['view' => $this->viewModel]);
	}

	/**
	 * 担当シフトを設定する
	 *
	 * @return RedirectResponse
	 */
	public function doShiftAdd(): RedirectResponse
	{

		$post = $this->request->getPost();

		if (!is_array($post)) {
			return redirect()->to('staff');
		}

		if (
			!array_key_exists('staff_no', $post)
			|| (array_key_exists('shift_type_cd', $post) && !is_array($post['shift_type_cd']))
		) {
			return redirect()->to('staff');
		}

		//対応モデル読込
		$staffModel = new StaffModel($this->viewModel->getLoginStaff());

		if (!$staffModel->doSearch($post['staff_no'])) {
			return redirect()->to('staff');
		}

		//登録処理の実行
		$result = $staffModel->addStaffShift($post);

		//メッセージ
		session()->setFlashdata('messageLevel', ($result) ? 'alert-success' : 'alert-danger');
		session()->setFlashdata('message', $staffModel->getMessage());

		return redirect()->to('staff/shift/' . $post['staff_no']);
	}

	/**
	 * 相性設定
	 * @param integer $staffNo
	 * @return RedirectResponse
	 */
	public function affinity(int $staffNo): string|RedirectResponse
	{
		//対応モデル読込
		$staffModel = new StaffModel($this->viewModel->getLoginStaff());

		if (!$staffModel->doSearch($staffNo)) {
			return redirect()->to('staff');
		}

		$staff = $staffModel->getStaff();

		// ここで引数のスタッフに紐づけられた相性データをすべて取ってくる
		$page = [
			'row' => $staff,
			'excludedStaffList' => $staffModel->getExcludedStaffList()
		];
		$this->viewModel->setPage($page);

		//タイトル
		$this->viewModel->setPageTitle('スタッフ相性設定', $staff->staff_name);

		//戻り先
		$this->viewModel->setBackUrl('staff', 'スタッフ一覧');

		return view('staff/affinity', ['view' => $this->viewModel]);
	}

	/**
	 * スタッフ相性を登録する
	 *
	 * @return RedirectResponse
	 */
	public function doAffinityAdd(): RedirectResponse
	{

		$post = $this->request->getPost();

		if (!is_array($post)) {
			return redirect()->to('staff');
		}

		if (
			!array_key_exists('staff_no', $post)
			|| (array_key_exists('staff_nums', $post) && !is_array($post['staff_nums']))
		) {
			return redirect()->to('staff');
		}

		//対応モデル読込
		$staffModel = new StaffModel($this->viewModel->getLoginStaff());

		if (!$staffModel->doSearch($post['staff_no'])) {
			return redirect()->to('staff');
		}

		//登録処理の実行
		$result = $staffModel->addAffinity($post);

		//メッセージ
		session()->setFlashdata('messageLevel', ($result) ? 'alert-success' : 'alert-danger');
		session()->setFlashdata('message', $staffModel->getMessage());

		return redirect()->to('staff/affinity/' . $post['staff_no']);
	}
}
