<?php

// Router for the loopback-only browser test server.
if (parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) !== '/worktime-fixture') {
    return false;
}

require dirname(__DIR__, 2) . '/vendor/codeigniter4/framework/system/Test/bootstrap.php';

helper(['enum', 'util', 'url', 'form']);
config('App')->baseURL = 'http://127.0.0.1:8312/';
config('App')->indexPage = '';

$rows = (int) ($_GET['rows'] ?? 45);
$months = (int) ($_GET['months'] ?? 3);
$start = new DateTime('2027-01-01');
$end = (clone $start)->modify('+' . ($months - 1) . ' months');
$ymList = iterator_to_array(new DatePeriod($start, new DateInterval('P1M'), $end, DatePeriod::INCLUDE_END_DATE));
$list = [];

for ($number = 1; $number <= $rows; $number++) {
    $staff = new App\Entities\Screen\WorkTime\MonthlyWorkTimeEntity($start, $end);
    $staff->shift_staff_no = $number;
    $staff->shift_staff_name = '架空スタッフ ' . $number;
    $staff->weekly_standard_working_time = 40;
    $staff->monthly_work_times[0]->will_overwork = true;
    $list[] = $staff;
}

$view = new App\Models\ViewModel();
$view->setBodyId(App\Controllers\WorkTime::class);
$view->setPageTitle('月別勤務時間一覧');
$view->setPage([
    'shifttypes' => [],
    'ymLink' => array_fill_keys(['prev', 'this', 'next'], ['link' => '202701', 'name' => '2027/01']),
    'condition' => new App\Entities\Screen\WorkTime\MonthlyWorkTimeCondition($start),
    'apiError' => false,
    'list' => $list,
    'count' => count($list),
    'ymList' => $ymList,
]);

echo view('worktime/index', ['view' => $view]);
