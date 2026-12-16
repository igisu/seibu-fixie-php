<?php

namespace App\Controllers;

use App\Models\MonthlyWorkTimeDetailModel;
use App\Models\MonthlyWorkTimeModel;
use App\Models\Data\MShiftTypeModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\CURLRequest;
use CodeIgniter\HTTP\RedirectResponse;
use DateTime;
use Psr\Log\LoggerInterface;

class WorkTime extends BaseLoggedin
{
   /**
    * @var CURLRequest
    */
   protected CURLRequest $client;

   public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
   {
      parent::initController($request, $response, $logger);

      //bodyIDを付与
      $this->viewModel->setBodyId(__CLASS__);

      // APIクライアント
      $this->client = \Config\Services::curlrequest();
   }

   /**
    * 月別勤務時間
    *
    * @return string
    */
   public function index(?int $year = null, ?int $month = null): string
   {
      //対象年月の初期値
      $targetMonth = new DateTime('first day of this month');

      //指定年月があれば
      if (is_numeric($year) && is_numeric($month) && uCheckDate($year . '/' . $month . '/1')) {
         $targetMonth->setDate($year, $month, 1);
      }

      $to = clone $targetMonth;
      $to->modify('last day of this month');

      //年月リンク
      $ymLink = uCreateMonthNextPrev($targetMonth, $to);

      //タイトル
      $this->viewModel->setPageTitle('月別勤務時間一覧');

      //モデル読み込み
      $workTimeModel = new MonthlyWorkTimeModel($targetMonth);

      // 検索条件のシフトタイプを取得
      $shiftTypeModel = new MShiftTypeModel();

      $get = $this->request->getGet();

      // パラメーターを取得・セット
      $workTimeModel->setCondition($get);

      // APIのエラー状況
      $apiError = false;

      // 勤怠連携FLGが立っている場合には、APIレスポンスデータを取得して勤務時間データをセット
      // 勤怠連携FLGが立っていなければ、DBから予定勤務時間データだけを取得してセット
      if ($this->siteSettings->getAttendanceIntegrationFlg() == 1) {
         try {
            // APIリクエストデータを取得
            $requestData = [
               'base_ym' => $targetMonth->format('Ym'),
               'month_range' => $workTimeModel->getCondition()->month_range,
               'months_before' => $workTimeModel->getCondition()->months_before,
               'staffs' =>  $workTimeModel->getCondition()->getStaffList(),
            ];

            $response = $this->client->post(
               $this->siteSettings->getWorkTimeBaseURL() . '/get_monthly_working_time',
               [
                  'headers' => [
                     'X-Fixie-Token' => getenv('fixie.token'),
                     'Accept' => 'application/json',
                  ],
                  'json' => $requestData,
               ]
            );

            // 通信失敗した場合
            if ($response->getStatusCode() !== 200) {
               $apiError = true;
            }

            $apiResponse = json_decode($response->getBody(), true);
            $workTimeModel->fillToMonthlyWorkTimeEntity($apiResponse['body']);
         } catch (\Throwable $e) {
            $apiError = true;
            log_message('error', $e->getMessage());
         }
      } else {
         $workTimeModel->fillToMonthlyWorkTimeEntityNoAttendance();
      }

      //ビューへ
      $page = [
         'shifttypes' => $shiftTypeModel->list(),
         'ymLink' => $ymLink,
         'apiError' => $apiError,
         'condition' => $workTimeModel->getCondition(),
         'list' => $workTimeModel->getResult(),
         'count' => $workTimeModel->getCount(),
         'ymList' => $workTimeModel->getYmList(),
         'pager' => $workTimeModel->getPager()
      ];
      $this->viewModel->setPage($page);

      return view('worktime/index', ['view' => $this->viewModel]);
   }

   /**
    * スタッフ日別勤務時間
    *
    * @return string
    */
   public function daily(int $year, int $month, int $shiftStaffNo): string | RedirectResponse
   {
      //対象年月の初期値
      $targetMonth = new DateTime('first day of this month');

      //指定年月があれば
      if (is_numeric($year) && is_numeric($month) && uCheckDate($year . '/' . $month . '/1')) {
         $targetMonth->setDate($year, $month, 1);
      }

      $to = clone $targetMonth;
      $to->modify('last day of this month');

      //年月リンク
      $ymLink = uCreateMonthNextPrev($targetMonth, $to);

      //モデル読み込み
      $model = new MonthlyWorkTimeDetailModel($targetMonth->format('Ym'), $shiftStaffNo);

      //エラーチェック
      if ($model->isError()) {
         //メッセージ
         session()->setFlashdata('message',  $model->getErrorMessage());
         session()->setFlashdata('messageLevel', 'alert-danger');
         return redirect()->to('worktime/' . $targetMonth->format('Y/m'));
      }

      $page = [
         'ymLink' => $ymLink,
         'targetMonth' => $model->getTargetMonth(),
         'staff' => $model->getStaff(),
         'calendar' => $model->getCalendar(),
         'daily' => $model->getDaily(),
      ];

      $this->viewModel->setPage($page);

      //タイトル
      $this->viewModel->setPageTitle('スタッフ日別勤務時間');

      //戻り
      $this->viewModel->setBackUrl(
         'worktime/' . $targetMonth->format('Y/m'),
         "月別勤務時間一覧",
      );

      return view('worktime/daily', ['view' => $this->viewModel]);
   }
}
