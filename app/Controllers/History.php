<?php

namespace App\Controllers;

use App\Models\HistoryListModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class History extends BaseLoggedin
{

	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		parent::initController($request, $response, $logger);

		//bodyIDを付与
		$this->viewModel->setBodyId(__CLASS__);
	}

	public function index(): string
	{

		$historyListModel = new HistoryListModel();

		$get = $this->request->getGet();

		// パラメーターを取得・セット
		if ($get) {
			$historyListModel->setCondition($get);
		}

		//検索実行
		$historyListModel->doSearch();

		$page = [
			'condition' => $historyListModel->getCondition(),
			'list' => $historyListModel->getList(),
			'count' => $historyListModel->getCount(),
			'pager' => $historyListModel->getPager()
		];


		$this->viewModel->setPage($page);

		//タイトルを設定
		$this->viewModel->setPageTitle('操作履歴');

		return view('history/index', ['view' => $this->viewModel]);
	}
}
