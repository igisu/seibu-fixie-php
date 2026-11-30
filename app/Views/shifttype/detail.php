<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$row = $page['row'];
$resourceList = $page['resourceList'];
$canDelete = $page['canDelete'];

?>

<article id="shifttype-detail">

   <div class="pb-3">
      <ul class="nav nav-tabs">
         <li class="nav-item">
            <a class="nav-link active" href="<?= site_url('shifttype/detail/' . $row->shift_type_cd) ?>">詳細</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('shifttype/edit/' . $row->shift_type_cd) ?>">シフトタイプ編集</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('shifttype/ability/' . $row->shift_type_cd) ?>">能力設定</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('shifttype/resource/' . $row->shift_type_cd) ?>">リソース設定</a>
         </li>
      </ul>
   </div>

   <div class="row">

      <div class="col-5">
         <h2 class="block-title">シフトタイプ情報</h2>
         <div class="card mb-3">
            <table class="table-in-card table-shifttype-base-info">
               <tbody>
                  <tr>
                     <th>シフトタイプCD</th>
                     <td><?= $row->shift_type_cd; ?></td>
                  </tr>
                  <tr>
                     <th>シフトタイプ名</th>
                     <td><?= $row->shift_type_name; ?></td>
                  </tr>
                  <tr>
                     <th>モード</th>
                     <td><?= $row->getModeName(); ?></td>
                  </tr>
                  <tr>
                     <th>割当方法</th>
                     <td><?= $row->getAssignMethodName(); ?></td>
                  </tr>
                  <tr>
                     <th>予定勤務時間</th>
                     <td>
                        <?= $row->planned_working_time != null
                           ? $row->planned_working_time . ' <small>時間</small>'
                           : '' ?>
                     </td>
                  </tr>
                  <tr>
                     <th>表示順</th>
                     <td><?= $row->sort; ?></td>
                  </tr>
               </tbody>
            </table>
         </div>

         <h2 class="block-title sub">メタ情報</h2>
         <div class="card mb-3">
            <table class="table-in-card table-meta">
               <tbody>
                  <tr>
                     <th>登録日時</th>
                     <td>
                        <?= $row->getCreateDateFormat(); ?>
                        <span class="meta-user"><?= $row->create_user; ?></span>
                     </td>
                  </tr>
                  <tr>
                     <th>編集日時</th>
                     <td>
                        <?= $row->getLastModifyFormat(); ?>
                        <span class="meta-user"><?= $row->last_modify_user; ?></span>
                     </td>
                  </tr>
               </tbody>
            </table>
         </div>
      </div>

      <div class="col">
         <h2 class="block-title">必要リソース</h2>

         <?php if ($resourceList) : ?>

            <table class="table-h table-shift-resource">
               <thead>
                  <tr>
                     <th class="cell-resource">リソース名</th>
                     <th class="cell-week-type">平日</th>
                     <th class="cell-week-type">土</th>
                     <th class="cell-week-type">日祝</th>
                     <th class="cell-week-type">特別</th>
                  </tr>
               </thead>
               <tbody>

                  <?php foreach ($resourceList as $v) : ?>

                     <tr>
                        <td class="cell-resource"><?= $v->ability_name; ?></td>
                        <td class="cell-week-type"><?= $v->he_cnt; ?> <small>人</small></td>
                        <td class="cell-week-type"><?= $v->do_cnt; ?> <small>人</small></td>
                        <td class="cell-week-type"><?= $v->ni_cnt; ?> <small>人</small></td>
                        <td class="cell-week-type"><?= $v->to_cnt; ?> <small>人</small></td>
                     </tr>

                  <?php endforeach; ?>

               </tbody>
            </table>

         <?php else : ?>

            <div class="alert alert-warning">
               このシフトタイプはまだリソースが設定されていません。<br>
            </div>

         <?php endif; ?>

      </div>
   </div>

   <div>
      <button
         type="button"
         class="btn btn-outline-danger"
         data-bs-toggle="modal"
         data-bs-target="#modal-delete">削除</button>
   </div>

</article>

<!-- Modal -->
<div class="modal fade" id="modal-delete" tabindex="-1">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h1 class="modal-title fs-5">シフトタイプ削除確認</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <p>シフトタイプ「<?= $row->shift_type_name; ?>」のシフトタイプ情報、必要リソース情報を完全に削除します。</p>
            <p>またこのシフトタイプの<strong class="text-danger">過去作成されたシフト情報</strong>も全て消去されます。</p>
            <p class="mb-0">この操作は取り消すことが出来ません。本当に削除しますか？</p>
         </div>
         <form method="post" action="<?= site_url('shifttype/delete') ?>">
            <div class="modal-footer justify-content-between">
               <?php if (!$canDelete) : ?>
                  <div id="modal-footer-message" class="open">
                     このシフトタイプは既にシフトに使用されています。
                  </div>
               <?php endif; ?>
               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">キャンセル</button>
               <button type="submit" class="btn btn-danger">削除を確定</button>
               <input type="hidden" name="shift_type_cd" value="<?= $row->shift_type_cd; ?>">
               <?= csrf_field() ?>
            </div>
         </form>
      </div>
   </div>
</div>

<?php
$this->endSection();
