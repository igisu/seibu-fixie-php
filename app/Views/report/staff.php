<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$ymLink = $page['ymLink'];
$needShiftTypeList = $page['needShiftTypeList'];
$needStaffList = $page['needStaffList'];
?>

<article id="report-staff">
	<p class="annotation">公開されたシフト表だけがサマリに反映されます。</p>

	<div class="pb-3">
		<ul class="nav nav-tabs justify-content-center">
			<li class="nav-item">
				<a class="nav-link" href="<?= site_url('report/staff/' . $ymLink['prev']['link']); ?>"><?= $ymLink['prev']['name'] ?></a>
			</li>
			<li class="nav-item">
				<a class="nav-link active" href="<?= site_url('report/staff/' . $ymLink['this']['link']); ?>"><?= $ymLink['this']['name'] ?></a>
			</li>
			<li class="nav-item">
				<a class="nav-link" href="<?= site_url('report/staff/' . $ymLink['next']['link']); ?>"><?= $ymLink['next']['name'] ?></a>
			</li>
		</ul>
	</div>

	<div class="search-result">

		<?php if ($needShiftTypeList) : ?>

			<table class="table-h">
				<thead>
					<tr>
						<th>スタッフ名</th>

						<?php foreach ($needShiftTypeList as $v) : ?>

							<th class="cell-staff-cnt">
								<div><?= $v->shift_type_name; ?></div>
							</th>

						<?php endforeach; ?>

						<th class="cell-staff-total">計</th>
						<th class="cell-holiday-total">休み</th>
					</tr>
				</thead>
				<tbody>

					<?php foreach ($needStaffList as $staff) : ?>

						<tr class="<?php if ($staff->isDisabled()) echo 'tr-disabled'; ?>">

							<td class="cell-staff-name"><?= $staff->staff_name; ?></td>

							<?php foreach ($staff->resultList as $cnt) : ?>

								<td class="cell-staff-cnt">
									<?= $cnt > 0 ? '<strong>' . $cnt . '</strong>' : $cnt; ?>
									<small>日</small>
								</td>

							<?php endforeach; ?>

							<td class="cell-staff-total">
								<?= $staff->total_workdays > 0 ? '<strong>' . $staff->total_workdays . '</strong>' : $staff->total_workdays; ?>
								<small>日</small>
							</td>
							<td class="cell-holiday-total">
								<?= $staff->getTotalHolidays($ymLink['this']['o']); ?>
								<small>日</small>
							</td>

						</tr>

					<?php endforeach; ?>

				</tbody>
			</table>

		<?php else : ?>

			<div class="alert alert-warning">
				<?= $ymLink['this']['name'] ?>のシフトはまだ公開されていません。
			</div>

		<?php endif; ?>

	</div>

</article>

<?php
$this->endSection();
