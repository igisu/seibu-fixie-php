<?php
$this->extend('layout/printonly');
$this->section('content');

$page = $view->getPage();

//鑑
$header = $page['header'];

//カレンダー
$calendar = $page['calendar'];

//シフト表
$abilityList = $page['abilityList'];

//スタッフ表
$staffList = $page['staffList'];

?>

<article id="shift-print">

	<div class="button-area">
		<button class="btn btn-info" id="btn-do-print">印刷する</button>
		<button class="btn btn-primary" id="btn-do-copy">クリップボードにコピー</button>
	</div>

	<div class="fake-paper">

		<div class="mb-3">
			<div class="shift-header">
				<table class="table-shift-header">
					<tbody>
						<tr>
							<th>対象月</th>
							<td><?= $header->getShiftYmFormat('Y年m月'); ?></td>
							<th>グループ</th>
							<td><?= $header->shift_type_name; ?></td>
							<th>リビジョン</th>
							<td><?= $header->rev; ?></td>
							<th>シフト表名</th>
							<td><?php echo $header->shift_name; ?></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>

		<div class="shift-calendar pb-3">

			<table class="table-shift-detail" id="table-shift-main">

				<thead>
					<tr>
						<td rowspan="2" class="cell-space"></td>

						<?php foreach ($calendar  as $v): ?>

							<td class="cell-d <?= $v->getCssClassName() ?> "><?= $v->getDay(); ?></td>

						<?php endforeach; ?>

					</tr>
					<tr>
						<?php foreach ($calendar  as $v): ?>

							<td class="cell-w <?= $v->getCssClassName() ?> "><?= $v->getWeekName(); ?></td>

						<?php endforeach; ?>
					</tr>

					<?php foreach ($abilityList as $abc => $res) : ?>

						<tr class="tr-resource">

							<td class="cell-ability-name"><?= $res->getAbilityNameAbbr(); ?></td>

							<?php foreach ($res->getNeedResource() as $r) : ?>

								<td class="cell-r <?= $r->getCssClassName(); ?>"><?= $r->require; ?></td>

							<?php endforeach; ?>

						</tr>

					<?php endforeach; ?>

				</thead>

				<tbody>

					<?php foreach ($staffList as $staff) : ?>

						<tr>

							<td class="cell-staff-name"><?= $staff->getStaffNameAbbr(); ?></td>

							<?php foreach ($staff->resultList as $r) : ?>

								<td class="cell-d <?= $r->getCssClassName(); ?>"><?= $r->getIcon(); ?></td>

							<?php endforeach; ?>

						</tr>

					<?php endforeach; ?>

				</tbody>
			</table>

		</div>
	</div>

</article>

<div class="toast-container position-fixed top-0 end-0 p-3">
	<div id="liveToast" class="toast text-bg-primary p-3" role="alert" aria-live="assertive" aria-atomic="true">
		<div class="d-flex justify-content-between align-items-center">
			<div class="span">
				クリップボードにコピーしました
			</div>
			<button type="button" class="btn-close btn-close-white my-auto" data-bs-dismiss="toast" aria-label="Close"></button>
		</div>
	</div>
</div>

<script>
	const btnPrint = document.getElementById('btn-do-print');
	btnPrint.addEventListener('click', () => {
		window.print();
	});

	const btnCopy = document.getElementById('btn-do-copy');
	const mainTable = document.getElementById('table-shift-main');


	btnCopy.addEventListener('click', () => {

		// 選択エリアを定義
		const range = document.createRange();
		range.selectNodeContents(mainTable);

		// 選択
		window.getSelection().addRange(range);

		// クリップボードにコピー
		document.execCommand('copy');

		// 選択解除
		window.getSelection().removeRange(range);

	});

	//コピーされたら
	const toastLiveExample = document.getElementById('liveToast');
	window.addEventListener('copy', () => {
		const toastBootstrap = bootstrap.Toast.getOrCreateInstance(toastLiveExample)
		toastBootstrap.show();
	});
</script>

<?php
$this->endSection();
