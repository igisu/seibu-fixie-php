<?php

namespace App\Models\Data;

use App\Entities\Data\MShiftResource;
use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;

/**
 * シフトリソースマスタ
 */
class MShiftResourceModel extends BaseModel
{
	private string $table = 'm_shift_resource';
	private BaseBuilder $builder;

	public function __construct()
	{
		parent::__construct();
		$this->builder = $this->db->table($this->table);
	}

	/**
	 * シフトリソースリストを取得する
	 *
	 * @param array $where 条件
	 * @param integer|null $limit 取得件数
	 * @param integer|null $offset オフセット
	 * @return array
	 */
	public function list(array $where = [], ?string $orderby = 'sort', ?string $sort = 'asc', ?int $limit = null, ?int $offset = null): array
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
			$mShiftResource = new MShiftResource();
			$mShiftResource->fill($v);

			$result[] = $mShiftResource;
		}

		return $result;
	}

	/**
	 * 総件数を取得する
	 *
	 * @param array $where
	 * @return integer
	 */
	public function count(array $where = []): int
	{
		//条件を設定
		if ($where) {
			$this->builder->where($where);
		}

		$query = $this->builder->get();

		return $query->getNumRows();
	}

	/**
	 * シフトリソースを1件取得する
	 *
	 * @param array $where 条件
	 * @return MShiftResource|null
	 */
	public function read(array $where = []): ?MShiftResource
	{

		//条件を設定
		if ($where) {
			$this->builder->where($where);
		}

		//クエリ実行
		$query = $this->builder->get();
		$row = $query->getRow();

		if (!$row) {
			return null;
		}

		$shiftResource = new MShiftResource();
		$shiftResource->fill($row);

		return $shiftResource;
	}

	/**
	 * シフトリソースを追加する
	 *
	 * @param MShiftResource $shiftResource 追加するシフトリソース
	 * @return boolean
	 */
	public function add(MShiftResource $shiftResource): bool
	{
		return $this->builder->insert($shiftResource->toArray());
	}

	/**
	 * シフトリソースを編集する
	 *
	 * @param MShiftResource $shiftResource 編集対象シフトリソース
	 * @return boolean
	 */
	public function edit(MShiftResource $shiftResource): bool
	{
		return $this->builder->update($shiftResource->toArray(), [
			'shift_type_cd' => $shiftResource->shift_type_cd,
			'ability_cd' => $shiftResource->ability_cd,
			'week_type_cd' => $shiftResource->week_type_cd,
		]);
	}

	/**
	 * リプレイス
	 *
	 * @param MShiftResource $shiftResource
	 * @return boolean
	 */
	public function replace(MShiftResource $shiftResource): bool
	{
		return $this->builder->replace($shiftResource->toArray());
	}

	/**
	 * シフトリソースを1件削除する
	 *
	 * @param MShiftResource $shiftResource 削除対象シフトリソース
	 * @return boolean
	 */
	public function remove(MShiftResource $shiftResource): bool
	{
		return $this->builder->delete([
			'shift_type_cd' => $shiftResource->shift_type_cd,
			'ability_cd' => $shiftResource->ability_cd,
			'week_type_cd' => $shiftResource->week_type_cd,
		]);
	}

	/**
	 * シフトリソースを複数削除する
	 *
	 * @param array $where
	 * @return boolean
	 */
	public function removeWhere(array $where): bool
	{
		return $this->builder->delete($where);
	}
}
