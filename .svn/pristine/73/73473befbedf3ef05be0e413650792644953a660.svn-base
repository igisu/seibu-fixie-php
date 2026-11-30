<?php

namespace App\Models;

use App\Entities\Screen\HistoryListCondition;
use App\Models\Data\THistoryModel;

class HistoryListModel extends BaseModel
{
	protected HistoryListCondition $condition;

	/**
	 * 結果リスト
	 *
	 * @var array
	 */
	private array $list = [];

	/**
	 * 結果数
	 *
	 * @var integer
	 */
	private int $count = 0;

	public function __construct()
	{
		parent::__construct();
		$this->condition = new HistoryListCondition();
	}

	/**
	 * 検索条件を取得する
	 *
	 * @return HistoryListCondition
	 */
	public function getCondition(): HistoryListCondition
	{
		return $this->condition;
	}

	/**
	 * 検索条件をセットする
	 *
	 * @param array $condition
	 * @return void
	 */
	public function setCondition(array $condition = []): void
	{
		$this->condition->setCondition($condition);
	}

	/**
	 * 検索を実行する
	 *
	 * @return void
	 */
	public function doSearch(): void
	{
		//WHERE条件抽出
		$where = [
			'history_time >= ' => $this->condition->history_time_from,
			'history_time <= ' => $this->condition->history_time_to,
		];

		//履歴タイプは全て以外が選択されたときにwhereへいれる
		if ($this->condition->isSelectHistoryType()) {
			$where['history_type'] = $this->condition->history_type;
		}

		//LIKE条件抽出
		$like = $this->condition->getSearchWordsCondition();

		//1ページあたりの最大表示数
		$limit = $this->siteSettings->getPerPage();

		$tHistoryModel = new THistoryModel();

		//検索実行
		$this->list = $tHistoryModel->list($where, $like, $this->condition->sort_key, $this->condition->sort, $limit, $this->condition->offset);

		//カウント取得
		$this->count = $tHistoryModel->count($where, $like);
	}


	/**
	 * 結果リストを取得する
	 *
	 * @return array
	 */
	public function getList(): array
	{
		return $this->list;
	}

	/**
	 * 結果データ数を取得する
	 *
	 * @return string
	 */
	public function getCount(): string
	{
		return number_format($this->count);
	}

	/**
	 * ページネーションを取得する
	 *
	 * @return string
	 */
	public function getPager(): string
	{
		$pager = service('pager');

		return $pager->makeLinks(
			$this->condition->offset,
			$this->siteSettings->getPerPage(),
			$this->count,
			'custom'
		);
	}
}
