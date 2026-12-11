<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();
$listQuery = $page['listQuery'] === '' ? '' : '?' . $page['listQuery'];

$row = $page['row'];
$abilityList = $page['abilityList'];
$holidayList = $page['holidayList'];
$shiftList = $page['shiftList'];
$excludedStaffList = $page['excludedStaffList'];
$canInvalidate = $page['canInvalidate'];

?>

<article id="staff-detail">

   <div class="pb-3">
      <ul class="nav nav-tabs">
         <li class="nav-item">
            <a class="nav-link active" href="<?= esc(site_url('staff/detail/' . $row->staff_no) . $listQuery, 'attr') ?>">詳細</a>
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
            <a class="nav-link" href="<?= site_url('staff/affinity/' . $row->staff_no) ?>">相性設定</a>
         </li>
      </ul>
   </div>

   <?php if ($row->isDisabled()) : ?>

      <div class="alert alert-secondary">
         このスタッフは無効化されています。
      </div>

   <?php endif; ?>

   <div class="row">

      <div class="col">
         <h2 class="block-title">スタッフ情報</h2>
         <div class="card mb-3">
            <table class="table-in-card table-staff-base-info">
               <tbody>
                  <tr>
                     <th>スタッフ番号</th>
                     <td><?= $row->staff_no; ?></td>
                  </tr>
                  <tr>
                     <th>スタッフ名</th>
                     <td><?= $row->staff_name; ?></td>
                  </tr>
                  <tr>
                     <th>スタッフ略称</th>
                     <td><?= $row->staff_name_abbr; ?></td>
                  </tr>
                  <tr>
                     <th>勤怠スタッフ番号</th>
                     <td><?= $row->attendance_staff_no; ?></td>
                  </tr>
                  <tr>
                     <th>週勤務日数</th>
                     <td><?= $row->getWeekWorkday(); ?> <small>日</small></td>
                  </tr>
                  <tr>
                     <th>固定休曜日</th>
                     <td>
                        <div class="dayoff-list">

                           <?php foreach ($view->getEnumWeek() as $k => $v) : ?>

                              <span class="week <?php if (in_array($k, $row->getWeekHolidayArray())) echo 'dayoff'; ?>"><?= $v; ?></span>

                           <?php endforeach; ?>

                        </div>
                     </td>
                  </tr>
                  <tr>
                     <th>飛び石</th>
                     <td><?= ($row->isAvoidStepstone()) ? '回避する' : '回避しない'; ?></td>
                  </tr>

                  <tr>
                     <th>1日2回勤務</th>
                     <td><?= ($row->isTwiceWork()) ? '2回' : '1回'; ?></td>
                  </tr>
                  <tr>
                     <th>週基準勤務時間</th>
                     <td>
                        <?= $row->getWeeklyStandardWorkingTime() !== null
                           ? $row->weekly_standard_working_time . ' <small>時間</small>'
                           : '' ?>
                     </td>
                  </tr>
                  <tr>
                     <th>権限</th>
                     <td><?= ($row->isManager()) ? '管理者' : '一般'; ?></td>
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

      <div class="col-3">
         <h2 class="block-title">所持能力</h2>

         <?php if ($abilityList) : ?>

            <?php foreach ($abilityList as $st) : ?>

               <div class="card card-staff-ability mb-3">
                  <h3 class="shifttype-name"><?= $st->shift_type_name; ?></h3>
                  <table class="table-in-card-h table-staff-ability">
                     <thead>
                        <tr>
                           <th class="cell-ab">所持能力</th>
                           <th class="cell-point">能力値</th>
                           <th class="cell-priolity">優先順</th>
                           <th class="cell-assign-rate">割当比率</th>
                           <th class="cell-min-assign-count">希望割当回数</th>
                        </tr>
                     </thead>
                     <tbody>

                        <?php foreach ($st->abilityList as $ab) : ?>

                           <tr>
                              <td class="cell-ab"><?= $ab->ability_name; ?></td>
                              <td class="cell-point"><?= $ab->ability_pt; ?> <small>PT</small></td>
                              <td class="cell-priolity"><?= $ab->priority; ?></td>
                              <td class="cell-assign-rate"><?= $ab->assign_rate; ?> <small>%</small></td>
                              <td class="cell-min-assign-count"><?= $ab->min_assign_count; ?></td>
                           </tr>

                        <?php endforeach; ?>

                     </tbody>
                  </table>
               </div>

            <?php endforeach; ?>

         <?php else: ?>

            <div class="alert alert-warning">
               このスタッフはまだ能力が設定されていません。<br>
               シフトに参加させる場合は、<a href="<?= site_url('staff/ability/' . $row->staff_no) ?>">能力を設定</a>してください。
            </div>

         <?php endif; ?>

      </div>

      <div class="col-2">
         <h2 class="block-title">今月以降の希望休</h2>

         <?php if ($holidayList) : ?>

            <div class="card card-staff-holiday">
               <ul class="list-in-card">

                  <?php foreach ($holidayList as $h):  ?>

                     <li>
                        <span class="date"><?= $h->getRequestDateFormat('Y年m月d日'); ?></span>
                        <span class="week"><?= $h->getRequestDateWeekName(); ?></span>
                     </li>

                  <?php endforeach; ?>

               </ul>
            </div>

         <?php else: ?>

            <div class="alert alert-warning">
               このスタッフの今月以降の<a href="<?= site_url('staff/holiday/' . $row->staff_no) ?>">希望休</a>は登録されていません。
            </div>

         <?php endif; ?>

      </div>

      <div class="col-2">
         <h2 class="block-title">担当シフト</h2>

         <?php if ($shiftList) : ?>

            <div class="card card-in-charge">
               <ul class="list-in-card">

                  <?php foreach ($shiftList as $v):  ?>

                     <li>
                        <span class="shift-name"><?php echo $v->shift_type_name; ?></span>
                        <span class="mode mode-<?= $v->multi_flg ?>"><?= $v->getModeName() ?></span>
                     </li>

                  <?php endforeach; ?>

               </ul>
            </div>

         <?php else: ?>

            <div class="alert alert-warning">
               このスタッフには<a href="<?= site_url('staff/shift/' . $row->staff_no) ?>">担当シフト</a>がありません。
            </div>

         <?php endif; ?>

      </div>

      <div class="col-2">
         <h2 class="block-title">同日での割り当てを回避するスタッフ</h2>

         <?php if ($excludedStaffList) : ?>

            <div class="card card-staff-excluded">
               <ul class="list-in-card">

                  <?php foreach ($excludedStaffList as $v):  ?>

                     <li>
                        <span class="staff-name"><?php echo $v->staff_name; ?></span>
                     </li>

                  <?php endforeach; ?>

               </ul>
            </div>

         <?php else: ?>

            <div class="alert alert-warning">
               このスタッフと他スタッフとの<a href="<?= site_url('staff/affinity/' . $row->staff_no) ?>">相性</a>は登録されていません。
            </div>

         <?php endif; ?>

      </div>

   </div>

   <div class="d-flex align-items-center">
      <button
         type="button"
         class="btn btn-outline-danger me-2"
         data-bs-toggle="modal"
         data-bs-target="#modal-delete"
         <?php echo $canInvalidate ? 'disabled' : ''; ?>>無効</button>

      <span class="text-danger align-self-end"><?= $canInvalidate ? "自分自身を無効化することはできません。" : ""; ?></span>
   </div>

</article>

<!-- Modal -->
<div class="modal fade" id="modal-delete" tabindex="-1">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h1 class="modal-title fs-5">スタッフ無効化確認</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            スタッフ「<?= $row->staff_name; ?>」さんのスタッフ情報、シフト設定を完全に非表示にします。<br>
            この操作は取り消すことが出来ません。本当に無効化しますか？
         </div>
         <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">キャンセル</button>
            <form method="post" action="<?= site_url('staff/delete'); ?>">
               <?= csrf_field() ?>
               <input type="hidden" name="staff_no" value="<?= $row->staff_no; ?>">
               <button type="submit" class="btn btn-danger">確定</button>
            </form>
         </div>
      </div>
   </div>
</div>

<?php
$this->endSection();
