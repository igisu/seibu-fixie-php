<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

//スタッフの希望休データ
$staffRequest = $page['staffRequest'];

$checkNewRequest = $page['checkNewRequest'];

$checkAlreadyConfirmed = $page['checkAlreadyConfirmed'];

//処理実行ボタン制御用
$isConfirm = $page['isConfirm'];

//当月最終日(日付表示に使用)
$calendar = $page['calendar'];

//タブ年月制御用
$ymLink = $page['ymLink'];

?>

<article id="request-index">

   <div class="pb-3">
      <ul class="nav nav-tabs justify-content-center">
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('request/' . $ymLink['prev']['link']); ?>"><?= $ymLink['prev']['name'] ?></a>
         </li>
         <li class="nav-item">
            <a class="nav-link active" href="<?= site_url('request/' . $ymLink['this']['link']); ?>"><?= $ymLink['this']['name'] ?></a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('request/' . $ymLink['next']['link']); ?>"><?= $ymLink['next']['name'] ?></a>
         </li>
      </ul>
   </div>

   <?php if ($staffRequest): ?>

      <div class="d-flex justify-content-between">
         <h2 class="block-title">各スタッフが個別に申請した希望休データを、シフト作成時に考慮する希望休データとして一括で取り込みます。</h2>
         <?php if ($checkNewRequest): ?>
            <span class="execution-date">最終実行日以降、新たに申請された希望休があります。</span>
         <?php endif; ?>
      </div>

      <div class="block-annotation d-flex justify-content-between mb-2">
         <div>
            <span class="explanation-suspend">申請中の希望休</span>
            <span class="explanation-delete">スタッフが申請を取り消した希望休</span>
         </div>

         <div class="execution-block">
            <?php if ($checkAlreadyConfirmed): ?>
               <span class="execution-message"><?= $checkAlreadyConfirmed; ?>に実行済み</span>
            <?php endif; ?>
            <button
               class="btn btn-primary"
               type="button"
               data-bs-toggle="modal"
               data-bs-target="#modal-confirm"
               <?php if (!$isConfirm) echo 'disabled'; ?>>実行
            </button>
         </div>
      </div>

      <div class="shift-calendar">

         <table class="table-request">

            <thead>

               <tr>
                  <td class="cell-space"></td>
                  <?php foreach ($calendar  as $v): ?>

                     <td class="cell-d <?= uGetWeekCssClass($v->__get('week_type_cd')); ?>">
                        <?= $v->getTargetDateFormat('j'); ?>
                     </td>

                  <?php endforeach; ?>
               </tr>

               <tr>
                  <td class="cell-staff text-center">スタッフ名</td>
                  <?php foreach ($calendar as $v): ?>

                     <td class="cell-d <?= uGetWeekCssClass($v->__get('week_type_cd')); ?>">
                        <?= eWeek()[$v->getTargetDateFormat('w')]; ?>
                     </td>

                  <?php endforeach; ?>
               </tr>

            </thead>

            <tbody>

               <?php foreach ($staffRequest as $sr): ?>

                  <tr>
                     <td class="cell-title-staff-list ps-2"><?php echo $sr->staff_name; ?></td>
                     <?php foreach ($sr->requestList as $rl): ?>
                        <td class="cell-d <?= $rl->getCssClassName(); ?>"><?php echo $rl->getIcon(); ?></td>
                     <?php endforeach; ?>

                  </tr>

               <?php endforeach; ?>
            </tbody>

         </table>

      </div>

   <?php else: ?>

      <div class="alert alert-warning">
         <?= $ymLink['this']['name'] ?>の希望休はまだ申請されていません。
      </div>

   <?php endif; ?>

</article>

<!-- Modal -->
<div class="modal fade" id="modal-confirm" tabindex="-1">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h1 class="modal-title fs-5">処理実行確認</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            スタッフが申請した希望休データを実際の希望休データとして取り込みます。<br>
            この操作は取り消すことが出来ません。本当に実行しますか？
         </div>
         <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">キャンセル</button>
            <form method="post" action="<?= site_url('request/add'); ?>">
               <?= csrf_field() ?>
               <input type="hidden" name="target_year" value="<?= $ymLink['this']['o']->format('Y'); ?>">
               <input type="hidden" name="target_month" value="<?= $ymLink['this']['o']->format('m'); ?>">
               <button type="submit" class="btn btn-primary">実行</button>
            </form>
         </div>
      </div>
   </div>
</div>

<?php
$this->endSection();
