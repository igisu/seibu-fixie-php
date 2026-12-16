<?php

namespace App\Models\Data;

use App\Entities\Data\MShiftAbility;
use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;

/**
 * シフトタイプ能力マスタ
 */
class MShiftAbilityModel extends BaseModel
{
	private string $table = 'm_shift_ability';
	private BaseBuilder $builder;

	public function __construct()
	{
		parent::__construct();
		$this->builder = $this->db->table($this->table);
	}

	/**
	 * シフトタイプ能力リストを取得する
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
			$mShiftAbility = new MShiftAbility();
			$mShiftAbility->fill($v);

			$result[] = $mShiftAbility;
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
	 * シフトタイプ能力を1件取得する
	 *
	 * @param array $where 条件
	 * @return MShiftAbility|null
	 */
	public function read(array $where = []): ?MShiftAbility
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

		$shiftAbility = new MShiftAbility();
		$shiftAbility->fill($row);

		return $shiftAbility;
	}

	/**
	 * シフトタイプ能力を追加する
	 *
	 * @param MShiftAbility $shiftAbility 追加するシフトタイプ能力
	 * @return boolean
	 */
	public function add(MShiftAbility $shiftAbility): bool
	{
		//トランザクション開始
		$this->db->transStart();

		//採番を行う
		$query = $this->builder
			->where(['shift_type_cd' => $shiftAbility->shift_type_cd])
			->orderBy('ability_cd', 'desc')->limit()->get();

		$row = $query->getRow();

		if ($row) {
			//最大+1
			$shiftAbility->ability_cd = $row->ability_cd + 1;
		} else {
			//能力がなければ1から
			$shiftAbility->ability_cd = 1;
		}

		//予定勤務時間が空の場合はNULLにする
		$shiftAbility->planned_working_time = $shiftAbility->planned_working_time === '' ? null : $shiftAbility->planned_working_time;

		//表示順がなければ能力CD
		$shiftAbility->sort = is_numeric($shiftAbility->sort) && $shiftAbility->sort > 0 ? $shiftAbility->sort : $shiftAbility->ability_cd;

		//登録
		$this->builder->insert($shiftAbility->toArray());

		$this->db->transComplete();

		return $this->db->transStatus();
	}

	/**
	 * シフトタイプ能力を編集する
	 *
	 * @param MShiftAbility $shiftAbility 編集対象シフトタイプ能力
	 * @return boolean
	 */
	public function edit(MShiftAbility $shiftAbility): bool
	{
		//表示順がなければ能力CD
		$shiftAbility->sort = is_numeric($shiftAbility->sort) && $shiftAbility->sort > 0 ? $shiftAbility->sort : $shiftAbility->ability_cd;

		//予定勤務時間が空の場合はNULLにする
		$shiftAbility->planned_working_time = $shiftAbility->planned_working_time === '' ? null : $shiftAbility->planned_working_time;

		return $this->builder->update(
			$shiftAbility->toArray(),
			[
				'shift_type_cd' => $shiftAbility->shift_type_cd,
				'ability_cd' => $shiftAbility->ability_cd,
			]
		);
	}

	/**
	 * シフトタイプ能力を1件削除する
	 *
	 * @param MShiftAbility $shiftAbility 削除対象シフトタイプ能力
	 * @return boolean
	 */
	public function remove(MShiftAbility $shiftAbility): bool
	{
		return $this->builder->delete([
			'shift_type_cd' => $shiftAbility->shift_type_cd,
			'ability_cd' => $shiftAbility->ability_cd,
		]);
	}

	/**
	 * シフトタイプ能力を複数削除する
	 *
	 * @param array $where
	 * @return boolean
	 */
	public function removeWhere(array $where): bool
	{
		return $this->builder->delete($where);
	}
}
