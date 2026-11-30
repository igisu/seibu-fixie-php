<?php

namespace App\Controllers;

use App\Models\StaffRequestListModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\RedirectResponse;
use Psr\Log\LoggerInterface;
use DateTime;

class RequestList extends BaseLoggedin
{

   public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
   {

      parent::initController($request, $response, $logger);

      //bodyIDを付与
      $this->viewModel->setBodyId(__CLASS__);
   }

   /**
    * 年月指定によって、登録されたな希望休を表示
    *
    * @param integer|null $shiftTypeCD
    * @param integer|null $year
    * @param integer|null $month
    * @return string
    */
   public function index(?int $shift_type_cd = null, ?string $ym = null): string
   {
      $get = $this->request->getGet();

      //モデル読み込み
      $staffRequestModel = new StaffRequestListModel($this->viewModel->getLoginStaff());

      //指定年月があれば
      if (
         $get
         && $get['shift_type_cd']
         && ($get['ym'] && is_numeric(($get['ym'])) && strlen($get['ym']) == 6 && uCheckDate(substr($get['ym'], 0, 4) . '/' . substr($get['ym'], 4, 2) . '/1'))
      ) {
         //検索条件(キー)をセット
         $staffRequestModel->setKeys($get);
      }

      //タイトルを設定
      $this->viewModel->setPageTitle('希望休一覧');

      //表示情報詰め
      $page = [
         'conditions' => $staffRequestModel->getKeys(),
         'closeYmList' => $staffRequestModel->getCloseYearList(),
         'calendar' => $staffRequestModel->getCalendar(),
         'requestList' =>  $staffRequestModel->getRequestList(),
         'shiftTypeList' => $staffRequestModel->getShiftTypeList(),
      ];

      $this->viewModel->setPage($page);

      return view('requestList/index', ['view' => $this->viewModel]);
   }
}
