<?php

namespace App\Entities\Api;

use App\Entities\BaseEntity;
use DateTime;

class ApiStaffResource extends BaseEntity
{
	protected ?int $ability_cd;
	protected ?string $ability_name;
	protected ?int $staff_no;
	protected ?string $staff_name;
	protected ?int $ability_pt;
	protected ?int $week_workday;
	protected ?bool $avoid_stepstone_flg;
	protected ?bool $twice_work_flg;
	protected ?float $weekly_standard_working_time;
	protected ?string $attendance_staff_no;
	protected ?int $priority;
	protected ?int $sort;
	protected ?array $shift;
	protected ?float $planned_working_time;

	public function __construct(array $calendar)
	{
		//空のリソースを作成する
		foreach ($calendar as $v) {
			$staffCalendar = new ApiStaffCalendar();
			$staffCalendar->fill($v);
			$this->shift[] = $staffCalendar;
		}
	}

	public function setResult(array $data)
	{

		foreach ($this->shift as $k => $v) {

			$ymd = $v->target_date->format('Y-m-d');
			$w = $v->target_date->format('w');

			//固定休
			$v->holiday_flg = in_array($w, $data['holidays']);

			//希望休			
			$v->requestday_flg = in_array($ymd, $data['requests']);

			//勤務日
			$v->workday_flg = array_key_exists($this->ability_cd, $data['works']) && in_array($ymd, $data['works'][$this->ability_cd]);

			//他シフトでの勤務数
			$v->other_works = array_key_exists($ymd, $data['others']) ? $data['others'][$ymd]['cnt'] : 0;

			//現シフトでの勤務数
			$v->present_works = array_key_exists($ymd, $data['present']) ? $data['present'][$ymd] : 0;

			//勤務希望の労働時間
			$v->planned_working_time = array_key_exists($ymd, $data['plan_times']) ? $data['plan_times'][$ymd]['planned_working_time'] : 0;

			//JSONにするので配列化
			$this->shift[$k] = $v->toArray();
		}
	}

	/**
	 * 削除を考慮したシフトタイプ名をセットする
	 *
	 * @return void
	 */
	public function setAbilityName(): void
	{
		if (!$this->ability_name) {
			$this->ability_name = '（削除された能力）';
		}
	}
}
