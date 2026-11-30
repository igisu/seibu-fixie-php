<?php

namespace App\Models\Data;

use App\Entities\Data\TShiftProduction;
use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;

class TShiftProductionModel extends BaseModel
{
	private string $table = 't_shift_production';
	private BaseBuilder $builder;

	public function __construct()
	{
		parent::__construct();
		$this->builder = $this->db->table($this->table);
	}

	public function read(array $where): TShiftProduction
	{
		$query = $this->builder->where($where)->get();
		$row = $query->getRow();

		if (!$row) {
			return null;
		}

		$tShiftProduction = new TShiftProduction();
		$tShiftProduction->fill($row);

		return $tShiftProduction;
	}

	public function add(TShiftProduction $data): bool
	{
		return $this->builder->insert($data->toArray());
	}

	public function edit(TShiftProduction $data): bool
	{
		$where = [
			'shift_ym' => $data->shift_ym,
			'rev' => $data->rev,
			'shift_type_cd' => $data->shift_type_cd,
			'target_date' => $data->target_date,
		];

		return $this->builder->update($data->toArray(), $where);
	}

	public function remove(TShiftProduction $data): bool
	{
		$where = [
			'shift_ym' => $data->shift_ym,
			'rev' => $data->rev,
			'shift_type_cd' => $data->shift_type_cd,
			'target_date' => $data->target_date,
		];

		return $this->builder->delete($where);
	}

	public function removeWhere(array $where): bool
	{
		return $this->builder->delete($where);
	}
}
