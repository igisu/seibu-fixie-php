<?php

namespace App\Models\Data;

use App\Entities\Data\MHoliday;
use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;

class MHolidayModel extends BaseModel
{
	private string $table = 'm_holiday';
	private BaseBuilder $builder;

	public function __construct()
	{
		parent::__construct();
		$this->builder = $this->db->table($this->table);
	}

	public function list(array $where = [], ?string $orderby = 'holiday', ?string $sort = 'asc', ?int $limit = null, ?int $offset = null): array
	{
		//条件を設定
		if ($where) {
			$this->builder->where($where);
		}

		//並び順
		if (is_string($orderby) && is_string($sort)) {
			$this->builder->orderBy($orderby, $sort);
		}

		//取得数を設定
		if (is_numeric($limit) && is_numeric($offset)) {
			$this->builder->limit($limit, $offset);
		}

		//クエリ実行
		$query = $this->builder->get();

		$result = [];
		foreach ($query->getResult() as $v) {
			$mHoliday = new MHoliday();
			$mHoliday->fill($v);
			$result[] = $mHoliday;
		}

		return $result;
	}

	public function count(array $where = []): int
	{
		//条件を設定
		if ($where) {
			$this->builder->where($where);
		}

		$query = $this->builder->get();

		return $query->getNumRows();
	}

	public function replace(MHoliday $holiday)
	{
		return $this->builder->replace($holiday->toArray());
	}
}
