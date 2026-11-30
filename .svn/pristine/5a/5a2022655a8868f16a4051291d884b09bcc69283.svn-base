<?php

namespace App\Entities\Screen\ShiftDetail;

use App\Entities\BaseEntity;
use App\Entities\Data\MStaff;
use App\Entities\Data\MStaffRequest;
use App\Entities\Data\TShiftResource;
use DateTime;

class ShiftNeedStaff extends BaseEntity
{
	protected int $ability_cd;
	protected int $staff_no;
	protected string $staff_name;
	protected ?string $staff_name_abbr = null;
	protected int $ability_pt;
	protected int $priority;

	protected array $resultList = [];

	/**
	 * 勤務時間
	 *
	 * @var TargetMonthWorkTimeEntity
	 */
	protected TargetMonthWorkTimeEntity $worktimeEntity;

	protected DateTime $lastDay;

	public function __construct(DateTime $to)
	{
		//空のリソースを作成する
		for ($i = 1; $i <= $to->format('j'); $i++) {
			$res = new ShiftStaffResult();
			$this->resultList[$i] = $res;
		}

		$this->lastDay = $to;
	}

	/**
	 * 実績をセットする
	 *
	 * @param TShiftResource $data
	 * @return void
	 */
	public function setResult(TShiftResource $data): void
	{
		$day = $data->getTargetDay();
		if (array_key_exists($day, $this->resultList)) {
			$this->resultList[$day]->isWork = true;
		}
	}

	/**
	 * 希望休をセットする
	 *
	 * @param MStaffRequest $data
	 * @return void
	 */
	public function setStaffRequest(MStaffRequest $data): void
	{
		$day = $data->getRequestDateFormat('j');
		if (array_key_exists($day, $this->resultList)) {
			$this->resultList[$day]->isRequestHoliday = true;
		}
	}

	/**
	 * スタッフマスタをセットする
	 *
	 * @param MStaff $data
	 * @return void
	 */
	public function setStaffMaster(MStaff $data): void
	{
		//スタッフの略称をセット
		$this->staff_name_abbr = $data->staff_name_abbr;

		if (is_null($data->week_holiday)) {
			return;
		}

		//固定休曜日を抽出
		$dayoff = explode(',', $data->week_holiday);

		if (!$dayoff) {
			return;
		}

		$year = $this->lastDay->format('Y');
		$month = $this->lastDay->format('m');
		foreach (array_keys($this->resultList) as $day) {
			$date = new DateTime();
			$date->setDate($year, $month, $day);
			//曜日
			$w = $date->format('w');
			if (in_array($w, $dayoff)) {
				$this->resultList[$day]->isWeekHoliday = true;
			}
		}
	}

	/**
	 * スタッフ略称を取得する
	 *
	 * @return void
	 */
	public function getStaffNameAbbr()
	{
		// 空白にすると行のパディングが小さくなってしまうので明示的に文字を入れる
		if ($this->staff_name_abbr === null || trim($this->staff_name_abbr) === '') {
			return '(スタッフ略称未設定)';
		}

		return $this->staff_name_abbr;
	}

	/**
	 * 勤務時間エンティティを取得
	 */
	public function getWorktimeEntity()
	{
		return $this->worktimeEntity;
	}
}
