<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

//検索条件
$condition = $page['condition'];

//検索結果
$list = $page['list'];

//曜日タイプ
$eWeekType = eWeekType();

?>

<article id="shifttype-index">

   <div class="serach-conditions">

      <div class="search-title-block">
         <h2 class="search-title">検索条件</h2>
         <a href="<?= site_url('shifttype/add') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> シフトタイプ登録
         </a>
      </div>

      <form>
         <table class="table-v table-search">
            <tr>
               <th>シフトタイプ名</th>
               <td>
                  <input
                     type="text"
                     name="shift_type_name"
                     class="form-control form-control-sm"
                     value="<?= $condition->shift_type_name; ?>">
               </td>
               <td></td>
            </tr>
            <tr>
               <th>ソート</th>
               <td colspan="2">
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
            <a href="<?= site_url('shifttype'); ?>" class="btn btn-sm btn-outline-secondary">クリア</a>
            <button class="btn btn-sm btn-outline-primary" type="submit">検索</button>
         </div>
      </form>
   </div>

   <?php if ($list) : ?>

      <div class="search-result">

         <div class="result-title-block">
            <h2 class="result-title">検索結果</h2>
            <div class="result-count">
               <?= $page['count']; ?> <span class="text-secondary">件</span>
            </div>
         </div>

         <div class="result-list">
            <table class="table-h">
               <thead>
                  <tr>
                     <th class="cell-sort" rowspan="2">表示順</th>
                     <th class="cell-name" rowspan="2">シフトタイプ名</th>
                     <th class="cell-assign-method" rowspan="2">割当方法</th>
                     <th class="cell-mode" rowspan="2">モード</th>
                     <th class="cell-time" rowspan="2">予定勤務時間</th>
                     <th class="cell-level" rowspan="2">設定能力数</th>
                     <th class="" colspan="4">必要人数</th>
                     <th class="cell-ope" rowspan="2">操作</th>
                  </tr>
                  <tr>
                     <th>平日</th>
                     <th>土</th>
                     <th>日祝</th>
                     <th>特別</th>
                  </tr>
               </thead>
               <tbody>

                  <?php foreach ($list as $v) : ?>

                     <tr>
                        <td class="cell-sort"><?= $v->sort; ?></td>
                        <td class="cell-name"><?= $v->shift_type_name; ?></td>
                        <td class="cell-assign-method mode-<?= $v->assign_method; ?>"><?= $v->getAssignMethodName(); ?></td>
                        <td class="cell-mode mode-<?= $v->multi_flg; ?>"><?= $v->getModeName(); ?></td>
                        <td class="cell-time">
                           <?= $v->planned_working_time != null
                              ? $v->planned_working_time . ' <small>時間</small>'
                              : '' ?>
                        </td>
                        <td class="cell-level"><?= $v->ability_cnt; ?></td>
                        <td class="cell-people"><?php echo $v->he_cnt; ?> <small>人</small></td>
                        <td class="cell-people"><?php echo $v->do_cnt; ?> <small>人</small></td>
                        <td class="cell-people"><?php echo $v->ni_cnt; ?> <small>人</small></td>
                        <td class="cell-people"><?php echo $v->to_cnt; ?> <small>人</small></td>
                        <td class="cell-ope">
                           <a href="<?= site_url('shifttype/detail/' . $v->shift_type_cd); ?>" class="btn btn-sm btn-dark">詳細</a>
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
            シフトタイプが登録されていません。まずは<a href="<?= site_url('shifttype/add'); ?>">シフトタイプ登録</a>を行ってください。
         </div>
      </div>

   <?php endif; ?>

</article>

<?php
$this->endSection();
