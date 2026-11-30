<?php

namespace App\Models;


use App\Entities\Data\MStaff;
use App\Entities\Data\THistory;
use App\Entities\Data\TMyHistory;
use App\Models\Data\THistoryModel;
use App\Models\Data\TMyHistoryModel;
use DateTime;

class HistoryModel
{

	private MStaff $loginStaff;

	public function __construct(MStaff $loginStaff)
	{
		//ログインスタッフ情報をセット
		$this->loginStaff = $loginStaff;
	}

	/**
	 * 操作履歴を残す
	 *
	 * @param string $body 操作履歴内容
	 * @param boolean $isSuccess 成功かどうか
	 * @return void
	 */
	public function add(string $body, bool $isSuccess = true): void
	{
		$now = new DateTime();

		//内容をセット
		$tHistory = new THistory();
		$tHistory->history_id = $this->createHistoryNo();
		$tHistory->history_time = $now->format('Y-m-d H:i:s');
		$tHistory->history_type = ($isSuccess) ? 1 : 2;
		$tHistory->staff_no = $this->loginStaff->staff_no;
		$tHistory->staff_name = $this->loginStaff->staff_name;
		$tHistory->operation = $body;

		//登録
		$tHistoryModel = new THistoryModel();
		$tHistoryModel->add($tHistory);
	}

	/**
	 * 希望休操作履歴を残す
	 *
	 * @param string $body 操作履歴内容
	 * @param boolean $isSuccess 成功かどうか
	 * @return void
	 */
	public function addHoliday(string $body, bool $isSuccess = true): void
	{
		$now = new DateTime();

		//内容をセット
		$tMyHistory = new TMyHistory();
		$tMyHistory->history_id = $this->createHistoryNo();
		$tMyHistory->history_time = $now->format('Y-m-d H:i:s');
		$tMyHistory->history_type = ($isSuccess) ? 1 : 2;
		$tMyHistory->staff_no = $this->loginStaff->staff_no;
		$tMyHistory->staff_name = $this->loginStaff->staff_name;
		$tMyHistory->operation = $body;

		//登録
		$tMyHistoryModel = new TMyHistoryModel();
		$tMyHistoryModel->add($tMyHistory);
	}

	/**
	 * 操作履歴IDを作成する
	 *
	 * @return string
	 */
	private function createHistoryNo(): string
	{
		$now = new DateTime();

		// $key = $now->format('Ymd');
		// $key .= bin2hex(openssl_random_pseudo_bytes(3));
		// $key .= $now->format('His');
		// $key .= bin2hex(openssl_random_pseudo_bytes(3));
		// $key .= $this->loginStaff->staff_no;
		// $key .= bin2hex(openssl_random_pseudo_bytes(3));
		// return $key;

		$pattern = $now->format('Ymd') . 'yxxxxxxx' . $now->format('His') . 'xxxxx' . $this->loginStaff->staffNo . 'xxxxx';

		$chars = str_split($pattern);

		foreach ($chars as $i => $char) {
			if ($char === 'x') {
				$chars[$i] = dechex(random_int(0, 15));
			} elseif ($char === 'y') {
				$chars[$i] = dechex(random_int(8, 11));
			}
		}

		return implode('', $chars);
	}
}
