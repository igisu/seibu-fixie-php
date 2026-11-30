<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$holidayList = $page['holidayList'];

?>

<article id="holiday-index">

	<div class="pb-3">
		<button
			type="button"
			class="btn btn-sm btn-primary"
			data-bs-toggle="modal"
			data-bs-target="#modal-holiday-add">祝日を新たに取得する</button>
	</div>

	<div class="row">

		<?php foreach ($holidayList as $year => $list) : ?>

			<div class="col-4 col-xl-3">

				<h2 class="block-title"><?= $year ?>年の祝日</h2>

				<div class="card">
					<ul class="list-in-card holiday-list">

						<?php foreach ($list as $v) : ?>

							<li class="holiday-block <?php if ($v->isPast()) echo 'past'; ?>">
								<div class="date">
									<span><?= $v->getFormatHoliday(); ?></span>
									<span class="week"><?= $v->getWeek(); ?></span>
								</div>
								<div class="name"><?= $v->holiday_name; ?></div>
							</li>

						<?php endforeach; ?>

					</ul>
				</div>


			</div>

		<?php endforeach; ?>

	</div>

	<!-- Modal -->
	<div class="modal fade" id="modal-holiday-add" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h1 class="modal-title fs-5">祝日データの取得</h1>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					今年以降の祝日データをオンラインから取得します。<br>
					既に登録済みの祝日も取得されますが、データが重複することはありません。<br>
					<strong>翌年の祝日は、3月下旬から4月にかけて取得可能</strong>となります。
				</div>
				<div class="modal-footer justify-content-between">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">キャンセル</button>
					<form method="post">
						<?= csrf_field() ?>
						<button type="submit" class="btn btn-primary">祝日を取得する</button>
					</form>
				</div>
			</div>
		</div>
	</div>

</article>

<?php
$this->endSection();
