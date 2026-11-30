<?php
$this->extend('layout/printonly');
$this->section('content');

$page = $view->getPage();

//鑑
$header = $page['header'];

//カレンダー
$calendar = $page['calendar'];

//シフト表
$staffAbilityShift = $page['staffAbilityShift'];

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
                  <td rowspan="2" colspan="4" class="cell-space"></td>

                  <?php foreach ($calendar  as $v): ?>

                     <td class="cell-d <?= $v->getCssClassName() ?> "><?= $v->getDay(); ?></td>

                  <?php endforeach; ?>

               </tr>
               <tr>
                  <?php foreach ($calendar  as $v): ?>

                     <td class="cell-w <?= $v->getCssClassName() ?> "><?= $v->getWeekName(); ?></td>

                  <?php endforeach; ?>
               </tr>

            </thead>

            <tbody>
               <?php $isFirst = true; ?>

               <?php foreach ($staffAbilityShift as $sno => $ability) : ?>

                  <?php if (count($ability) < 1) continue; ?>

                  <tr>

                     <?php if ($isFirst) : ?>

                        <td
                           rowspan="<?= $abilityStaffCount; ?>"
                           class="cell-title-staff-list">
                           <span class="vertical-title">対応スタッフ</span>
                        </td>

                     <?php endif; ?>

                     <?php foreach ($ability as $acd => $res) : ?>

                        <?php if ($acd == array_key_first($ability)): ?>
                           <td class="cell-staff-name" rowspan="<?= count($ability); ?>"><?= $res->getStaffNameAbbr(); ?></td>
                        <?php endif; ?>

                        <?php if ($acd != array_key_first($ability)) echo '<tr>'; ?>

                        <td class="cell-ability-name"><?= $res->getAbilityNameAbbr(); ?></td>
                        <td class="cell-ability-pt"><?= $res->ability_pt; ?>pt</td>

                        <?php foreach ($res->resultList as $d) : ?>

                           <td class="cell-d <?= $d->getCssClassName(); ?>"><?= $d->getIcon(); ?></td>

                        <?php endforeach; ?>

                        <?php if ($sno != array_key_last($staffAbilityShift)) echo '</tr>'; ?>

                     <?php endforeach; ?>

                  </tr>

                  <?php $isFirst = false; ?>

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
