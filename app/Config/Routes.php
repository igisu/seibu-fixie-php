<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

/*
--------------------------------------------
ログイン
--------------------------------------------
*/

//ログイン
$routes->get('/login', 'Login::index');
$routes->post('/login', 'Login::doLogin');

//ログアウト
$routes->get('/logout', 'Login::doLogout');

//一時停止モード
$routes->get('/stop', 'Login::stop');


/*
--------------------------------------------
ホーム
--------------------------------------------
*/

$routes->get('/', 'Home::index');

/*
--------------------------------------------
シフト作成
--------------------------------------------
*/

//シフト一覧
$routes->get('/shift', 'Shift::index');
$routes->get('/shift/(:num)', 'Shift::index/$1');

//シフト追加
$routes->get('/shift/add', 'Shift::add');
$routes->get('/shift/add/(:num)', 'Shift::add/$1');

//シフト編集
$routes->get('/shift/edit/(:num)/(:num)/(:num)', 'Shift::edit/$1/$2/$3');

//シフト詳細
$routes->get('/shift/detail/(:num)/(:num)/(:num)', 'Shift::detail/$1/$2/$3');

//シフト印刷プレビュー（スタッフ別）
$routes->get('/shift/print/(:num)/(:num)/(:num)', 'Shift::print/$1/$2/$3');

//シフト印刷プレビュー（能力別）
$routes->get('/shift/printall/(:num)/(:num)/(:num)', 'Shift::printAll/$1/$2/$3');

//シフト印刷プレビュー（各スタッフ所持能力別）
$routes->get('/shift/printability/(:num)/(:num)/(:num)', 'Shift::printAbility/$1/$2/$3');

//シフト削除
$routes->post('/shift/delete', 'Shift::doDelete');

//シフト公開
$routes->post('/shift/open', 'Shift::doOpen');

/*
--------------------------------------------
勤務時間
--------------------------------------------
*/

$routes->group('/worktime', function ($routes) {
   //月別勤務時間一覧
   $routes->get('/', 'Worktime::index');
   $routes->get('(:num)/(:num)', 'Worktime::index/$1/$2');

   //スタッフ日別勤務時間
   $routes->get('daily/(:num)/(:num)/(:num)', 'Worktime::daily/$1/$2/$3');
});


/*
--------------------------------------------
サマリー
--------------------------------------------
*/

//スタッフサマリー
$routes->get('/report/staff', 'Report::staff');
$routes->get('/report/staff/(:num)/(:num)', 'Report::staff/$1/$2');

/*
--------------------------------------------
スタッフマスタ
--------------------------------------------
*/

//スタッフ一覧
$routes->get('/staff', 'Staff::index');

//スタッフ追加
$routes->match(['post', 'get'], '/staff/add', 'Staff::add');

//スタッフ詳細
$routes->get('/staff/detail/(:num)', 'Staff::detail/$1');
$routes->get('/staff/(:num)', 'Staff::detail/$1');

//スタッフ編集
$routes->match(['post', 'get'], '/staff/edit/(:num)', 'Staff::edit/$1');

//スタッフ削除
$routes->post('/staff/delete', 'Staff::doDelete');

//スタッフ能力設定
$routes->get('/staff/ability/(:num)', 'Staff::ability/$1');

//スタッフ能力設定（追加・編集）
$routes->post('/staff/ability/setting', 'Staff::doAbilitySetting');

//スタッフ能力設定（削除）
$routes->post('/staff/ability/delete', 'Staff::doAbilityDelete');

//スタッフ希望休
$routes->get('/staff/holiday/(:num)', 'Staff::holiday/$1');

//スタッフ希望休（1件登録）
$routes->post('/staff/holiday/add', 'Staff::doHolidayAdd');

//スタッフ希望休（1件希望無し）
$routes->post('/staff/holiday/decline', 'Staff::doHolidayDecline');

//スタッフ希望休（一括登録）
$routes->post('/staff/holiday/add/week', 'Staff::doHolidayAddWeek');

//スタッフ希望休（削除）
$routes->post('/staff/holiday/delete', 'Staff::doHolidayDelete');

//スタッフ希望休（希望無し削除）
$routes->post('/staff/holiday/deleteDecline', 'Staff::doHolidayDeleteDecline');

//スタッフ担当シフト
$routes->get('/staff/shift/(:num)', 'Staff::shift/$1');

//スタッフ担当シフト登録
$routes->post('/staff/shift/add', 'Staff::doShiftAdd');

//スタッフ相性設定
$routes->get('/staff/affinity/(:num)', 'Staff::affinity/$1');

//スタッフ相性登録
$routes->post('/staff/affinity/add', 'Staff::doAffinityAdd');


/*
--------------------------------------------
シフトタイプマスタ
--------------------------------------------
*/

//シフトタイプ一覧
$routes->get('/shifttype', 'ShiftType::index');

//シフトタイプ追加
$routes->match(['post', 'get'], '/shifttype/add', 'ShiftType::add');

//シフトタイプ詳細
$routes->get('/shifttype/detail/(:num)', 'ShiftType::detail/$1');

//シフトタイプ編集
$routes->match(['post', 'get'], '/shifttype/edit/(:num)', 'ShiftType::edit/$1');

//シフトタイプ削除
$routes->post('/shifttype/delete', 'ShiftType::doDelete');

//シフトタイプ能力設定
$routes->get('/shifttype/ability/(:num)', 'ShiftType::ability/$1');

//シフトタイプ能力設定（追加）
$routes->post('/shifttype/ability/add', 'ShiftType::doAbilityAdd');

//シフトタイプ能力設定（編集）
$routes->post('/shifttype/ability/edit', 'ShiftType::doAbilityEdit');

//シフトタイプ能力設定（削除）
$routes->post('/shifttype/ability/delete', 'ShiftType::doAbilityDelete');

//スタッフ能力設定（追加・編集）
$routes->post('/shifttype/ability/setting', 'ShiftType::doAbilitySetting');

//シフトリソース設定
$routes->get('/shifttype/resource/(:num)', 'ShiftType::resource/$1');

//シフトリソース設定（追加・編集）
$routes->post('/shifttype/resource/setting', 'ShiftType::doResourceSetting');

/*
--------------------------------------------
祝日マスタ
--------------------------------------------
*/

//祝日一覧
$routes->get('/holiday', 'Holiday::index');

//祝日を取得
$routes->post('/holiday', 'Holiday::doAdd');

/*
--------------------------------------------
希望休一覧
--------------------------------------------
*/
//希望休一覧画面
$routes->get('/requestList', 'RequestList::index');
$routes->get('/requestList/(:num)/(:num)', 'RequestList::index/$1/$2');

/*
--------------------------------------------
希望休申請処理
--------------------------------------------
*/
//申請処理画面
$routes->get('/request', 'Request::index');
$routes->get('/request/(:num)/(:num)', 'Request::index/$1/$2');
//希望休確定処理
$routes->post('/request/add', 'Request::doConfirm');

/*
--------------------------------------------
操作履歴
--------------------------------------------
*/

//操作履歴
$routes->get('/history', 'History::index');

//希望休操作履歴
$routes->get('/myhistory', 'MyHistory::index');


/*
--------------------------------------------
API
--------------------------------------------
*/

//勤務可能スタッフ取得
$routes->post('/api/shift/getStaffWorkable', 'ApiShift::getStaffWorkable');

//シフト取得
$routes->post('/api/shift/load', 'ApiShift::load');

//シフト追加・編集
$routes->post('/api/shift/add', 'ApiShift::add');

//能力に割り当てられたスタッフの一覧を取得
$routes->post('/api/staff/get', 'ApiStaff::get');

//勤怠APIから実働時間一覧を取得
$routes->post('/api/shift/getAttendanceWorkTimes', 'ApiShift::getAttendanceWorkTimes');
