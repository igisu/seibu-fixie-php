<?php

namespace App\Controllers;

use App\Models\HolidayListModel;
use App\Models\HolidayModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Holiday extends BaseLoggedin
{
	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		parent::initController($request, $response, $logger);

		//bodyIDを付与
		$this->viewModel->setBodyId(__CLASS__);
	}

	public function index()
	{

		//タイトル
		$this->viewModel->setPageTitle('祝日設定');

		//祝日モデル
		$holidayListModel = new HolidayListModel();

		$page = [
			'holidayList' => $holidayListModel->getList()
		];
		$this->viewModel->setPage($page);

		return view('holiday/index', ['view' => $this->viewModel]);
	}

	/**
	 * 祝日データを取得・登録する
	 *
	 * @return RedirectResponse
	 */
	public function doAdd(): RedirectResponse
	{

		$holidayModel = new HolidayModel($this->viewModel->getLoginStaff());

		//取得・登録実行
		if ($holidayModel->addHolidayForApi()) {
			session()->setFlashdata('messageLevel', 'alert-success');
		} else {
			session()->setFlashdata('messageLevel', 'alert-danger');
		}

		session()->setFlashdata('message', $holidayModel->getMessage());

		return redirect()->to('holiday');
	}
}
