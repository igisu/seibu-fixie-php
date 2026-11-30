<?php

namespace App\Controllers;

use App\Models\ReportStaffModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use DateTime;
use Psr\Log\LoggerInterface;

class Report extends BaseLoggedin
{

	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		parent::initController($request, $response, $logger);

		// bodyのID名をクラス名で設定
		$this->viewModel->setBodyId(__CLASS__);
	}

	public function index() {}

	/**
	 * スタッフサマリー
	 *
	 * @param integer|null $year
	 * @param integer|null $month
	 * @return string
	 */
	public function staff(?int $year = null, ?int $month = null): string
	{

		//表示範囲の初期値
		$from = new DateTime('first day of this month');
		$to = new DateTime('last day of this month');

		//指定年月があれば
		if (is_numeric($year) && is_numeric($month) && uCheckDate($year . '/' . $month . '/1')) {
			$target = $year . '-' . $month;
			$from = new DateTime('first day of ' . $target);
			$to = new DateTime('last day of ' . $target);
		}

		//モデル読込
		$reportStaffModel = new ReportStaffModel($from, $this->viewModel->getLoginStaff());

		//タイトル
		$this->viewModel->setPageTitle('スタッフサマリー');

		$page = [
			'ymLink' => uCreateMonthNextPrev($from, $to),
			'needShiftTypeList' => $reportStaffModel->getNeedShiftTypeList(),
			'needStaffList' => $reportStaffModel->getNeedStaffList(),
		];

		$this->viewModel->setPage($page);

		return view('report/staff', ['view' => $this->viewModel]);
	}
}
