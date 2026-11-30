<?php

namespace App\Models;

use App\Models\BaseModel;
use App\Models\Data\MHolidayModel;
use DateTime;

class HolidayListModel extends BaseModel
{
	public function __construct()
	{
		parent::__construct();
	}

	public function getList()
	{
		//去年から最新までを取得する
		$from = new DateTime("- 1 year");

		//祝日モデル
		$mHolidayModel = new MHolidayModel();

		$list = $mHolidayModel->list([
			'holiday >= ' => $from->format('Y-01-01')
		]);

		//年ごとに分割する
		$result = [];

		foreach ($list as $v) {
			$year = $v->getYear();
			if (!array_key_exists($year, $result)) {
				$result[$year] = [];
			}
			$result[$year][] = $v;
		}

		return $result;
	}
}
