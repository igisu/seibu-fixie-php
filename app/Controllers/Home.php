<?php

namespace App\Controllers;

use App\Models\HomeModel;
use App\Models\MaintenanceModel;
use App\Models\ShiftListModel;
use App\Models\MonthlyWorkTimeModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use DateTime;
use Psr\Log\LoggerInterface;

class Home extends BaseLoggedin
{
    /**
     * @var CURLRequest
     */
    protected $client;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        //bodyIDを付与
        $this->viewModel->setBodyId(__CLASS__);

        // APIクライアント
        $this->client = \Config\Services::curlrequest();
    }

    public function index(): string
    {
        //タイトルを設定
        $this->viewModel->setPageTitle('DASHBOARD');

        //メンテナンス実行
        $maintenanceModel = new MaintenanceModel($this->viewModel->getLoginStaff());
        $maintenanceModel->start();

        //祝日取得
        $maintenanceModel->autoHolidayAdd();

        //チュートリアルモードが必要かを判定
        $homeModel = new HomeModel($this->viewModel->getLoginStaff());

        //データが必須に出来ていない場合はチュートリアルモード
        if (!$homeModel->isAllReady()) {
            $page = [
                'isShift' => $homeModel->isShift(),
                'isShiftAbility' => $homeModel->isShiftAbility(),
                'isShiftResource' => $homeModel->isShiftResource(),
                'isStaffAbility' => $homeModel->isStaffAbility()
            ];
            $this->viewModel->setPage($page);
            return view('home/tutorial', ['view' => $this->viewModel]);
        }

        // シフト表一覧を取得する
        $shiftListModel = new ShiftListModel($this->viewModel->getLoginStaff());

        // エムフローの月別勤務時間取得APIからデータを取得 
        // 勤怠連携FLGが立っている場合には、APIレスポンスデータを取得して勤務時間データをセット
        // 勤怠連携FLGが立っていなければ、DBから予定勤務時間データだけを取得してセット
        //対象年月の初期値
        $targetMonth = new DateTime('first day of this month');
        $workTimeModel = new MonthlyWorkTimeModel($targetMonth);

        $condition = [
            'base_ym' => date('Ym'),
            'month_range' => 4,
            'months_before' => 0
        ];
        $workTimeModel->setHomeCondition($condition);

        if ($this->siteSettings->getAttendanceIntegrationFlg() == 1) {
            try {

                // APIリクエストデータを取得
                $requestData = [
                    'base_ym' => $workTimeModel->getCondition()->base_ym,
                    'month_range' => $workTimeModel->getCondition()->month_range,
                    'months_before' => $workTimeModel->getCondition()->months_before,
                    'staffs' => $workTimeModel->getCondition()->getStaffList(),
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

        //シフト設定表
        $page = [
            'shiftSettingsSummaryList' => $homeModel->getShiftSettingsSummaryList(),
            'shiftList' => $shiftListModel->getShiftListForDashboard(),
            'overworkedStaffs' => $workTimeModel->getOverworkedResult(),
        ];

        $this->viewModel->setPage($page);

        return view('home/index', ['view' => $this->viewModel]);
    }
}
