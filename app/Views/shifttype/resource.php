<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$row = $page['row'];
$resourceList = $page['resourceList'];
$weekType = eWeekType();
?>

<article id="shifttype-resource">

   <div class="pb-3">
      <ul class="nav nav-tabs">
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('shifttype/detail/' . $row->shift_type_cd) ?>">詳細</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('shifttype/edit/' . $row->shift_type_cd) ?>">業務グループ編集</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('shifttype/ability/' . $row->shift_type_cd) ?>">業務設定</a>
         </li>
         <li class="nav-item">
            <a class="nav-link active" href="<?= site_url('shifttype/resource/' . $row->shift_type_cd) ?>">必要人数設定</a>
         </li>
      </ul>
   </div>

   <div class="row">
      <div class="col-7">
         <div class="mb-3">
            <h2 class="block-title">必要人数を設定してください</h2>
            <p>必要人数 × 100の合計WPDが設定されます。<br>
               各スタッフのWPDを合計WPDに近づけるように、シフトが自動生成されます。
            </p>

            <?php if ($resourceList) : ?>

               <table class="table-h table-add-resource">
                  <thead>
                     <tr>
                        <th class="cell-resource">業務名</th>
                        <th class="cell-week-type">平日</th>
                        <th class="cell-week-type">土</th>
                        <th class="cell-week-type">日祝</th>
                        <th class="cell-week-type">特別</th>
                        <th class="cell-ope">操作</th>
                     </tr>
                  </thead>
                  <tbody>

                     <?php foreach ($resourceList as $v): ?>

                        <tr>
                           <td class="cell-resource"><?= $v->ability_name; ?></td>
                           <td class="cell-week-type">
                              <?= $v->he_cnt; ?> <small>人</small>
                           </td>
                           <td class="cell-week-type">
                              <?= $v->do_cnt; ?> <small>人</small>
                           </td>
                           <td class="cell-week-type">
                              <?= $v->ni_cnt; ?> <small>人</small>
                           </td>
                           <td class="cell-week-type">
                              <?= $v->to_cnt; ?> <small>人</small>
                           </td>
                           <td class="cell-btn">
                              <button
                                 type="button"
                                 class="btn btn-sm btn-success btn-open-modal"
                                 data-ability-cd="<?= $v->ability_cd; ?>"
                                 data-ability-name="<?= $v->ability_name; ?>"
                                 data-he-cnt="<?= $v->he_cnt; ?>"
                                 data-do-cnt="<?= $v->do_cnt; ?>"
                                 data-ni-cnt="<?= $v->ni_cnt; ?>"
                                 data-to-cnt="<?= $v->to_cnt; ?>">
                                 編集
                              </button>
                           </td>
                        </tr>

                     <?php endforeach; ?>

                  </tbody>
               </table>

            <?php else : ?>

               <div class="alert alert-warning">
                  この業務グループはまだ業務が設定されていません。<br>
                  業務を追加する場合は、先に<a href="<?= site_url('shifttype/ability/' . $row->shift_type_cd) ?>">業務を設定</a>してください。
               </div>

            <?php endif; ?>

         </div>
      </div>
   </div>

   <!-- 設定用モーダル -->
   <div class="modal fade" id="modal-input" tabindex="-1">
      <div class="modal-dialog">
         <div class="modal-content">
            <form method="post" action="<?= site_url('shifttype/resource/setting') ?>">
               <div class="modal-header">
                  <h1 class="modal-title fs-5">必要人数の設定</h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div class="modal-body">
                  選択した業務の必要人数の設定を行ってください。
                  <?= csrf_field() ?>
               </div>
               <table class="table-in-modal table-input table-input-resource">
                  <tbody>
                     <tr>
                        <th>業務グループ</th>
                        <td>
                           <span class="modal-label">
                              <?= $row->shift_type_name; ?>
                           </span>
                           <input type="hidden" name="shift_type_cd" value="<?= $row->shift_type_cd; ?>">
                        </td>
                     </tr>
                     <tr>
                        <th>業務名</th>
                        <td>
                           <span class="modal-label" id="modal-ability-name"></span>
                           <input type="hidden" name="ability_cd" id="modal-ability-cd">
                        </td>
                     </tr>
                     <tr>
                        <th>平日</th>
                        <td>
                           <div class="input-group input-group-sm input-group-week-type">
                              <input
                                 type="text"
                                 name="week_type[1]"
                                 id="modal-he-cnt"
                                 class="form-control js-number-only"
                                 maxlength="3">
                              <span class="input-group-text">人</span>
                           </div>
                        </td>
                     </tr>
                     <tr>
                        <th>土</th>
                        <td>
                           <div class="input-group input-group-sm input-group-week-type">
                              <input
                                 type="text"
                                 name="week_type[2]"
                                 id="modal-do-cnt"
                                 class="form-control js-number-only"
                                 maxlength="3">
                              <span class="input-group-text">人</span>
                           </div>
                        </td>
                     </tr>
                     <tr>
                        <th>日祝</th>
                        <td>
                           <div class="input-group input-group-sm input-group-week-type">
                              <input
                                 type="text"
                                 name="week_type[3]"
                                 id="modal-ni-cnt"
                                 class="form-control js-number-only"
                                 maxlength="3">
                              <span class="input-group-text">人</span>
                           </div>
                        </td>
                     </tr>
                     <tr>
                        <th>特別</th>
                        <td>
                           <div class="input-group input-group-sm input-group-week-type">
                              <input
                                 type="text"
                                 name="week_type[9]"
                                 id="modal-to-cnt"
                                 class="form-control js-number-only"
                                 maxlength="3">
                              <span class="input-group-text">人</span>
                           </div>
                        </td>
                     </tr>
                  </tbody>
               </table>
               <div class="modal-footer justify-content-between">
                  <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">キャンセル</button>
                  <button type="submit" class="btn btn-success">編集</button>
               </div>
            </form>
         </div>
      </div>
   </div>

</article>

<script>
   //編集用モーダル
   const inputModal = document.getElementById('modal-input');

   //モーダル起動ボタン
   const openModalButtons = document.querySelectorAll('.btn-open-modal');

   //ボタンへイベントを追加
   openModalButtons.forEach(function(target) {
      target.addEventListener('click', function() {
         //データをモーダルへ渡す
         inputModal.data = this.dataset;

         //BSモーダル起動
         const modal = new bootstrap.Modal(inputModal);
         modal.show();
      });
   });

   //モーダル起動時
   inputModal.addEventListener('show.bs.modal', function() {

      //業務CD
      const abilityCd = document.getElementById('modal-ability-cd');
      abilityCd.value = this.data.abilityCd;

      //業務名
      const abilityName = document.getElementById('modal-ability-name');
      abilityName.textContent = this.data.abilityName;

      //平日
      const heCnt = document.getElementById('modal-he-cnt');
      heCnt.value = this.data.heCnt;

      //土
      const doCnt = document.getElementById('modal-do-cnt');
      doCnt.value = this.data.doCnt;

      //日祝
      const niCnt = document.getElementById('modal-ni-cnt');
      niCnt.value = this.data.niCnt;

      //特別
      const toCnt = document.getElementById('modal-to-cnt');
      toCnt.value = this.data.toCnt;
   });
</script>

<?php
$this->endSection();
