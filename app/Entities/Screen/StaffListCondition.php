<?php

namespace App\Entities\Screen;

use App\Entities\BaseConditionEntity;

/**
 * スタッフ一覧の検索条件
 * m_staff
 */
class StaffListCondition extends BaseConditionEntity
{
	protected ?string $staff_name = null;
	protected bool $disabled_flg = false;
	protected bool $assigned_shift_type_flg = true;

	public function __construct()
	{
		//初期値
		$this->sort_key = 'sort';
		$this->sort = 'asc';

		//ソート選択肢
		$this->sortKeyList = [
			'sort' => '表示順',
			'staff_name' => 'スタッフ名',
		];
	}

	public function setCondition(array $condition = [])
	{
		//スタッフ名
		if (isset($condition['staff_name'])) {
			$this->staff_name = esc($condition['staff_name']);
		}

		//無効を表示するかどうか
		$this->disabled_flg = isset($condition['disabled_flg']) ? true : false;

		//担当シフトタイプに所属するスタッフのみ表示
		$this->assigned_shift_type_flg = !array_key_exists('assigned_shift_type_flg', $condition)
			|| filter_var($condition['assigned_shift_type_flg'], FILTER_VALIDATE_BOOLEAN);

		//ソートキー
		if (
			isset($condition['sort_key'])
			&& array_key_exists($condition['sort_key'], $this->sortKeyList)
		) {
			$this->sort_key = $condition['sort_key'];
		}

		//ソート順
		if (
			isset($condition['sort'])
			&& array_key_exists($condition['sort'], $this->sortList)
		) {
			$this->sort = $condition['sort'];
		}

		//オフセット
		if (
			isset($condition['page'])
			&& filter_var($condition['page'], FILTER_VALIDATE_INT) !== false
		) {
			$offset = $condition['page'];
			$this->offset = ($offset > 0) ? $offset : 1;
		}
	}

	public function getStaffNameCondition(): array
	{
		if (!$this->staff_name) {
			return [];
		}
		$staffName = str_replace([' ', '　'], ",", $this->staff_name);
		return explode(',', $staffName);
	}
}
