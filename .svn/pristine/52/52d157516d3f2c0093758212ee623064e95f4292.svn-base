<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

//検索条件
$condition = $page['condition'];

//検索結果
$list = $page['list'];

?>

<article id="myhistory-index">

   <div class="serach-conditions">

      <div class="search-title-block">
         <h2 class="search-title">検索条件</h2>
      </div>

      <form>
         <table class="table-v table-search">
            <tbody>
               <tr>
                  <th>操作日</th>
                  <td>
                     <div class="input-group input-group-sm">
                        <input type="text" class="form-control js-dtp" name="history_time_from" value="<?= $condition->history_time_from; ?>">
                        <span class="input-group-text">～</span>
                        <input type="text" class="form-control js-dtp" name="history_time_to" value="<?= $condition->history_time_to; ?>">
                     </div>
                  </td>
                  <th>履歴タイプ</th>
                  <td>
                     <select class="form-select form-select-sm" name="history_type">

                        <?php foreach ($condition->historyTypeList as $k => $v) : ?>

                           <option
                              value="<?= $k ?>"
                              <?php if ($k == $condition->history_type) echo 'selected'; ?>><?= $v; ?></option>

                        <?php endforeach; ?>

                     </select>
                  </td>
                  <td colspan="3"></td>
               </tr>
               <tr>
                  <th>検索ワード</th>
                  <td>
                     <input
                        type="text"
                        class="form-control form-control-sm"
                        name="search_words"
                        value="<?= esc($condition->search_words); ?>">
                  </td>
                  <th>ソート</th>
                  <td colspan="3">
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
            </tbody>
         </table>
         <div class="search-buttons">
            <a href="<?= site_url('myhistory'); ?>" class="btn btn-sm btn-outline-secondary">クリア</a>
            <button class="btn btn-sm btn-outline-primary" type="submit">検索</button>
         </div>
      </form>

   </div>


   <div class="search-result">

      <div class="result-title-block">
         <h2 class="result-title">検索結果</h2>
         <div class="result-count">
            <?= $page['count']; ?> <small class="text-secondary">件</small>
         </div>
      </div>

      <div class="result-list">
         <table class="table-h table-history-list">
            <thead>
               <tr>
                  <th class="cell-date">操作日時</th>
                  <th class="cell-type">タイプ</th>
                  <th class="cell-name">スタッフ名</th>
                  <th class="cell-operation">操作内容</th>
               </tr>
            </thead>
            <tbody>

               <?php foreach ($list as $k => $v) : ?>

                  <tr class="<?php if ($v->isError()) echo 'has-error'; ?>">
                     <td class="cell-date">
                        <div class="format-history-time">
                           <span><?= $v->getFormatHistoryDate(); ?></span>
                           <span class="week"><?= $v->getFormatWeek(); ?></span>
                           <span><?= $v->getFormatHistoryTime(); ?></span>
                        </div>
                     </td>
                     <td class="cell-type"><?= $v->getHistoryTypeName(); ?></td>
                     <td class="cell-name"><?= $v->staff_name; ?></td>
                     <td class="cell-operation"><?= $v->operation; ?></td>
                  </tr>

               <?php endforeach; ?>


            </tbody>
         </table>

         <?= $page['pager']; ?>

      </div>

   </div>


</article>

<script>
   //flatpickr起動
   flatpickr(".js-dtp", {
      disableMobile: true,
      locale: "ja",
      altInput: true,
      altFormat: "Y年m月d日（D）",
      dateFormat: "Y-m-d"
   });
</script>

<?php
$this->endSection();
