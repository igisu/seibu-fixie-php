<?php

namespace App\Models\Data;

use App\Entities\Data\TShiftStaff;
use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;

class TShiftStaffModel extends BaseModel
{
	private string $table = 't_shift_staff';
	private BaseBuilder $builder;

	public function __construct()
	{
		parent::__construct();
		$this->builder = $this->db->table($this->table);
	}

	/**
	 * 対応スタッフリストを取得する
	 *
	 * @param array $where 条件
	 * @param string|null $orderby ソートキー
	 * @param string|null $sort ソート順
	 * @param integer|null $limit 取得数
	 * @param integer|null $offset
	 * @return array
	 */
	public function list(
		array $where = [],
		?string $orderby = 'sort',
		?string $sort = 'asc',
		?int $limit = null,
		?int $offset = null
	): array {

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
			$tStaff = new TShiftStaff();
			$tStaff->fill($v);

			$result[] = $tStaff;
		}

		return $result;
	}

	/**
	 * 対応スタッフを1件取得する
	 *
	 * @param array $where 条件
	 * @return TShiftStaff|null
	 */
	public function read(array $where): ?TShiftStaff
	{
		$query = $this->builder->where($where)->get();
		$row = $query->getRow();

		if (!$row) {
			return null;
		}

		$tStaff = new TShiftStaff();
		$tStaff->fill($row);

		return $tStaff;
	}


	/**
	 * 対応スタッフを追加する
	 *
	 * @param TShiftStaff $staff 追加する対応スタッフ
	 * @return boolean
	 */
	public function add(TShiftStaff $staff): bool
	{
		return $this->builder->insert($staff->toArray());
	}

	/**
	 * 対応スタッフを編集する
	 *
	 * @param TShiftStaff $staff 編集対象対応スタッフ
	 * @return boolean
	 */
	public function edit(TShiftStaff $staff): bool
	{
		$where = [
			'shift_ym' => $staff->shift_ym,
			'rev' => $staff->rev,
			'shift_type_cd' => $staff->shift_type_cd,
			'ability_cd' => $staff->ability_cd,
			'staff_no' => $staff->staff_no,
		];

		return $this->builder->update($staff->toArray(), $where);
	}

	/**
	 * 対応スタッフを1件削除する
	 *
	 * @param TShiftStaff $staff 削除対象対応スタッフ
	 * @return boolean
	 */
	public function remove(TShiftStaff $staff): bool
	{
		$where = [
			'shift_ym' => $staff->shift_ym,
			'rev' => $staff->rev,
			'shift_type_cd' => $staff->shift_type_cd,
			'ability_cd' => $staff->ability_cd,
			'staff_no' => $staff->staff_no,
		];

		return $this->builder->delete($where);
	}

	/**
	 * 対応スタッフを複数削除する
	 *
	 * @param array $where 条件
	 * @return boolean
	 */
	public function removeWhere(array $where): bool
	{
		return $this->builder->delete($where);
	}
}
