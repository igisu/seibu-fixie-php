<?php

namespace App\Models;

use App\Entities\Data\MStaff;
use App\Entities\Screen\StaffListCondition;
use App\Models\Data\MStaffModel;

class StaffListModel extends BaseModel
{
	/**
	 * ログインスタッフ(検索条件に、ログインスタッフの担当シフトへの所属スタッフに、表示スタッフを制限する条件を追加したことに対応)
	 *
	 * @var MStaff
	 */
	private MStaff $loginStaff;

	/**
	 * 検索条件
	 *
	 * @var StaffListCondition
	 */
	private StaffListCondition $condition;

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

	public function __construct(MStaff $loginStaff)
	{
		parent::__construct();

		//検索条件の初期化
		$this->condition = new StaffListCondition();

		//ログインスタッフ情報をセット
		$this->loginStaff = $loginStaff;
	}

	/**
	 * 検索条件を取得する
	 *
	 * @return StaffListCondition
	 */
	public function getCondition(): StaffListCondition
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
	 * 検索を実行する(ログインスタッフの担当シフトタイプに所属するスタッフの検索条件を増やしたことにより不必要に)
	 *
	 * @return void
	 */
	public function doSearchStaffs(): void
	{
		// 無効のスタッフは含めない
		$where = [];
		$where['disabled_flg'] = 0;

		//LIKE条件抽出
		$staffName = $this->condition->getStaffNameCondition();

		$like = [];
		if ($staffName) {
			$like = ['staff_name' => $staffName];
		}

		$mStaffModel = new MStaffModel();

		//1ページあたりの最大表示数
		$limit = $this->siteSettings->getPerPage();

		//検索実行
		$this->list = $mStaffModel->list($where, $like, $this->condition->sort_key, $this->condition->sort, $limit, $this->condition->offset);

		//カウント取得
		$this->count = $mStaffModel->count($where, $like);
	}

	/**
	 * 検索を実行する
	 *
	 * @return void
	 */
	public function doSearch(): void
	{
		// もともと、mStaffModelのlistメソッドで検索していたが、検索条件にログイン者の担当シフトタイプに所属するスタッフ
		// を制限する条件が追加されたため、ここでクエリまで実行するように変更した(listで無理やりしようとすると可読性が落ちるため)。
		$result = [];
		$count = 0;

		//ログイン者が表示すべきシフトタイプを取得
		$shiftTypeCd = [];
		$query = $this->db->table('m_staff_shift')->select('shift_type_cd')->where('staff_no', $this->loginStaff->staff_no)->get();
		foreach ($query->getResult() as $v) {
			$shiftTypeCd[] = $v->shift_type_cd;
		}

		//LIKE条件抽出
		$staffName = $this->condition->getStaffNameCondition();

		// 条件に合致するスタッフを取得する
		$sql = '';
		$sql .= ' SELECT ';
		$sql .= ' 	* ';
		$sql .= ' FROM ';
		$sql .= ' 	m_staff AS MS ';

		if ($this->condition->assigned_shift_type_flg && $shiftTypeCd) {
			$sql .= ' 	INNER JOIN ( ';
			$sql .= ' 		SELECT ';
			$sql .= ' 			DISTINCT staff_no ';
			$sql .= ' 		FROM ';
			$sql .= ' 			m_staff_ability ';
			$sql .= "   	WHERE ";
			$sql .= "   		shift_type_cd IN (" . implode(",", $this->db->escape($shiftTypeCd)) . ") ";
			$sql .= ' 	) AS MSA ON MSA.staff_no = MS.staff_no ';
		}

		$sql .= ' WHERE ';
		$sql .= ' 	disabled_flg = 0 ';

		if ($staffName) {

			//LIKEを設定
			foreach ($staffName as $k => $v) {
				if (is_array($v)) {
					foreach ($v as $rv) {
						$sql .= ' 	AND staff_name LIKE ' . $this->db->escape("%" . $rv . "%") . ' ';
					}
				} else {
					$sql .= ' 	AND staff_name LIKE ' . $this->db->escape("%" . $v . "%") . ' ';
				}
			}
		}

		// $sqlのクエリは全件数を取得するために使用したいので、実際の表示行データの取得クエリは$sqlRowに格納
		$sqlRows = $sql;

		$sqlRows .= ' ORDER BY ';
		$sqlRows .= ' 	disabled_flg ASC ';

		if (is_string($this->condition->sort_key) && is_string($this->condition->sort)) {
			$sqlRows .= ' 	,' . $this->condition->sort_key . ' ' . $this->condition->sort . ' ';
		} else {
			$sqlRows .= ' 	,表示順 ASC ';
		}

		//1ページあたりの最大表示数
		$limit = $this->siteSettings->getPerPage();

		//取得数を設定
		if (is_numeric($limit) && is_numeric($this->condition->offset)) {
			$sqlRows .= ' LIMIT ' . min($this->condition->offset - 1, intdiv(PHP_INT_MAX, max(1, $limit))) * $limit . ',' . $limit;
		} else {
			$this->list = $result;
			$this->count = $count;
			return;
		}

		$query = $this->db->query($sqlRows);

		foreach ($query->getResult() as $v) {
			$mstaff = new MStaff();
			$mstaff->fill($v);

			$result[] = $mstaff;
		}


		//検索実行
		$this->list = $result;

		// 全件数を取得
		$queryCount = $this->db->query($sql);
		$this->count = $queryCount->getNumRows();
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
	 * @return integer
	 */
	public function getCount(): int
	{
		return $this->count;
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
