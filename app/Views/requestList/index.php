<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$conditions = $page['conditions'];

//当月最終日(日付表示に使用)
$calendar = $page['calendar'];

//タブ年月制御用
$closeYmList = $page['closeYmList'];

//スタッフの希望休データ
$staffRequest = $page['requestList'];

//タブシフトタイプ制御用
$shiftTypeList = $page['shiftTypeList'];

?>

<article id="requestlist-index">

   <div class="serach-conditions pb-3">

      <div class="search-title-block">
         <h2 class="search-title">検索条件</h2>
      </div>

      <form>
         <table class="table-v table-search">
            <tr>
               <th>シフトタイプ名</th>
               <td class="condition-shift-type">
                  <select class="form-select" name="shift_type_cd" required>

                     <?php foreach ($shiftTypeList as $v) : ?>

                        <option value="<?php echo $v->shift_type_cd; ?>" <?php if ($v->shift_type_cd == $conditions['shift_type_cd']) echo 'selected'; ?>><?php echo $v->shift_type_name; ?></option>

                     <?php endforeach; ?>

                  </select>
               </td>
               <td colspan="4"></td>
            </tr>
            <tr>
               <th>対象月</th>
               <td class="condition-shift-ym">
                  <select class="form-select select-ym" name="ym" required>

                     <?php foreach ($closeYmList as $k => $v) : ?>

                        <option value="<?= $k; ?>" <?php if ($k == $conditions['ym']) echo 'selected'; ?>><?= $v; ?></option>

                     <?php endforeach; ?>

                  </select>
               </td>
               <td colspan="4"></td>
            </tr>
         </table>
         <div class="search-buttons d-flex justify-content-between">
            <a href="<?= site_url('requestList'); ?>" class="btn btn-sm btn-outline-secondary">クリア</a>
            <button class="btn btn-sm btn-outline-primary" type="submit">検索</button>
         </div>
      </form>

   </div>

   <div>

      <?php if ($staffRequest && count($staffRequest) > 0): ?>

         <div class="shift-calendar-request">

            <table class="table-request">

               <thead>

                  <tr>
                     <td class="cell-space"></td>
                     <td class="cell-space"></td>
                     <?php foreach ($calendar  as $v): ?>

                        <td class="cell-d <?= uGetWeekCssClass($v->__get('week_type_cd')); ?>">
                           <?= $v->getTargetDateFormat('j'); ?>
                        </td>

                     <?php endforeach; ?>
                  </tr>

                  <tr>
                     <td class="cell-staff text-center">スタッフ名</td>
                     <td class="cell-status text-center">登録状態</td>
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

                        <?php if ($sr->is_declined == 0): ?>

                           <td class="cell-status <?php if ($sr->is_requested) echo 'requested'; ?>"><?php if ($sr->is_requested) echo '登録済'; ?></td>
                           <?php foreach ($sr->requestList as $rl): ?>
                              <td class="cell-d <?= $rl->getCssClassName(); ?>"></td>
                           <?php endforeach; ?>

                        <?php else: ?>

                           <td class="cell-status declined">登録不要</td>
                           <?php foreach ($sr->requestList as $rl): ?>
                              <td class="cell-d declined"></td>
                           <?php endforeach; ?>

                        <?php endif; ?>

                        </td>
                     </tr>

                  <?php endforeach; ?>

               </tbody>

            </table>

         </div>

      <?php endif; ?>

   </div>

</article>


<?php
$this->endSection();
