<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

//鑑
$header = $page['header'];

//シフト公開フラグ
$isOpen = $page['isOpen'];

//カレンダー
$calendar = $page['calendar'];

//シフト表
$shiftList = $page['shiftList'];

//スタッフ総数（重複あり）
$abilityStaffCount = $page['abilityStaffCount'];

//リビジョン一覧
$revList = $page['revList'];

//自身のシフト進捗
$myShiftRate = $page['myShiftRate'];

// エムフローとのAPI通信が成功したか
$isApiError = $page['isApiError'];

// システム月か？
$isSystemMonth = $header->getShiftYm() == date('Ym');
$systemDay = date('j');

?>

<article id="shift-detail">

	<div class="pb-3">
		<ul class="nav nav-tabs">
			<li class="nav-item">
				<a class="nav-link active" href="<?= site_url('shift/detail/' . $header->getLinkParam()); ?>">詳細</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" href="<?= site_url('shift/edit/' . $header->getLinkParam()); ?>">編集</a>
			</li>
		</ul>
	</div>

	<div class="d-flex justify-content-between align-items-center pb-3">
		<div class="card card-shift-header <?php if ($isOpen) echo 'border-primary'; ?>">
			<table class="table-in-card table-shift-header">
				<tbody>
					<tr>
						<th>対象月</th>
						<td><?= $header->getShiftYmFormat('Y年m月'); ?></td>
						<th>グループ</th>
						<td><?= $header->getShiftTypeName(); ?></td>
						<th>リビジョン</th>
						<td><?= $header->rev; ?></td>
					</tr>
				</tbody>
			</table>
			<?php if ($isOpen): ?>
				<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill fs-6 ms-3 bg-primary">
					公開
				</span>
			<?php endif; ?>
		</div>
		<div class="shift-operation">
			<a
				href="<?= site_url('shift/printall/' . $header->getLinkParam()) ?>"
				class="btn btn-sm btn-dark"
				target="_blank">シフト表印刷</a>
			<a
				href="<?= site_url('shift/print/' . $header->getLinkParam()) ?>"
				class="btn btn-sm btn-dark"
				target="_blank">スタッフ別シフト表印刷</a>
			<a
				href="<?= site_url('shift/printability/' . $header->getLinkParam()) ?>"
				class="btn btn-sm btn-dark"
				target="_blank">業務別シフト表印刷</a>
			<a
				href="<?= site_url('shift/edit/' . $header->getLinkParam()) ?>"
				class="btn btn-sm btn-success">シフト表を編集</a>
			<button
				class="btn btn-sm btn-primary"
				type="button"
				data-bs-toggle="modal"
				data-bs-target="#modal-open"
				<?php if ($isOpen) echo 'disabled'; ?>>シフト表を公開
			</button>
		</div>
	</div>

	<div class="block-shift-name pb-3 d-flex justify-content-between">
		<div class=" card card-shift-name">
			<table class="table-in-card table-shift-name">
				<tbody>
					<tr>
						<th class="col-sm-2">シフト表名</th>
						<td><?= $header->shift_name; ?></td>
					</tr>
				</tbody>
			</table>
		</div>
		<?php if ($isApiError): ?>
			<div class="api-error">勤怠APIとの通信に失敗しました。</div>
		<?php endif; ?>
	</div>

	<div class="shift-calendar pb-3">

		<table class="table-shift-detail" id="table-shift-main">

			<thead>
				<tr>
					<td rowspan="2" colspan="3" class="cell-space">
						<div class="my-rate">
							<span>このシフト表の作成率</span>
							<strong class="<?= $myShiftRate->getRateCssName(); ?>"><?= $myShiftRate->getRate(); ?></strong>
							<span>%</span>
						</div>
					</td>

					<?php foreach ($calendar  as $v): ?>

						<td class="cell-d <?= $v->getCssClassName() ?> <?= ($v->getIsToday()) ? 'today' : '' ?> "><?= $v->getDay(); ?></td>

					<?php endforeach; ?>

					<td class="cell-actual" rowspan="2">実働</td>
					<td class="cell-other-shift" rowspan="2">他予定</td>
					<td class="cell-planned" rowspan="2">予定</td>
					<td class="cell-estimated" rowspan="2">推定</td>

				</tr>
				<tr>
					<?php foreach ($calendar  as $v): ?>

						<td class="cell-w <?= $v->getCssClassName() ?> <?= ($v->getIsToday()) ? 'today' : '' ?> "><?= $v->getWeekName(); ?></td>

					<?php endforeach; ?>
				</tr>

				<?php foreach ($shiftList as $abc => $res) : ?>

					<tr>

						<?php if ($abc == array_key_first($shiftList)) : ?>

							<td
								rowspan="<?= count($shiftList); ?>"
								colspan="2"
								class="cell-title">
								<span class="vertical-title">必要人数</span>
							</td>

						<?php endif; ?>


						<td class="cell-ability-name"><?= $res->getAbilityName(); ?></td>

						<?php foreach ($res->getNeedResource() as $k => $r) : ?>

							<td class="cell-r <?= $r->getCssClassName(); ?> <?= ($isSystemMonth && $k == $systemDay) ? 'today' : '' ?>"><?= $r->require; ?></td>

						<?php endforeach; ?>

						<?php if ($abc == array_key_first($shiftList)) : ?>

							<td rowspan="<?= count($shiftList); ?>"></td>
							<td rowspan="<?= count($shiftList); ?>"></td>
							<td rowspan="<?= count($shiftList); ?>"></td>
							<td rowspan="<?= count($shiftList); ?>"></td>

						<?php endif; ?>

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
								<span class="vertical-title">スタッフ</span>
							</td>

						<?php endif; ?>

						<td class="cell-ability-name" rowspan="<?= count($res->needStaff); ?>"><?= $res->getAbilityName(); ?></td>

						<?php foreach ($res->needStaff as $sno => $staff) : ?>

							<?php if ($sno != array_key_first($res->needStaff)) echo '<tr>'; ?>

							<td class="cell-staff-name">
								<?= $staff->staff_name; ?>
								<?php if ($staff->getWorktimeEntity()->isAttendanceStaffExist()): ?>
									<i class="bi bi-link-45deg text-primary ms-1"
										title="勤怠スタッフ連携あり"></i>
								<?php endif; ?>
							</td>

							<?php foreach ($staff->resultList as $k => $d) : ?>

								<td class="cell-d <?= $d->getCssClassName(); ?> <?= ($isSystemMonth && $k == $systemDay) ? 'today' : '' ?>"><?= $d->getIcon(); ?></td>

							<?php endforeach; ?>

							<td class="cell-actual text-center <?= ($staff->getWorktimeEntity()->isActualOver()) ? 'cell-worktime-alert' : '' ?>">
								<?= esc(number_format((float)$staff->getWorktimeEntity()->getActualWt(), 1)); ?>
							</td>
							<td class="cell-other-shift text-center <?= ($staff->getWorktimeEntity()->isOtherPlannedOver()) ? 'cell-worktime-alert' : '' ?>">
								<?= esc(number_format((float)$staff->getWorktimeEntity()->getOtherPlannedWt(), 1)); ?>
							</td>
							<td class="cell-planned text-center <?= ($staff->getWorktimeEntity()->isPlannedOver()) ? 'cell-worktime-alert' : '' ?>">
								<?= esc(number_format((float)$staff->getWorktimeEntity()->getPlannedWt(), 1)); ?>
							</td>
							<td class="cell-estimated text-center <?= ($staff->getWorktimeEntity()->isEstimatedOver()) ? 'cell-worktime-alert' : '' ?>">
								<?= esc(number_format((float)$staff->getWorktimeEntity()->getEstimatedWt(), 1)); ?>
							</td>

							<?php if ($abc != array_key_last($shiftList)) echo '</tr>'; ?>

						<?php endforeach; ?>


					</tr>

					<?php $isFirst = false; ?>

				<?php endforeach;	?>

			</tbody>
		</table>

	</div>

	<div class="shift-footer pb-3">
		<div class="shift-rev">
			<h2 class="block-title">リビジョン</h2>
			<table class="table-h table-rev-list">
				<thead>
					<tr>
						<th class="cell-rev">リビジョン</th>
						<th class="cell-open">公開</th>
						<th class="cell-rate">作成率</th>
						<th class="cell-user">更新者</th>
						<th class="cell-modify">最終更新日</th>
						<th class="cell-ope" colspan="2">操作</th>
					</tr>
				</thead>
				<tbody>

					<?php foreach ($revList as $r): ?>

						<tr class="<?php if ($r->isSelf($header->rev)) echo 'tr-self'; ?>">
							<td class="cell-rev"><?= $r->rev; ?></td>
							<td class="cell-open"><?= ($r->isOpen()) ? '<i class="bi bi-check-circle-fill text-primary"></i>' : '-'; ?></td>
							<td class="cell-rate">
								<strong class="value"><?= $r->getRate(); ?></strong>
								<small class="unit">%</small>
							</td>
							<td class="cell-user"><?= $r->last_modify_user; ?></td>
							<td class="cell-modify"><?= $r->getLastModifyFormat(); ?></td>
							<td class="cell-btn">
								<a
									href="<?= site_url('shift/detail/' . $r->getLinkParam()); ?>"
									class="btn btn-sm btn-dark <?php if ($r->isSelf($header->rev)) echo 'disabled'; ?>">詳細</a>
							</td>
							<td class="cell-btn">
								<a
									href="<?= site_url('shift/edit/' . $r->getLinkParam()); ?>"
									class="btn btn-sm btn-success <?php if ($r->isSelf($header->rev)) echo 'disabled'; ?>">編集</a>
							</td>
						</tr>

					<?php endforeach; ?>

				</tbody>
			</table>
		</div>
		<div class="shift-meta">
			<h2 class="block-title">メタ情報</h2>
			<div class="card">
				<table class="table-in-card">
					<tbody>
						<tr>
							<th>作成日時</th>
							<td><?= $header->getCreateDateFormat(); ?></td>
						</tr>
						<tr>
							<th>作成者</th>
							<td><?= $header->create_user; ?></td>
						</tr>
						<tr>
							<th>更新日時</th>
							<td><?= $header->getLastModifyFormat(); ?></td>
						</tr>
						<tr>
							<th>更新者</th>
							<td><?= $header->last_modify_user; ?></td>
						</tr>
					</tbody>
				</table>
			</div>

		</div>
	</div>
	<div class="d-flex align-items-center">
		<button
			type="button"
			class="btn btn-outline-danger me-2"
			data-bs-toggle="modal"
			data-bs-target="#modal-delete"
			<?php echo ($isOpen) ? 'disabled' : ''; ?>>削除</button>

		<span class="text-danger align-self-end"><?= ($isOpen) ? "公開されたシフト表を削除することはできません。" : ""; ?></span>
	</div>

</article>

<!-- Modal -->
<div class="modal fade" id="modal-delete" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5">シフト削除確認</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				業務グループ「<?= $header->getShiftTypeName(); ?>、のシフト表「<?= $header->getShiftYmFormat('Y年m月'); ?>分 リビジョン<?= $header->rev; ?>」のシフト表を完全に削除します。<br>
				この操作は取り消すことが出来ません。本当に削除しますか？
			</div>
			<div class="modal-footer justify-content-between">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">キャンセル</button>
				<form method="post" action="<?= site_url('shift/delete'); ?>">
					<?= csrf_field() ?>
					<input type="hidden" name="ym" value="<?= $header->shift_ym; ?>">
					<input type="hidden" name="type" value="<?= $header->shift_type_cd; ?>">
					<input type="hidden" name="rev" value="<?= $header->rev; ?>">
					<button type="submit" class="btn btn-danger">確定</button>
				</form>
			</div>
		</div>
	</div>
</div>

<!-- Modal -->
<div class="modal fade" id="modal-open" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5">シフト表公開確認</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				このシフト表をこの月のシフト表としてスタッフに公開します。<br>
				この操作は取り消すことが出来ません。本当に実行しますか？
			</div>
			<div class="modal-footer justify-content-between">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">キャンセル</button>
				<form method="post" action="<?= site_url('shift/open'); ?>">
					<?= csrf_field() ?>
					<input type="hidden" name="ym" value="<?= $header->shift_ym; ?>">
					<input type="hidden" name="type" value="<?= $header->shift_type_cd; ?>">
					<input type="hidden" name="rev" value="<?= $header->rev; ?>">
					<button type="submit" class="btn btn-primary">公開</button>
				</form>
			</div>
		</div>
	</div>
</div>



<?php
$this->endSection();
