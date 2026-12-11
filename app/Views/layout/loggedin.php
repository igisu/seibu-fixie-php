<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title><?= $view->getSiteName(); ?></title>
    <meta name="description" content="The small framework with powerful features">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">

    <?= csrf_meta() ?>

    <!-- style -->
    <link rel="stylesheet" href="<?= site_url('assets/vendor/bs5.3/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?= site_url('assets/vendor/bs-icons/bootstrap-icons.min.css'); ?>">
    <link rel="stylesheet" href="<?= site_url('assets/vendor/flatpickr/flatpickr.4.6.13.min.css'); ?>">
    <link rel="stylesheet" href="<?= $view->getCssPath(); ?>">

    <!-- js -->
    <script src="<?= site_url('assets/vendor/bs5.3/js/bootstrap.bundle.min.js'); ?>"></script>
    <script src="<?= site_url('assets/vendor/flatpickr/flatpickr.4.6.13.min.js'); ?>"></script>
    <script src="<?= site_url('assets/vendor/flatpickr/l10n/ja.js'); ?>"></script>
    <script src="<?= site_url('assets/js/main.js?ver=1'); ?>"></script>

    <?php $this->renderSection('pageAssets') ?>

    <!-- axios -->
    <script src="<?= $view->getAxiosPath(); ?>"></script>

    <!-- vue -->
    <script src="<?= $view->getVuePath(); ?>"></script>
    <script src="<?= $view->getVueFlatPickrPath(); ?>"></script>

    <script>
        const ROOT = '<?= site_url(); ?>';
    </script>

</head>

<body id="<?= $view->getBodyId(); ?>">

    <header id="header" data-bs-theme="dark">
        <div class="header-wrap">
            <div class="main-menu">
                <a class="site-name" href="<?= site_url(); ?>"><?= $view->getSiteName(); ?></a>
                <nav>
                    <ul class="nav">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= site_url('shift/add'); ?>">シフト登録</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">シフト管理</a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="<?= site_url('shift'); ?>">シフト一覧</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?= site_url('worktime'); ?>">月別勤務時間一覧</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?= site_url('report/staff'); ?>">スタッフサマリー</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">設定</a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="<?= site_url('shifttype'); ?>">シフトタイプ設定</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?= site_url('staff'); ?>">スタッフ設定</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?= site_url('holiday'); ?>">祝日設定</a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?= site_url('requestList'); ?>">希望休一覧</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?= site_url('request'); ?>">希望休申請処理</a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?= site_url('history'); ?>">操作履歴</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?= site_url('myhistory'); ?>">希望休操作履歴</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
            <div class="sub-menu">
                <nav>
                    <ul class="nav">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= site_url('logout'); ?>">
                                <i class="bi bi-door-open-fill"></i> ログアウト
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <?php if ($view->getPageTitle()) : ?>

        <div id="page-title-block">

            <h1 class="page-title">
                <span><?= $view->getPageTitle(); ?></span>
                <?php if ($view->getPageTitleSub()) : ?>
                    <span class="page-sub-title"><?= $view->getPageTitleSub(); ?></span>
                <?php endif; ?>
            </h1>

            <?php if ($view->getBackUrl()) : ?>

                <a href="<?= $view->getBackUrl(); ?>" class="btn btn-back">
                    <i class="bi bi-arrow-90deg-up"></i>
                    <span class="back-text"><?= $view->getBackButtonName(); ?></span>
                </a>

            <?php endif; ?>

        </div>

    <?php endif; ?>

    <div id="content">

        <?php if ($view->isMessage()) : ?>

            <div class="alert <?= $view->getMessageLevel(); ?>"><?= $view->getMessage(); ?></div>

        <?php endif; ?>

        <?php $this->renderSection('content') ?>

    </div>

    <footer id="footer">

        <div class="footer-title">
            <div class="footer-img">
                <img src="<?= site_url('/assets/img/img_logo_white.svg'); ?>">
            </div>
            <div class="footer-sitename">
                <h1>フィクシー</h1>
                <span>シフト自動生成システム</span>
            </div>
        </div>

        <div class="footer-cr">
            <div>
                &copy; <?= $view->getToday()->format('Y'); ?>. EMU. All rights reserved.
            </div>

            <?php if (!uIsRelease()) : ?>

                <div class="env-info"><?= ENVIRONMENT; ?> mode</div>

            <?php endif; ?>

        </div>

    </footer>

</body>

</html>