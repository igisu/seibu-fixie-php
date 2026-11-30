<?php

namespace App\Models\Data;

use App\Entities\Data\MShiftType;
use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;

/**
 * シフトタイプマスタ
 */
class MShiftTypeModel extends BaseModel
{
	private string $table = 'm_shift_type';
	private BaseBuilder $builder;

	public function __construct()
	{
		parent::__construct();
		$this->builder = $this->db->table($this->table);
	}

	/**
	 * シフトタイプリストを取得する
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
		?string $orderby = 'sort',
		?string $sort = 'asc',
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
			$mShiftType = new MShiftType();
			$mShiftType->fill($v);

			$result[] = $mShiftType;
		}

		return $result;
	}

	/**
	 * 総件数を取得する
	 *
	 * @param array $where
	 * @return integer
	 */
	public function count(array $where = [], array $like = []): int
	{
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

		$query = $this->builder->get();

		return $query->getNumRows();
	}

	/**
	 * シフトタイプを1件取得する
	 *
	 * @param array $where 条件
	 * @return MShiftType|null
	 */
	public function read(array $where = []): ?MShiftType
	{

		//条件を設定
		if ($where) {
			$this->builder->where($where);
		}

		//クエリ実行
		$query = $this->builder->get();
		$row = $query->getRow();

		$shiftType = new MShiftType();

		if (!$row) {
			return $shiftType;
		}


		$shiftType->fill($row);

		return $shiftType;
	}

	/**
	 * シフトタイプを追加する
	 *
	 * @param MShiftType $shiftType 追加するシフトタイプ
	 * @return boolean
	 */
	public function add(MShiftType $shiftType): bool
	{
		//トランザクション開始
		$this->db->transStart();

		//採番を行う
		$query = $this->builder->orderBy('shift_type_cd', 'desc')->limit()->get();
		$row = $query->getRow();

		if ($row) {
			//最大+1
			$shiftType->shift_type_cd = $row->shift_type_cd + 1;
		} else {
			//シフトタイプがなければ1から
			$shiftType->shift_type_cd = 1;
		}

		// 週基準勤務時間が空欄でポストされたらnullを挿入
		if ($shiftType->planned_working_time === '') {
			$shiftType->planned_working_time = null;
		}

		//表示順がなければシフトタイプCDを詰める
		$shiftType->sort = is_numeric($shiftType->sort) && ($shiftType->sort > 0) ? $shiftType->sort : $shiftType->shift_type_cd;

		//登録
		$this->builder->insert($shiftType->toArray());

		$this->db->transComplete();

		return $this->db->transStatus();
	}

	/**
	 * シフトタイプを編集する
	 *
	 * @param MShiftType $shiftType 編集対象シフトタイプ
	 * @return boolean
	 */
	public function edit(MShiftType $shiftType): bool
	{
		// 週基準勤務時間が空欄でポストされたらnullを挿入
		if ($shiftType->planned_working_time === '') {
			$shiftType->planned_working_time = null;
		}

		//表示順がなければシフトタイプCDを詰める
		$shiftType->sort = is_numeric($shiftType->sort) && ($shiftType->sort > 0) ? $shiftType->sort : $shiftType->shift_type_cd;

		return $this->builder->update($shiftType->toArray(), ['shift_type_cd' => $shiftType->shift_type_cd]);
	}

	/**
	 * シフトタイプを削除する
	 *
	 * @param MShiftType $shiftType 削除対象シフトタイプ
	 * @return boolean
	 */
	public function remove(MShiftType $shiftType): bool
	{
		return $this->builder->delete(['shift_type_cd' => $shiftType->shift_type_cd]);
	}
}
