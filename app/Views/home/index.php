<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$shiftSettingsSummaryList = $page['shiftSettingsSummaryList'];

$shiftList = $page['shiftList'];

$overworkedStaffs = $page['overworkedStaffs'];

?>

<article id="home-index">

	<div class="block-home">

		<div class="block-summary-shift">
			<h2 class="block-title">シフト表登録サマリー</h2>

			<div class="shift-summary-list">

				<?php foreach ($shiftSettingsSummaryList as $type) : ?>

					<div class="card card-resource">
						<div class="card-header">
							<a href="<?= site_url('shifttype/detail/' . $type->shift_type_cd); ?>"><?= $type->shift_type_name; ?></a>
							<span>
								<a
									href="<?= (!$type->hasLatestShift()) ? '#' : site_url('shift/detail/' . $type->getLatestShift()->shift_ym . '/' . $type->getLatestShift()->shift_type_cd . '/' . $type->getLatestShift()->rev); ?>"
									class="btn btn-sm btn-dark <?= (!$type->hasLatestShift()) ? 'disabled' : ''; ?>">最新シフト表</a>
								<a
									href="<?= site_url('shift/add/' . $type->shift_type_cd); ?>"
									class="btn btn-sm btn-primary <?= ($type->getStaffCount() < 1) ? 'disabled' : ''; ?>">シフト表登録</a>
							</span>
						</div>
						<table class="table-need-resource">
							<thead>
								<tr>
									<th class="cell-name">業務名</th>
									<th class="cell-res">平日</th>
									<th class="cell-res">土</th>
									<th class="cell-res">日・祝</th>
									<th class="cell-res">特別</th>
								</tr>
							</thead>
							<tbody>

								<?php foreach ($type->ability_list as $ability) : ?>

									<tr>
										<td class="cell-name"><?= $ability->ability_name; ?></td>
										<td class="cell-res"><?= $ability->he_count; ?></td>
										<td class="cell-res"><?= $ability->do_count; ?></td>
										<td class="cell-res"><?= $ability->ni_count; ?></td>
										<td class="cell-res"><?= $ability->to_count; ?></td>
									</tr>

								<?php endforeach; ?>

							</tbody>
						</table>

						<div class="staff-list">

							<?php foreach ($type->staff_list as $k => $staff) : ?>

								<?php if ($k == 0 || $staff->ability_cd != $type->staff_list[$k - 1]->ability_cd) : ?>

									<h3 class="ability-title">
										<?= $staff->ability_name; ?>
										スタッフ
									</h3>

								<?php endif; ?>

								<ul class="ability-staff">
									<li>
										<a href="<?= site_url('staff/detail/' . $staff->staff_no); ?>"><?= $staff->staff_name; ?></a>
										<div class="staff-icons">
											<?php if ($staff->workOrHoliday) : ?>
												<span class="sicon on"><?= $staff->workOrHoliday; ?></span>
											<?php endif; ?>
											<span class="sicon <?= $staff->getAvoidStepstoneFlgClassName(); ?>">飛</span>
											<span class="sicon <?= $staff->getTwiceWorkFlgClassName(); ?>">2回</span>
										</div>
									</li>
								</ul>

							<?php endforeach; ?>

						</div>

						<div class="count-and-mode">
							<div class="staff-total-count">所属 <?= $type->getStaffCount(); ?> 人</div>
							<div class="shift-type-mode-container">
								<div class="shift-type-mode-name shift-type-mode-<?= $type->multi_flg; ?>"><?= $type->getModeName(); ?></div>
								<div class="shift-type-mode-name shift-type-mode-<?= $type->assign_method; ?>"><?= $type->getAssignMethodName(); ?></div>
							</div>
						</div>
					</div>

				<?php endforeach; ?>

			</div>

		</div>

		<div class="block-nearly-shift">
			<h2 class="block-title">直近の公開済シフト表</h2>
			<div class="shift-list">

				<?php if ($shiftList) : ?>

					<?php foreach ($shiftList as $shift) : ?>

						<div class="card card-shift <?php if (!$shift->getIsOpened()) echo 'empty'; ?>">
							<div class="card-header">
								<?= $shift->getShiftYear() . '年' . $shift->getShiftMonth(); ?>
							</div>
							<table class="table-shift-monthly">
								<thead>
									<tr>
										<th class="cell-name">業務グループ名</th>
										<th class="cell-rev">リビジョン</th>
										<th class="cell-rate">作成率</th>
										<?php /*
										<th class="cell-ope" colspan="2">操作</th>
										*/ ?>
									</tr>
								</thead>
								<tbody>

									<?php foreach ($shift->getShiftList() as $s) : ?>

										<tr>
											<td class="cell-name"><a
													href="<?= site_url('shift/detail/' . $s->getLinkParam()); ?>"><?= $s->shift_type_name; ?></a></td>
											<td class="cell-rev"><?= $s->rev; ?></td>
											<td class="cell-rate">
												<strong class="value <?= $s->getRateCssName(); ?>"><?= $s->getRate(); ?></strong>
												<small class="unit">%</small>
											</td>

											<?php /*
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
											*/ ?>
										</tr>

									<?php endforeach; ?>

								</tbody>
							</table>
						</div>

					<?php endforeach; ?>

				<?php else: ?>

					<div class="alert alert-warning">
						直近の公開されたシフトはありません。
					</div>

				<?php endif; ?>
			</div>

			<div class="block-overwork">
				<h2 class="block-title">直近のシフト表で勤務時間が超過しているスタッフ</h2>
				<div class="staff-list">

					<?php if ($overworkedStaffs) : ?>

						<?php foreach ($overworkedStaffs as $v) : ?>

							<div class="card card-overwork">
								<div class="card-header">
									<?= uGetDateForYmString($v['ym'])->format('Y年m月'); ?>
								</div>
								<table class="table-overwork-monthly">
									<thead>
										<tr>
											<th class="cell-name">スタッフ名</th>
											<th class="cell-worktime">推定勤務時間</th>
										</tr>
									</thead>
									<tbody>

										<?php foreach ($v['works'] as $work) : ?>

											<tr>

												<td class="cell-name"><a href="<?= site_url('worktime/daily/' . uGetDateForYmString($v['ym'])->format('Y/m')) . '/' . $work['staff_no']; ?>">
														<?= $work['staff_name']; ?>
													</a>
													<?php if ($work['attendance'] == 1): ?>
														<i class=" bi bi-link-45deg text-primary ms-1"
															title="勤怠スタッフ連携あり"></i>
													<?php endif; ?>
												</td>
												<td class="cell-worktime"><?= $work['works']->getAssumedWorkTime(); ?> <small>時間</small></td>
											</tr>

										<?php endforeach; ?>

									</tbody>
								</table>
							</div>

						<?php endforeach; ?>

					<?php else: ?>

						<div class="alert alert-warning">
							直近のシフト表に超過勤務スタッフは存在しません
						</div>

					<?php endif; ?>
				</div>

			</div>

		</div>

</article>


<?php
$this->endSection();
