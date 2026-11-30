<?php

namespace App\Controllers;

use App\Models\StaffRequestModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\RedirectResponse;
use Psr\Log\LoggerInterface;
use DateTime;

class Request extends BaseLoggedin
{

   public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
   {

      parent::initController($request, $response, $logger);

      //bodyIDを付与
      $this->viewModel->setBodyId(__CLASS__);
   }

   /**
    * 年月指定によって、登録されたprovisionalな希望休を表示
    *
    * @param integer|null $year
    * @param integer|null $month
    * @return string
    */
   public function index(?int $year = null, ?int $month = null): string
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

      //タイトルを設定
      $this->viewModel->setPageTitle('希望休申請処理');

      //モデル読み込み
      $staffRequestModel = new StaffRequestModel($this->viewModel->getLoginStaff());
      $staffRequestModel->setRequestRange($from, $to);
      $staffRequestModel->setRequest();

      //表示情報詰め
      $page = [
         'ymLink' => uCreateMonthNextPrev($from, $to),
         'checkNewRequest' => $staffRequestModel->getIsNewRequest(),
         'checkAlreadyConfirmed' => $staffRequestModel->getIsAlreadyConfirmed(),
         'calendar' => $staffRequestModel->getCalendar(),
         'staffRequest' =>  $staffRequestModel->getProvRequestList(),
         'isConfirm' => $staffRequestModel->isConfirm(),
      ];

      $this->viewModel->setPage($page);

      return view('request/index', ['view' => $this->viewModel]);
   }

   /**
    * 希望休をprovisionalな状態から確定状態に変換。
    *
    * @return RedirectResponse
    */
   public function doConfirm(): RedirectResponse
   {

      $post = $this->request->getPost();

      if (!is_array($post)) {
         return redirect()->to('request');
      }

      //各キーが存在していれば
      if (!array_key_exists('target_year', $post) || !array_key_exists('target_month', $post)) {
         return redirect()->to('request');
      }

      //指定年月があれば
      if (
         !is_numeric($post['target_year'])
         || !is_numeric($post['target_month'])
         || !uCheckDate($post['target_year'] . '/' . $post['target_month'] . '/1')
      ) {
         return redirect()->to('request');
      }

      $target = $post['target_year'] . '-' . $post['target_month'];
      $from = new DateTime('first day of ' . $target);
      $to = new DateTime('last day of ' . $target);

      //モデル読み込み
      $staffRequestModel = new StaffRequestModel($this->viewModel->getLoginStaff());
      $staffRequestModel->setRequestRange($from, $to);

      //変換を実行
      if ($staffRequestModel->confirmRequest()) {
         session()->setFlashdata('messageLevel', 'alert-success');
      } else {
         session()->setFlashdata('messageLevel', 'alert-danger');
      }

      //メッセージ詰め
      session()->setFlashdata('message', $staffRequestModel->getMessage());

      return redirect()->to('request/' . $from->format('Y/m'));
   }
}
