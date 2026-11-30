<?php

namespace App\Models\Data;

use App\Entities\Data\TShiftResource;
use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;

class TShiftResourceModel extends BaseModel
{
	private string $table = 't_shift_resource';
	private BaseBuilder $builder;

	public function __construct()
	{
		parent::__construct();
		$this->builder = $this->db->table($this->table);
	}

	/**
	 * スタッフ勤務実績を取得する
	 *
	 * @param array $where
	 * @param string $orderby
	 * @param string $sort
	 * @param integer|null $limit
	 * @param integer|null $offset
	 * @return array<TShiftResource>
	 */
	public function list(
		array $where = [],
		string $orderby = 'target_date',
		string $sort = 'asc',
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
			$this->builder->limit($limit, ($offset - 1) * $limit);
		}

		//クエリ実行
		$query = $this->builder->get();

		$result = [];
		foreach ($query->getResult() as $v) {
			$tResource = new TShiftResource();
			$tResource->fill($v);
			$result[] = $tResource;
		}

		return $result;
	}

	/**
	 * シフトリソースを1件取得する
	 *
	 * @param array $where 条件
	 * @return TShiftResource|null
	 */
	public function read(array $where): ?TShiftResource
	{
		$query = $this->builder->where($where)->get();
		$row = $query->getRow();

		if (!$row) {
			return null;
		}

		$tResource = new TShiftResource();
		$tResource->fill($row);

		return $tResource;
	}

	/**
	 * シフトリソースを追加する
	 *
	 * @param TShiftResource $resource 追加するシフトリソース
	 * @return boolean
	 */
	public function add(TShiftResource $resource): bool
	{
		return $this->builder->insert($resource->toArray());
	}

	/**
	 * シフトリソースを編集する
	 *
	 * @param TShiftResource $resource 編集対象シフトリソース
	 * @return boolean
	 */
	public function edit(TShiftResource $resource): bool
	{
		return $this->builder->update($resource->toArray(), ['shift_create_no' => $resource->shift_create_no]);
	}

	/**
	 * シフトリソースを1件削除する
	 *
	 * @param TShiftResource $resource 削除対象シフトリソース
	 * @return boolean
	 */
	public function remove(TShiftResource $resource): bool
	{
		return $this->builder->delete(['shift_create_no' => $resource->shift_create_no]);
	}

	/**
	 * シフトリソースを複数削除する
	 *
	 * @param array $where 条件
	 * @return boolean
	 */
	public function removeWhere(array $where): bool
	{
		return $this->builder->delete($where);
	}
}
