<?php

namespace App\Models;

use App\Entities\Data\MHoliday;
use App\Entities\Data\MStaff;
use App\Models\BaseModel;
use App\Models\Data\MHolidayModel;
use App\Models\HistoryModel;

class HolidayModel extends BaseModel
{

	public function __construct(MStaff $loginStaff)
	{
		parent::__construct();

		//履歴用モデル
		$this->historyModel = new HistoryModel($loginStaff);
	}

	/**
	 * 祝日を取得する
	 *
	 * @return bool
	 */
	public function addHolidayForApi(): bool
	{

		//祝日モデル
		$mHolidayModel = new MHolidayModel();

		//結果
		$result = false;
		$message = "";

		try {

			$url = $this->siteSettings->getHolidayApiUrl();

			$post = [
				'company_cd' => 40000,
				'user_id' => 9999
			];

			$context = [
				'http' => [
					'method'  => 'POST',
					'header'  => implode("\r\n", ['Content-Type: application/x-www-form-urlencoded']),
					'content' => http_build_query($post)
				]
			];

			//CSVで取得
			$csv = file_get_contents($url, false, stream_context_create($context));

			//行に分解
			$lines = ($csv) ? explode("\n", $csv) : [];

			//行ごとにループ
			$cnt = 0;
			foreach ($lines as $row) {
				//列に分解
				$col = explode(",", $row);

				//正しい形か判定
				if (
					!is_array($col)
					|| !$col
					|| !isset($col[0])
					|| !isset($col[1])
					|| !uCheckDate($col[0])
				) {
					continue;
				}

				//セット
				$mHoliday = new MHoliday();
				$mHoliday->fill([
					'holiday' => $col[0],
					'holiday_name' => $col[1]
				]);

				//登録
				$mHolidayModel->replace($mHoliday);

				$cnt++;
			}

			//成功
			$message = "祝日データを" . $cnt . "件取得しました。";
			$result = true;
		} catch (\Throwable $th) {
			//何もしない
			$message = "祝日データの取得に失敗しました。";
		}

		//履歴とメッセージをセット
		$this->historyModel->add($message, $result);
		$this->message = $message;

		return $result;
	}
}
