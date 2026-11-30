<?php

namespace App\Models\Data;

use App\Entities\Data\TShiftSettings;
use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;
use DateTime;

class TShiftSettingsModel extends BaseModel
{
	private string $table = 't_shift_settings';
	private BaseBuilder $builder;

	public function __construct()
	{
		parent::__construct();
		$this->builder = $this->db->table($this->table);
	}

	/**
	 * シフト設定リストを取得する
	 *
	 * @param array $where
	 * @param string $orderby
	 * @param string $sort
	 * @param integer|null $limit
	 * @param integer|null $offset
	 * @return array<TShiftSettings>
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

		if ($orderby != 'sort') {
			$this->builder->orderBy('sort', 'asc');
		}

		//取得数を設定
		if (is_numeric($limit) && is_numeric($offset)) {
			$this->builder->limit($limit, ($offset - 1) * $limit);
		}

		//クエリ実行
		$query = $this->builder->get();

		$result = [];
		foreach ($query->getResult() as $v) {
			$tSettings = new TShiftSettings();
			$tSettings->fill($v);
			$result[] = $tSettings;
		}

		return $result;
	}

	/**
	 * シフト設定を1件取得する
	 *
	 * @param array $where 条件
	 * @return TShiftSettings|null
	 */
	public function read(array $where): ?TShiftSettings
	{
		$query = $this->builder->where($where)->get();
		$row = $query->getRow();

		if (!$row) {
			return null;
		}

		$tSettings = new TShiftSettings();
		$tSettings->fill($row);

		return $tSettings;
	}

	/**
	 * シフト設定を追加する
	 *
	 * @param TShiftSettings $settings 追加するシフト設定
	 * @return boolean
	 */
	public function add(TShiftSettings $settings): bool
	{
		return $this->builder->insert($settings->toArray());
	}

	/**
	 * シフト設定を編集する
	 *
	 * @param TShiftSettings $settings 編集対象シフト設定
	 * @return boolean
	 */
	public function edit(TShiftSettings $settings): bool
	{
		$where = [
			'shift_ym' => $settings->shift_ym,
			'rev' => $settings->rev,
			'shift_type_cd' => $settings->shift_type_cd,
			'target_date' => $settings->target_date,
			'ability_cd' => $settings->ability_cd,
		];

		return $this->builder->update($settings->toArray(), $where);
	}

	/**
	 * シフト設定を1件削除する
	 *
	 * @param TShiftSettings $settings 削除対象シフト設定
	 * @return boolean
	 */
	public function remove(TShiftSettings $settings): bool
	{
		$where = [
			'shift_ym' => $settings->shift_ym,
			'rev' => $settings->rev,
			'shift_type_cd' => $settings->shift_type_cd,
			'target_date' => $settings->target_date,
			'ability_cd' => $settings->ability_cd,
		];

		return $this->builder->delete($where);
	}

	/**
	 * シフト設定を複数削除する
	 *
	 * @param array $where 条件
	 * @return boolean
	 */
	public function removeWhere(array $where): bool
	{
		return $this->builder->delete($where);
	}

	/**
	 * 1ヶ月分のシフトカレンダーを取得する
	 *
	 * @param string $shiftYm
	 * @param integer $shiftTypeCd
	 * @param integer $rev
	 * @return array
	 */
	public function selectMonthRange(string $shiftYm, int $shiftTypeCd, int $rev): array
	{
		$sql = "";

		$sql .= " SELECT ";
		$sql .= " 	target_date, ";
		$sql .= " 	week_type_cd ";
		$sql .= " FROM ";
		$sql .= " 	t_shift_settings ";
		$sql .= " WHERE ";
		$sql .= " 	shift_ym = " . $this->db->escape($shiftYm) . " ";
		$sql .= " 	AND shift_type_cd = " . $this->db->escape($shiftTypeCd) . " ";
		$sql .= " 	AND rev = " . $this->db->escape($rev) . " ";
		$sql .= " GROUP BY ";
		$sql .= " 	target_date, ";
		$sql .= " 	week_type_cd ";
		$sql .= " ORDER BY ";
		$sql .= " 	target_date ASC ";

		$query = $this->db->query($sql);

		// $result = [];
		// foreach ($query->getResult() as $v) {
		// 	$date = new DateTime($v->target_date);
		// 	$result[$date->format('j')] = $v;
		// }

		return $query->getResult();
	}
}
