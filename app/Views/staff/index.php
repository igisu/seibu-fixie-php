<?php
$this->extend('layout/loggedin');
$this->section('content');

/** @var \App\Models\ViewModel $view */
$page = $view->getPage();
$listQuery = $page['listQuery'] === '' ? '' : '?' . $page['listQuery'];

//検索条件
$condition = $page['condition'];

//検索結果
$list = $page['list'];

?>

<article id="staff-index">

   <div class="serach-conditions">

      <div class="search-title-block">
         <h2 class="search-title">検索条件</h2>
         <a href="<?= site_url('staff/add') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> スタッフ登録
         </a>
      </div>

      <form>
         <table class="table-v table-search">
            <tr>
               <th>スタッフ名</th>
               <td>
                  <input
                     type="text"
                     name="staff_name"
                     class="form-control form-control-sm"
                     value="<?= $condition->staff_name; ?>">
               </td>

               <td>
                  <div class="form-check form-switch">
                     <input type="hidden" name="assigned_shift_type_flg" value="0">
                     <input
                        class="form-check-input"
                        type="checkbox"
                        name="assigned_shift_type_flg"
                        value="1"
                        id="input-assigned-shift-type-flg"
                        <?php if ($condition->assigned_shift_type_flg) echo 'checked'; ?>>
                     <label class="form-check-label" for="input-assigned-shift-type-flg">担当シフトタイプに所属するスタッフのみ表示</label>
                  </div>
               </td>
               <td colspan="4"></td>
            </tr>
            <tr>
               <th>ソート</th>
               <td colspan="5">
                  <div class="d-flex align-items-center gap-3">
                     <div>
                        <select class="form-select form-select-sm" name="sort_key">

                           <?php foreach ($condition->sortKeyList as $k => $v) : ?>

                              <option value="<?= $k; ?>" <?php if ($k == $condition->sort_key) echo 'selected'; ?>><?= $v; ?></option>

                           <?php endforeach; ?>

                        </select>
                     </div>

                     <?php foreach ($condition->sortList as $k => $v) : ?>

                        <div class="form-check form-check-sort">
                           <input
                              type="radio"
                              name="sort"
                              class="form-check-input"
                              id="input-sort-<?= $k; ?>"
                              value="<?= $k; ?>"
                              <?php if ($k == $condition->sort) echo 'checked'; ?>>
                           <label class="form-check-label" for="input-sort-<?= $k; ?>"><?= $v; ?></label>
                        </div>

                     <?php endforeach; ?>

                  </div>
               </td>
            </tr>
         </table>
         <div class="search-buttons">
            <a href="<?= site_url('staff'); ?>" class="btn btn-sm btn-outline-secondary">クリア</a>
            <button class="btn btn-sm btn-outline-primary" type="submit">検索</button>
         </div>
      </form>
   </div>

   <?php if ($list) : ?>

      <div class="search-result">

         <div class="result-title-block">
            <h2 class="result-title">検索結果</h2>
            <div class="result-count">
               <?= number_format($page['count']); ?> <small class="text-secondary">件</small>
            </div>
         </div>

         <div class="result-list">
            <table class="table-h">
               <thead>
                  <tr>
                     <th class="cell-sort">表示順</th>
                     <th class="cell-name">スタッフ名</th>
                     <th class="cell-name-abbr">スタッフ略称</th>
                     <th class="cell-attendance-staffno">勤怠スタッフ番号</th>
                     <th class="cell-workday">週勤務</th>
                     <th class="cell-dayoff">固定休曜日</th>
                     <th class="cell-skip">飛び石回避</th>
                     <th class="cell-worktimes">1日2回勤務</th>
                     <th class="cell-standard-working-time">週基準勤務時間</th>
                     <th class="cell-ope">操作</th>
                  </tr>
               </thead>
               <tbody>

                  <?php foreach ($list as $k => $v) : ?>

                     <tr class="<?php if ($v->isDisabled()) echo 'tr-disabled'; ?>">
                        <td class="cell-sort"><?= $v->sort; ?></td>
                        <td class="cell-name"><?= $v->staff_name; ?></td>
                        <td class="cell-name-abbr"><?= $v->staff_name_abbr; ?></td>
                        <td class="cell-attendance-staffno"><?= $v->attendance_staff_no; ?></td>
                        <td class="cell-workday"><?= $v->getWeekWorkday(); ?> <small>日</small></td>
                        <td class="cell-dayoff">
                           <div class="dayoff-list">

                              <?php foreach ($view->getEnumWeek() as $ek => $ev) : ?>

                                 <span class="week <?php if (in_array($ek, $v->getWeekHolidayArray())) echo 'dayoff'; ?>"><?= $ev; ?></span>

                              <?php endforeach; ?>

                           </div>
                        </td>
                        <td class="cell-skip"><?= ($v->isAvoidStepstone()) ? '<i class="bi bi-check-circle-fill text-primary"></i>' : ''; ?></td>
                        <td class="cell-worktimes"><?= ($v->isTwiceWork()) ? '<i class="bi bi-check-circle-fill text-primary"></i>' : ''; ?></td>
                        <td class="cell-standard-working-time">
                           <?= $v->getWeeklyStandardWorkingTime() !== null
                              ? $v->weekly_standard_working_time . ' <small>時間</small>'
                              : '' ?>
                        </td>
                        <td class="cell-ope">
                           <a href="<?= esc(site_url('staff/detail/' . $v->staff_no) . $listQuery, 'attr') ?>" class="btn btn-sm btn-dark">詳細</a>
                        </td>
                     </tr>

                  <?php endforeach; ?>

               </tbody>
            </table>

            <?= $page['pager']; ?>
         </div>

      </div>

   <?php else : ?>

      <div class="no-result">
         <div class="alert alert-warning">
            スタッフが登録されていません。まずは<a href="<?= site_url('staff/add'); ?>">スタッフ登録</a>を行ってください。
         </div>
      </div>

   <?php endif; ?>

</article>

<?php
$this->endSection();
