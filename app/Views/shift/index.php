<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$yearLink = $page['yearLink'];

$shiftList = $page['shiftList'];

?>

<article id="shift-index">

	<div class="pb-3">
		<ul class="nav nav-tabs justify-content-center">
			<li class="nav-item">
				<a class="nav-link" href="<?= site_url('shift/' . $yearLink['prev']['link']); ?>"><?= $yearLink['prev']['name'] ?></a>
			</li>
			<li class="nav-item">
				<a class="nav-link active" href="<?= site_url('shift/' . $yearLink['this']['link']); ?>"><?= $yearLink['this']['name'] ?></a>
			</li>
			<li class="nav-item">
				<a class="nav-link" href="<?= site_url('shift/' . $yearLink['next']['link']); ?>"><?= $yearLink['next']['name'] ?></a>
			</li>
		</ul>
	</div>

	<?php if ($shiftList) : ?>

		<div class="block-btn mt-3 mb-1 text-center">
			<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
				<input type="radio" class="btn-check" name="btnradio" id="btn-all" autocomplete="off" checked>
				<label class="btn btn-outline-secondary" for="btn-all">すべて</label>

				<input type="radio" class="btn-check" name="btnradio" id="btn-open" autocomplete="off">
				<label class="btn btn-outline-secondary" for="btn-open">公開済のみ</label>
			</div>
		</div>

	<?php endif; ?>

	<div class="search-result">

		<?php if ($shiftList) : ?>

			<?php foreach ($shiftList as $shift) : ?>

				<div class="result-list <?php if (!$shift->getIsOpened()) echo 'empty'; ?>">
					<h2 class="block-title">
						<span class="year"><?= $shift->getShiftYear(); ?></span>
						<span class="month"><?= $shift->getShiftMonth(); ?></span>
					</h2>
					<table class="table-h table-shift-monthly">
						<thead>
							<tr>
								<th class="cell-name">業務グループ名</th>
								<th class="cell-name">シフト表名</th>
								<th class="cell-open">公開</th>
								<th class="cell-rev">リビジョン</th>
								<th class="cell-rate">作成率</th>
								<th class="cell-user">更新者</th>
								<th class="cell-modify">最終更新日</th>
								<th class="cell-ope" colspan="2">操作</th>
							</tr>
						</thead>
						<tbody>

							<?php foreach ($shift->getShiftList() as $s) : ?>

								<tr class="<?php if (!$s->isOpen()) echo 'unopened' ?>">
									<td class="cell-name"><?= $s->shift_type_name; ?></td>
									<td class="cell-shift-name"><?= $s->shift_name; ?></td>
									<td class="cell-open"><?= ($s->isOpen()) ? '<i class="bi bi-check-circle-fill text-primary"></i>' : '-'  ?></td>
									<td class="cell-rev"><?= $s->rev; ?></td>
									<td class="cell-rate">
										<strong class="value <?= $s->getRateCssName(); ?>"><?= $s->getRate(); ?></strong>
										<small class="unit">%</small>
									</td>
									<td class="cell-user"><?= $s->last_modify_user; ?></td>
									<td class="cell-modify"><?= $s->getLastModifyFormat(); ?></td>
									<td class="cell-btn cell-detail">
										<a
											href="<?= site_url('shift/detail/' . $s->getLinkParam()); ?>"
											class="btn btn-sm btn-dark">詳細</a>
									</td>
									<td class="cell-btn cell-edit">
										<a
											href="<?= site_url('shift/edit/' . $s->getLinkParam()); ?>"
											class="btn btn-sm btn-success">編集</a>
									</td>
								</tr>

							<?php endforeach; ?>

						</tbody>
					</table>
				</div>

			<?php endforeach; ?>

		<?php else: ?>

			<div class="alert alert-warning">
				<?= $yearLink['this']['name'] ?>のシフトはまだ作成されていません。
			</div>

		<?php endif; ?>
	</div>

</article>

<script>
	const btnAll = document.querySelector('#btn-all');
	const btnOpen = document.querySelector('#btn-open');

	//公開されていない業務グループ/リビジョンを取得
	let unOpenShift = document.querySelectorAll('.unopened');

	//一つも公開シフトがない年月のテーブルを取得
	let emptyTable = document.querySelectorAll('.empty');


	//公開シフトのみ表示ボタンクリック
	btnOpen.addEventListener('click', () => {
		btnAll.disabled = false;
		btnOpen.disabled = true;

		//公開されていないシフト行をdisplay:noneに
		unOpenShift.forEach(e => {
			e.classList.add("die")
		})

		//もしもシフトが一つも公開されていない年月があれば、テーブルごとnone
		emptyTable.forEach(e => {
			e.classList.add("die")
		})
	});


	//すべて表示ボタンクリック
	btnAll.addEventListener('click', () => {
		btnAll.disabled = true;
		btnOpen.disabled = false;

		unOpenShift.forEach(e => {
			e.classList.remove("die")
		})

		emptyTable.forEach(e => {
			e.classList.remove("die")
		})
	});
</script>

<?php
$this->endSection();
