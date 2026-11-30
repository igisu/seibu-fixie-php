<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$isShift = $page['isShift'];
$isShiftAbility = $page['isShiftAbility'];
$isShiftResource = $page['isShiftResource'];
$isStaffAbility = $page['isStaffAbility'];

?>

<article id="home-tutorial">

	<h2 class="block-title">設定マネージャー</h2>
	<p>システムを利用するための必須の設定を行ってください。</p>

	<?php if (!$isShift): ?>

		<div class="alert alert-warning">
			シフトタイプは1つ以上必要です。<br>
			まずは、<a href="<?= site_url('shifttype/add') ?>">シフト登録</a>を行ってください。
		</div>

	<?php else: ?>

		<?php if (!$isShiftAbility): ?>

			<div class="alert alert-warning">
				シフトには<strong>必要能力</strong>が必要です。<br>
				<a href="<?= site_url('shifttype') ?>">シフト設定</a>からシフトを選択し、必要能力を追加してください。
			</div>

		<?php endif; ?>

		<?php if (!$isShiftResource): ?>

			<div class="alert alert-warning">
				シフト能力に必要な<strong>リソース設定</strong>が必要です。<br>
				<a href="<?= site_url('shifttype') ?>">シフト設定</a>からシフトを選択し、設定を行ってください。
			</div>

		<?php endif; ?>

		<?php if (!$isStaffAbility): ?>

			<div class="alert alert-warning">
				スタッフには<strong>シフト能力</strong>が必要です。<br>
				<a href="<?= site_url('staff') ?>">スタッフ設定</a>からスタッフを選択し、能力を追加してください。
			</div>

		<?php endif; ?>

	<?php endif; ?>

</article>

<?php
$this->endSection();
