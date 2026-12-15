<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$row = $page['row'];

$shiftList = $page['shiftList'];

?>

<article id="staff-shift">

   <div class="pb-3">
      <ul class="nav nav-tabs">
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/detail/' . $row->staff_no) ?>">詳細</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/edit/' . $row->staff_no) ?>">スタッフ編集</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/ability/' . $row->staff_no) ?>">業務設定</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/holiday/' . $row->staff_no) ?>">希望休設定</a>
         </li>
         <li class="nav-item">
            <a class="nav-link active" href="<?= site_url('staff/shift/' . $row->staff_no) ?>">業務grp設定</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/affinity/' . $row->staff_no) ?>">相性設定</a>
         </li>
      </ul>
   </div>

   <div class="row">
      <div class="col-6 col-xl-5">

         <form method="post" action="<?= site_url('staff/shift/add') ?>">

            <?= csrf_field() ?>

            <input type="hidden" name="staff_no" value="<?= $row->staff_no ?>">

            <h2 class="block-title">管理対象の業務グループを設定してください</h2>
            <p>未設定の場合すべての業務グループが表示されます。</p>

            <div class="shift-list list-group mb-3">

               <?php foreach ($shiftList as $k => $v) : ?>
                  <label class="shift-block list-group-item list-group-item-action">
                     <input
                        type="checkbox"
                        name="shift_type_cd[]"
                        class="form-check-input"
                        value="<?= $k; ?>"
                        <?php if ($v->isOnShift()) echo "checked" ?>>
                     <span class="shift-name"><?= $v->shift_type_name; ?></span>
                     <span class="mode mode-<?= $v->multi_flg ?>"><?= $v->getModeName() ?></span>
                     <span class="mode mode-<?= $v->assign_method ?>"><?= $v->getAssignMethod() ?></span>
                  </label>
               <?Php endforeach; ?>

            </div>

            <div class="text-end">
               <button type="submit" class="btn btn-success">設定</button>
            </div>

         </form>

      </div>
   </div>

</article>


<?php
$this->endSection();
