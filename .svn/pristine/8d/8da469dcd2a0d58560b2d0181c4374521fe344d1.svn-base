<?php

namespace App\Models\Data;

use App\Entities\Data\TShift;
use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;

class TShiftModel extends BaseModel
{
	private string $table = 't_shift';
	private BaseBuilder $builder;

	public function __construct()
	{
		parent::__construct();
		$this->builder = $this->db->table($this->table);
	}

	/**
	 * シフトを1件取得する
	 *
	 * @param array $where 条件
	 * @return TShift|null
	 */
	public function read(array $where): ?TShift
	{
		$query = $this->builder->where($where)->get();
		$row = $query->getRow();

		if (!$row) {
			return null;
		}

		$tShift = new TShift();
		$tShift->fill($row);

		return $tShift;
	}

	/**
	 * シフトリストを取得する
	 *
	 * @param array $where 条件
	 * @param array $like LIKE条件
	 * @param string|null $orderby ソートキー
	 * @param string|null $sort ソート順
	 * @param integer|null $limit 取得数
	 * @param integer|null $offset
	 * @return array
	 */
	public function list(
		array $where = [],
		array $like = [],
		?string $orderby = '',
		?string $sort = '',
		?int $limit = null,
		?int $offset = null
	): array {

		//条件を設定
		if ($where) {
			$this->builder->where($where);
		}

		//LIKEを設定
		if ($like) {
			foreach ($like as $k => $v) {
				if (is_array($v)) {
					foreach ($v as $rv) {
						$this->builder->like($k, $rv);
					}
				} else {
					$this->builder->like($k, $v);
				}
			}
		}

		//並び順
		if (is_string($orderby) && is_string($sort)) {
			$this->builder->orderBy($orderby, $sort);
		}

		//取得数を設定
		if (is_numeric($limit) && is_numeric($offset)) {
			$this->builder->limit($limit, ($offset - 1) * $limit);
		}

		//クエリ実行
		$query = $this->builder->get();

		$result = [];
		foreach ($query->getResult() as $v) {
			$mShiftType = new TShift();
			$mShiftType->fill($v);

			$result[] = $mShiftType;
		}

		return $result;
	}

	/**
	 * シフトを追加する
	 *
	 * @param TShift $shift 追加するシフト
	 * @return boolean
	 */
	public function add(TShift $shift): bool
	{
		return $this->builder->insert($shift->toArray());
	}

	/**
	 * シフトを編集する
	 *
	 * @param TShift $shift 編集対象シフト
	 * @return boolean
	 */
	public function edit(TShift $shift): bool
	{

		$where = [
			'shift_ym' => $shift->shift_ym,
			'rev' => $shift->rev,
			'shift_type_cd' => $shift->shift_type_cd,
		];

		return $this->builder->update($shift->toArray(), $where);
	}

	/**
	 * シフトを削除する
	 *
	 * @param TShift $shift 削除対象シフト
	 * @return boolean
	 */
	public function remove(TShift $shift): bool
	{
		$where = [
			'shift_ym' => $shift->shift_ym,
			'rev' => $shift->rev,
			'shift_type_cd' => $shift->shift_type_cd,
		];

		return $this->builder->delete($where);
	}

	/**
	 * 条件から削除
	 *
	 * @param array $where
	 * @return boolean
	 */
	public function removeWhere(array $where): bool
	{
		return $this->builder->delete($where);
	}
}
