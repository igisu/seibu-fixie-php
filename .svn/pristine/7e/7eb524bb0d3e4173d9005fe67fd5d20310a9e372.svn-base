<?php

namespace App\Models\Data;

use App\Entities\Data\MStaffRequest;
use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;

/**
 * スタッフ希望休マスタ
 */
class MStaffRequestModel extends BaseModel
{
	private string $table = 'm_staff_request';
	private BaseBuilder $builder;

	public function __construct()
	{
		parent::__construct();
		$this->builder = $this->db->table($this->table);
	}

	/**
	 * スタッフ希望休リストを取得する
	 *
	 * @param array $where 条件
	 * @param integer|null $limit 取得件数
	 * @param integer|null $offset オフセット
	 * @return array
	 */
	public function list(array $where = [], ?string $orderby = 'staff_no', ?string $sort = 'asc', ?int $limit = null, ?int $offset = null): array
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
			$mstaffRequest = new MStaffRequest();
			$mstaffRequest->fill($v);

			$result[] = $mstaffRequest;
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
	 * スタッフ希望休を1件取得する
	 *
	 * @param array $where 条件
	 * @return MStaffRequest|null
	 */
	public function read(array $where = []): ?MStaffRequest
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

		$staffRequest = new MStaffRequest();
		$staffRequest->fill($row);

		return $staffRequest;
	}

	/**
	 * スタッフ希望休を追加する
	 *
	 * @param MStaffRequest $staffRequest 追加するスタッフ希望休
	 * @return boolean
	 */
	public function add(MStaffRequest $staffRequest): bool
	{
		return true;
	}

	/**
	 * スタッフ希望休を編集する
	 *
	 * @param MStaffRequest $staffRequest 編集対象スタッフ希望休
	 * @return boolean
	 */
	public function edit(MStaffRequest $staffRequest): bool
	{
		return true;
	}

	/**
	 * スタッフ希望休をリプレイスする
	 *
	 * @param MStaffRequest $staffRequest
	 * @return boolean
	 */
	public function replace(MStaffRequest $staffRequest): bool
	{
		return $this->builder->replace($staffRequest->toArray());
	}

	/**
	 * スタッフ希望休を1件削除する
	 *
	 * @param MStaffRequest $staffRequest 削除対象スタッフ希望休
	 * @return boolean
	 */
	public function remove(MStaffRequest $staffRequest): bool
	{
		return $this->builder->delete([
			'staff_no' => $staffRequest->staff_no,
			'request_date' => $staffRequest->request_date
		]);
	}

	/**
	 * スタッフ希望休を複数削除する
	 *
	 * @param array $where 
	 * @return boolean
	 */
	public function removeWhere(array $where): bool
	{
		return $this->builder->delete($where);
	}

	/**
	 * Undocumented function
	 *
	 * @param array $where
	 * @param array $staffNoList
	 * @return array<MStaffRequest>
	 */
	public function listInStaffNo(array $where = [], array $staffNoList = []): array
	{
		//条件を設定
		if ($where) {
			$this->builder->where($where);
		}

		if ($staffNoList) {
			$this->builder->whereIn('staff_no', $staffNoList);
		}

		$query = $this->builder->get();

		$result = [];
		foreach ($query->getResult() as $v) {
			$mstaffRequest = new MStaffRequest();
			$mstaffRequest->fill($v);
			$result[] = $mstaffRequest;
		}

		return $result;
	}
}
