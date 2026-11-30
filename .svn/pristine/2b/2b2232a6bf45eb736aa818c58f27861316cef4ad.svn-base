<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$row = $page['row'];

$excludedStaffList = $page['excludedStaffList'];

?>

<article id="affinity">

   <div class="pb-3">
      <ul class="nav nav-tabs">
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/detail/' . $row->staff_no) ?>">詳細</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/edit/' . $row->staff_no) ?>">スタッフ編集</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/ability/' . $row->staff_no) ?>">能力設定</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/holiday/' . $row->staff_no) ?>">希望休設定</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/shift/' . $row->staff_no) ?>">担当シフト設定</a>
         </li>
         <li class="nav-item">
            <a class="nav-link active" href="<?= site_url('staff/affinity/' . $row->staff_no) ?>">相性設定</a>
         </li>
      </ul>
   </div>

   <div class="row">
      <div class="col-6 col-xl-5">

         <h2 class="block-title mb-3">同日での割り当てを避けるスタッフを選択してください</h2>

         <form method="post" action="<?= site_url('staff/affinity/add') ?>">

            <?= csrf_field() ?>
            <input type="hidden" name="staff_no" value="<?= $row->staff_no ?>">

            <div class="staff-list list-group mb-3">

               <?php foreach ($excludedStaffList as $k => $v) : ?>

                  <label class="staff-block list-group-item list-group-item-action">
                     <input
                        type="checkbox"
                        name="staff_nums[]"
                        class="form-check-input"
                        value="<?= $k; ?>"
                        <?php if ($v->isOnStaff()) echo "checked" ?>>
                     <span class="shift-name"><?= $v->staff_name; ?></span>
                  </label>

               <?php endforeach; ?>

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
