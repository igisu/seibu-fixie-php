<?php

namespace App\Models;

use App\Entities\Data\MStaff;
use App\Models\Data\MHolidayModel;
use App\Models\Data\TAuthModel;
use App\Models\Data\THistoryModel;
use App\Models\Data\TMyHistoryModel;
use DateTime;

class MaintenanceModel extends BaseModel
{

	private MStaff $loginStaff;

	public function __construct(MStaff $loginStaff)
	{
		parent::__construct();

		$this->loginStaff = $loginStaff;

		//履歴用モデル
		$this->historyModel = new HistoryModel($loginStaff);
	}

	/**
	 * 古いデータを削除する
	 *
	 * @return void
	 */
	public function start(): void
	{
		//確率で実行
		if (rand(1, 10) != 1) {
			return;
		}

		//古い操作履歴を削除する
		$year = $this->siteSettings->getHistorySaveLimitYear();
		$historyLimitDate = new DateTime('- ' . $year . 'year');

		//BO
		$tHistoryModel = new THistoryModel();
		$tHistoryModel->maintenance($historyLimitDate);

		//個人ページ
		$tMyHistoryModel = new TMyHistoryModel();
		$tMyHistoryModel->maintenance($historyLimitDate);

		//古い認証キーを削除する
		$day = $this->siteSettings->getDeleteAuthRange();
		$authLimitDate = new DateTime('- ' . $day . ' day');

		$tAuthModel = new TAuthModel();
		$tAuthModel->maintenance($authLimitDate);

		//履歴とメッセージをセット
		$this->historyModel->add("自動メンテナンスにより、古いデータが削除されました。");
		$this->historyModel->addHoliday("自動メンテナンスにより、古いデータが削除されました。");
	}

	/**
	 * 祝日を取得する
	 *
	 * @return void
	 */
	public function autoHolidayAdd(): void
	{

		//自動追加の実行条件

		//確率で実行
		if (rand(1, 5) != 1) {
			return;
		}

		$now = new DateTime();

		//3月～4月の間だけ
		$month = $now->format('n');

		if ($month != 3 && $month != 4) {
			return;
		}

		//祝日モデル
		$mHolidayModel = new MHolidayModel();

		//来年の祝日が既に存在するか
		$nextYearCount = $mHolidayModel->count([
			'holiday > ' => $now->format('Y-12-31')
		]);

		//未来の祝日が1件でもあれば何もしない
		if ($nextYearCount > 0) {
			return;
		}

		//祝日を取得する
		$holidayModel = new HolidayModel($this->loginStaff);
		$result = $holidayModel->addHolidayForApi();

		$message = ($result) ? "祝日の自動追加が行われました。" : "祝日の自動追加に失敗しました。";

		//履歴とメッセージをセット
		$this->historyModel->add($message, $result);
	}
}
