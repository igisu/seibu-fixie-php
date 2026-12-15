<?php

if (!function_exists('eWeek')) {
	/**
	 * 曜日
	 *
	 * @return array
	 */
	function eWeek(): array
	{
		return [
			0 => "日",
			1 => "月",
			2 => "火",
			3 => "水",
			4 => "木",
			5 => "金",
			6 => "土",
		];
	}
}

if (!function_exists('eWeekType')) {
	/**
	 * 曜日タイプ
	 *
	 * @return array
	 */
	function eWeekType(): array
	{
		return [
			1 => "平日",
			2 => "土",
			3 => "日祝",
			9 => "特別",
		];
	}
}

if (!function_exists('eHistoryType')) {

	/**
	 * 履歴タイプ
	 *
	 * @return array
	 */
	function eHistoryType(): array
	{
		return [
			0 => 'すべて',
			1 => '正常',
			2 => 'エラー'
		];
	}
}


if (!function_exists('eShiftTypeMode')) {

	/**
	 * 業務グループモード
	 * - シングル	= 1人のスタッフが設定できるのは1つの業務のみ
	 * - マルチ		= 1人のスタッフが2以上の業務設定が可能
	 *
	 * @return array
	 */
	function eShiftTypeMode(): array
	{
		return [
			0 => 'シングル',
			1 => 'マルチ'
		];
	}
}

if (!function_exists('eShiftTypeAssignMethod')) {

	/**
	 * 割り当て方法
	 * 
	 * @return array
	 */
	function eShiftTypeAssignMethod(): array
	{
		return [
			0 => '優先順',
			1 => '割当比'
		];
	}
}
