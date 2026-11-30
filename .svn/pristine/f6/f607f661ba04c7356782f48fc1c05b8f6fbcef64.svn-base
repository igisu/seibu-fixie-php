<?php

namespace App\Controllers;

use App\Models\MyHistoryListModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class MyHistory extends BaseLoggedin
{

   public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
   {
      parent::initController($request, $response, $logger);

      //bodyIDを付与
      $this->viewModel->setBodyId(__CLASS__);
   }

   public function index(): string
   {

      $myHistoryListModel = new MyHistoryListModel();

      $get = $this->request->getGet();

      // パラメーターを取得・セット
      if ($get) {
         $myHistoryListModel->setCondition($get);
      }

      //検索実行
      $myHistoryListModel->doSearch();

      $page = [
         'condition' => $myHistoryListModel->getCondition(),
         'list' => $myHistoryListModel->getList(),
         'count' => $myHistoryListModel->getCount(),
         'pager' => $myHistoryListModel->getPager()
      ];


      $this->viewModel->setPage($page);

      //タイトルを設定
      $this->viewModel->setPageTitle('希望休操作履歴');

      return view('myhistory/index', ['view' => $this->viewModel]);
   }
}
