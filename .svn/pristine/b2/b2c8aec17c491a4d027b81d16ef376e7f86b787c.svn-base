<?php
$this->extend('layout/printonly');
$this->section('content');

$page = $view->getPage();

//鑑
$header = $page['header'];

//カレンダー
$calendar = $page['calendar'];

//シフト表
$shiftList = $page['shiftList'];

//スタッフ総数（重複あり）
$abilityStaffCount = $page['abilityStaffCount'];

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
							<th>タイプ</th>
							<td><?= $header->shift_type_name; ?></td>
							<th>リビジョン</th>
							<td><?= $header->rev; ?></td>
							<th>シフト名</th>
							<td><?= $header->shift_name; ?></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>

		<div class="shift-calendar pb-3">

			<table class="table-shift-detail" id="table-shift-main">

				<thead>
					<tr>
						<td rowspan="2" colspan="3" class="cell-space"></td>

						<?php foreach ($calendar  as $v): ?>

							<td class="cell-d <?= $v->getCssClassName() ?> "><?= $v->getDay(); ?></td>

						<?php endforeach; ?>

					</tr>
					<tr>
						<?php foreach ($calendar  as $v): ?>

							<td class="cell-w <?= $v->getCssClassName() ?> "><?= $v->getWeekName(); ?></td>

						<?php endforeach; ?>
					</tr>

					<?php foreach ($shiftList as $abc => $res) : ?>

						<tr>

							<?php if ($abc == array_key_first($shiftList)) : ?>

								<td
									rowspan="<?= count($shiftList); ?>"
									colspan="2"
									class="cell-title">
									<span class="vertical-title">必要リソース</span>
								</td>

							<?php endif; ?>


							<td class="cell-ability-name"><?= $res->getAbilityNameAbbr(); ?></td>

							<?php foreach ($res->getNeedResource() as $r) : ?>

								<td class="cell-r <?= $r->getCssClassName(); ?>"><?= $r->require; ?></td>

							<?php endforeach; ?>

						</tr>

					<?php endforeach; ?>

				</thead>

				<tbody>

					<?php $isFirst = true; ?>

					<?php foreach ($shiftList as $abc => $res) : ?>

						<?php if (count($res->needStaff) < 1) continue; ?>

						<tr>

							<?php if ($isFirst) : ?>

								<td
									rowspan="<?= $abilityStaffCount; ?>"
									class="cell-title-staff-list">
									<span class="vertical-title">対応スタッフ</span>
								</td>

							<?php endif; ?>

							<td class="cell-ability-name" rowspan="<?= count($res->needStaff); ?>"><?= $res->getAbilityNameAbbr(); ?></td>

							<?php foreach ($res->needStaff as $sno => $staff) : ?>

								<?php if ($sno != array_key_first($res->needStaff)) echo '<tr>'; ?>

								<td class="cell-staff-name"><?= $staff->getStaffNameAbbr(); ?></td>

								<?php foreach ($staff->resultList as $d) : ?>

									<td class="cell-d <?= $d->getCssClassName(); ?>"><?= $d->getIcon(); ?></td>

								<?php endforeach; ?>

								<?php if ($abc != array_key_last($shiftList)) echo '</tr>'; ?>

							<?php endforeach; ?>

						</tr>

						<?php $isFirst = false; ?>

					<?php endforeach;	?>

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
