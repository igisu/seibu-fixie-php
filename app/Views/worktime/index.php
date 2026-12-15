<?php

use Config\SiteSettings;

$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

//業務グループ検索条件
$shifttypes = $page['shifttypes'];

//年月リンク
$ymLink = $page['ymLink'];

$condition = $page['condition'];

// api接続情報
$apiError = $page['apiError'];

//当月最終日(日付表示に使用)
$list = $page['list'];

//スタッフの件数
$count = $page['count'];

//表示年月リスト
$ymList = $page['ymList'];

?>

<article id="worktime-index">

   <div class="pb-3">
      <ul class="nav nav-tabs justify-content-center">
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('worktime/' . $ymLink['prev']['link']); ?>"><?= $ymLink['prev']['name'] ?></a>
         </li>
         <li class="nav-item">
            <a class="nav-link active" href="<?= site_url('worktime/' . $ymLink['this']['link']); ?>"><?= $ymLink['this']['name'] ?></a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('worktime/' . $ymLink['next']['link']); ?>"><?= $ymLink['next']['name'] ?></a>
         </li>
      </ul>
   </div>

   <div class="serach-conditions">

      <div class="search-title-block">
         <h2 class="search-title">検索条件</h2>
      </div>

      <form method="get">

         <table class="table-v table-search">

            <tr>
               <th>業務グループ</th>
               <td>
                  <select name="shifttype" class="form-select form-select-sm condition-shifttypes">
                     <option value=""></option>
                     <?php foreach ($shifttypes as $shifttype): ?>
                        <option value="<?= $shifttype->getShiftTypeCD(); ?>" <?= ($condition->shift_type_cd == $shifttype->getShiftTypeCD()) ? 'selected' : '' ?> ?>
                           <?= $shifttype->getShiftTypeCD() . "：" . $shifttype->getShiftTypeName(); ?>
                        </option>
                     <?php endforeach; ?>
                  </select>
               </td>
               <td colspan="3"></td>
            </tr>
         </table>
         <div class="search-buttons">
            <a href="<?= site_url('worktime'); ?>" class="btn btn-sm btn-outline-secondary">クリア</a>
            <button class="btn btn-sm btn-outline-primary" type="submit">検索</button>
         </div>
      </form>
   </div>

   <?php if ($list) : ?>

      <div class="search-result">

         <div class="result-title-block">
            <h2 class="result-title">検索結果</h2>
            <div class="result-count">
               <?= $page['count']; ?> <small class="text-secondary">件</small>
            </div>
         </div>

         <div class="result-list">
            <table class="table-h">
               <thead>
                  <tr>
                     <th class="cell-staff" rowspan="2">スタッフ名</th>
                     <th class="cell-social-insurance" rowspan="2">
                        社会保険<br>
                        加入状況
                     </th>
                     <th class="cell-standard-time" rowspan="2">
                        週基準<br>
                        勤務時間
                     </th>
                     <?php foreach ($ymList as $ym) : ?>

                        <th class="cell-month">
                           <?= $ym->format('Y/m'); ?>
                        </th>

                     <?php endforeach; ?>
                  </tr>
                  <tr>
                     <?php foreach ($ymList as $ym) : ?>
                        <th class="cell-worktime">
                           <div class="wt-wrap">
                              <div class="wt">実働</div>
                              <div class="wt">推定</div>
                           </div>
                        </th>
                     <?php endforeach; ?>
                  </tr>
               </thead>
               <tbody>

                  <?php foreach ($list as $k => $v) : ?>

                     <tr>
                        <td class="cell-staff">
                           <?= esc($v->shift_staff_name); ?>
                           <?php if ($v->isAttendanceStaffExist()): ?>
                              <i class="bi bi-link-45deg text-primary ms-1"
                                 title="勤怠スタッフ連携あり"></i>
                           <?php endif; ?>
                        </td>

                        <td class="cell-social-insurance">
                           <?php if ($v->isSocialInsuranceJoined()): ?>
                              <span class="badge bg-joined">加入</span>
                           <?php elseif ($v->isAttendanceStaffExist()): ?>
                              <span class="badge bg-unjoined">未加入</span>
                           <?php else: ?>
                              <span class="badge text-bg-secondary">不明</span>
                           <?php endif; ?>
                        </td>

                        <td class="cell-standard-time <?= ($v->getStandardTime() === null) ? 'text-center' : ''  ?>">
                           <?= ($v->getStandardTime() !== null) ? number_format((float)$v->getStandardTime(), 1) . ' <small class="unit">時間</small>' : '-'  ?>
                        </td>

                        <?php foreach ($v->monthly_work_times as $workTime) : ?>

                           <td class="cell-worktime">
                              <a
                                 href="<?= site_url('worktime/daily/' . $workTime->getYmLink() . '/' . $v->shift_staff_no); ?>"
                                 class="wt-wrap <?= $workTime->getIsOverworked() || $workTime->getWillOverwork() ? 'over' : '' ?>">
                                 <div class="wt"><?= esc(number_format((float) $workTime->getWorkTime(), 1)) ?></div>
                                 <div class="wt"><?= esc(number_format((float) $workTime->getAssumedWorkTime(), 1)) ?></div>
                              </a>
                           </td>

                        <?php endforeach; ?>

                     </tr>

                  <?php endforeach; ?>

               </tbody>
            </table>

         </div>

      </div>

   <?php else : ?>

      <?php if (!$apiError): ?>
         <div class="no-result">
            <div class="alert alert-warning">
               検索条件に合致するスタッフが存在しません。
            </div>
         </div>
      <?php else: ?>
         <div class="no-result">
            <div class="alert alert-warning">
               通信エラーが発生したため勤怠データを取得できませんでした。
            </div>
         </div>
      <?php endif; ?>

   <?php endif; ?>

</article>

<script>
   "use strict";

   (() => {
      const list = document.querySelector("#worktime-index .result-list");
      if (!list) {
         return;
      }

      const header = document.getElementById("header");
      const title = document.getElementById("page-title-block");
      const updateOffset = () => {
         const pinned = title.classList.contains("sticky") ? title : header;
         const top = Number.parseFloat(getComputedStyle(pinned).top);
         list.style.setProperty("--worktime-header-offset", top + pinned.offsetHeight + "px");
      };

      const resize = new ResizeObserver(updateOffset);
      resize.observe(header);
      resize.observe(title);
      new MutationObserver(updateOffset).observe(title, {
         attributes: true,
         attributeFilter: ["class"],
      });
      updateOffset();
   })();
</script>

<?php
$this->endSection();
