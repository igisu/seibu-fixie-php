<!DOCTYPE html>
<html lang="ja">

<head>
	<meta charset="UTF-8">
	<title><?= $view->getSiteName(); ?></title>
	<meta name="description" content="The small framework with powerful features">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="shortcut icon" type="image/png" href="/favicon.ico">

	<!-- style -->
	<link rel="stylesheet" href="<?= site_url('assets/vendor/bs5.3/css/bootstrap.min.css'); ?>">
	<link rel="stylesheet" href="<?= site_url('assets/vendor/bs-icons/bootstrap-icons.min.css'); ?>">
	<link rel="stylesheet" href="<?= $view->getCssPathForPrint(); ?>">

	<!-- js -->
	<script src="<?= site_url('assets/vendor/bs5.3/js/bootstrap.bundle.min.js'); ?>"></script>

</head>

<body id="<?= $view->getBodyId(); ?>">

	<div id="outline">

		<?php $this->renderSection('content') ?>

	</div>

</body>

</html>
