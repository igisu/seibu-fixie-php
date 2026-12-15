<?php

namespace App\Controllers;

use App\Models\ShiftDetailModel;
use App\Models\ShiftDetailPrintModel;
use App\Models\ShiftAbilityPrintModel;
use App\Models\ShiftListModel;
use App\Models\ShiftModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use DateTime;
use Psr\Log\LoggerInterface;

class Shift extends BaseLoggedin
{
	private ShiftModel $shiftModel;

	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		parent::initController($request, $response, $logger);

		// モデル読込
		$this->shiftModel = new ShiftModel();

		// bodyのID名をクラス名で設定
		$this->viewModel->setBodyId(__CLASS__);
	}

	/**
	 * シフト表一覧
	 *
	 * @return string
	 */
	public function index(?int $year = null): string
	{

		$shiftListModel = new ShiftListModel($this->viewModel->getLoginStaff());
		$shiftListModel->setyear($year);

		$page = [
			'yearLink' => $shiftListModel->getYearLink(),
			'shiftList' => $shiftListModel->getShiftList()
		];

		$this->viewModel->setPage($page);

		// タイトル
		$this->viewModel->setPageTitle('シフト表一覧', $shiftListModel->getYear() . '年');

		return view('shift/index', ['view' => $this->viewModel]);
	}

	/**
	 * シフト表登録
	 *
	 * @return string
	 */
	public function add(?int $type = null): string
	{
		// タイトル
		$this->viewModel->setPageTitle('シフト表登録');

		$page = [
			'type' => $type,
			'shiftTypeList' => $this->shiftModel->getShiftTypeList(),
			'pythonApiUrl' => $this->siteSettings->getPythonApiUrl(),
			'attendanceApiUrl' => $this->siteSettings->getWorkTimeBaseURL()
		];

		$this->viewModel->setPage($page);

		// 戻り先
		$this->viewModel->setBackUrl('shift', "シフト表一覧");

		return view('shift/add', ['view' => $this->viewModel]);
	}

	/**
	 * シフト編集
	 *
	 * @param integer $ym
	 * @param integer $type
	 * @param integer $rev
	 * @return string|RedirectResponse
	 */
	public function edit(int $ym, int $type, int $rev): string|RedirectResponse
	{
		// タイトル
		$this->viewModel->setPageTitle('シフト編集');

		if (!$ym || !$type || !$rev) {
			return redirect()->to('shift');
		}

		// シフトがあるか
		$shift = $this->shiftModel->getShift($ym, $type, $rev);

		if (!$shift) {
			return redirect()->to('shift');
		}

		$page = [
			'ym' => $ym,
			'type' => $type,
			'rev' => $rev,
			'shiftType' => $this->shiftModel->getShiftType($type),
			'isOpen' => $shift->isOpen(),
			'pythonApiUrl' => $this->siteSettings->getPythonApiUrl()
		];

		$this->viewModel->setPage($page);

		// 戻り先
		$this->viewModel->setBackUrl('shift/' . $shift->getShiftYear(), "シフト表一覧");

		return view('shift/edit', ['view' => $this->viewModel]);
	}

	/**
	 * シフト詳細
	 *
	 * @param integer $ym
	 * @param integer $type
	 * @param integer $rev
	 * @return string|RedirectResponse
	 */
	public function detail(int $ym, int $type, int $rev): string|RedirectResponse
	{
		//モデル読込
		$shiftDetailModel = new ShiftDetailModel($ym, $type, $rev);

		if (!$shiftDetailModel->hasShift()) {
			session()->setFlashdata('message', '対象のシフトデータが存在しません。');
			session()->setFlashdata('messageLevel', 'alert-warning');
			return redirect()->to('shift');
		}

		$header = $shiftDetailModel->getHeader();

		$page = [
			'header' => $header,
			'isOpen' => $header->isOpen(),
			'calendar' => $shiftDetailModel->getCalendar(),
			'shiftList' => $shiftDetailModel->getShiftList(),
			'abilityStaffCount' => $shiftDetailModel->getAbilityStaffCount(),
			'revList' => $shiftDetailModel->getRevList(),
			'myShiftRate' => $shiftDetailModel->getMyShiftRate(),
			'isApiError' => $shiftDetailModel->getIsApiError()
		];

		$this->viewModel->setPage($page);

		// タイトル
		$this->viewModel->setPageTitle('シフト詳細');

		//戻り
		$this->viewModel->setBackUrl('shift/' . $header->getShiftYear(), "シフト表一覧");

		return view('shift/detail', ['view' => $this->viewModel]);
	}

	/**
	 * シフト印刷（スタッフ別）
	 *
	 * @param integer $ym 年月
	 * @param integer $type 業務グループ
	 * @param integer $rev リビジョン
	 * @return string|RedirectResponse ビュー||リダイレクト
	 */
	public function print(int $ym, int $type, int $rev): string|RedirectResponse
	{
		// モデル読込
		$shiftDetailPrintModel = new ShiftDetailPrintModel($ym, $type, $rev);

		// シフトが存在するか
		if (!$shiftDetailPrintModel->hasShift()) {
			session()->setFlashdata('message', '対象のシフトデータが存在しません。');
			session()->setFlashdata('messageLevel', 'alert-warning');
			return redirect()->to('shift');
		}

		// ビューへ渡す
		$page = [
			'header' => $shiftDetailPrintModel->getHeader(),
			'calendar' => $shiftDetailPrintModel->getCalendar(),
			'abilityList' => $shiftDetailPrintModel->getAbilityList(),
			'staffList' => $shiftDetailPrintModel->getStaffList(),
		];

		// ビューへセット
		$this->viewModel->setPage($page);

		return view('shift/print', ['view' => $this->viewModel]);
	}

	/**
	 * 全シフト印刷
	 *
	 * @param integer $ym 年月
	 * @param integer $type 業務グループ
	 * @param integer $rev リビジョン
	 * @return string|RedirectResponse ビュー||リダイレクト
	 */
	public function printAll(int $ym, int $type, int $rev): string|RedirectResponse
	{

		//モデル読込
		$shiftDetailModel = new ShiftDetailModel($ym, $type, $rev, true);

		//シフトが存在するか
		if (!$shiftDetailModel->hasShift()) {
			session()->setFlashdata('message', '対象のシフトデータが存在しません。');
			session()->setFlashdata('messageLevel', 'alert-warning');
			return redirect()->to('shift');
		}

		// ビューへ渡す
		$page = [
			'header' => $shiftDetailModel->getHeader(),
			'calendar' => $shiftDetailModel->getCalendar(),
			'shiftList' => $shiftDetailModel->getShiftList(),
			'abilityStaffCount' => $shiftDetailModel->getAbilityStaffCount(),
		];

		$this->viewModel->setPage($page);

		return view('shift/printall', ['view' => $this->viewModel]);
	}

	/**
	 * シフト印刷 (業務別)
	 *
	 * @param integer $ym 年月
	 * @param integer $type 業務グループ
	 * @param integer $rev リビジョン
	 * @return string|RedirectResponse ビュー||リダイレクト
	 */
	public function printAbility(int $ym, int $type, int $rev): string|RedirectResponse
	{

		//モデル読込
		$shiftDetailModel = new ShiftAbilityPrintModel($ym, $type, $rev);

		//シフトが存在するか
		if (!$shiftDetailModel->hasShift()) {
			session()->setFlashdata('message', '対象のシフトデータが存在しません。');
			session()->setFlashdata('messageLevel', 'alert-warning');
			return redirect()->to('shift');
		}

		// ビューへ渡す
		$page = [
			'header' => $shiftDetailModel->getHeader(),
			'calendar' => $shiftDetailModel->getCalendar(),
			'staffAbilityShift' => $shiftDetailModel->getShiftList(),
			'abilityStaffCount' => $shiftDetailModel->getAbilityStaffCount(),
		];

		$this->viewModel->setPage($page);

		return view('shift/printability', ['view' => $this->viewModel]);
	}

	/**
	 * シフトを論理削除する
	 *
	 * @return RedirectResponse
	 */
	public function doDelete(): RedirectResponse
	{
		$post = $this->request->getPost();

		if (!is_array($post)) {
			return redirect()->to('shift');
		}

		if (
			!array_key_exists('ym', $post)
			|| !array_key_exists('type', $post)
			|| !array_key_exists('rev', $post)
		) {
			return redirect()->to('shift');
		}

		//数値判定とnull判定
		if (
			!is_numeric($post['ym'])
			|| !is_numeric($post['type'])
			|| !is_numeric($post['rev'])
		) {
			return redirect()->to('shift');
		}

		//モデル読込
		$shiftDetailModel = new ShiftDetailModel($post['ym'], $post['type'], $post['rev']);

		//そもそもシフトが存在しなかったら
		//ymの6桁フォーマット判定も下メソッドで同時に行う
		if (!$shiftDetailModel->hasShift()) {
			session()->setFlashdata('message', '対象のシフトデータが存在しません。');
			session()->setFlashdata('messageLevel', 'alert-warning');
			return redirect()->to('shift');
		}

		//シフト
		if ($shiftDetailModel->remove($this->viewModel->getLoginStaff())) {
			session()->setFlashdata('messageLevel', 'alert-success');
		} else {
			session()->setFlashdata('messageLevel', 'alert-danger');
		}

		//メッセージ詰め
		session()->setFlashdata('message', $shiftDetailModel->getMessage());

		//詳細へ
		return redirect()->to('shift');
	}

	public function doOpen()
	{

		$post = $this->request->getPost();

		if (!is_array($post)) {
			return redirect()->to('shift');
		}

		if (
			!array_key_exists('ym', $post)
			|| !array_key_exists('type', $post)
			|| !array_key_exists('rev', $post)
		) {
			return redirect()->to('shift');
		}

		//数値判定とnull判定
		if (
			!is_numeric($post['ym'])
			|| !is_numeric($post['type'])
			|| !is_numeric($post['rev'])
		) {
			return redirect()->to('shift');
		}

		//モデル読込
		$shiftDetailModel = new ShiftDetailModel($post['ym'], $post['type'], $post['rev']);

		//そもそもシフトが存在しなかったら
		//ymの6桁フォーマット判定も下メソッドで同時に行う
		if (!$shiftDetailModel->hasShift()) {
			session()->setFlashdata('message', '対象のシフトデータが存在しません。');
			session()->setFlashdata('messageLevel', 'alert-warning');
			return redirect()->to('shift');
		}

		//シフト
		if ($shiftDetailModel->openShift($this->viewModel->getLoginStaff())) {
			session()->setFlashdata('messageLevel', 'alert-success');
		} else {
			session()->setFlashdata('messageLevel', 'alert-danger');
		}

		//メッセージ詰め
		session()->setFlashdata('message', $shiftDetailModel->getMessage());

		return redirect()->to('shift/detail/' . $post['ym'] . '/' . $post['type'] . '/' . $post['rev']);
	}
}
