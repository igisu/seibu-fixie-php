<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$ymLink = $page['ymLink'];
$targetMonth = $page['targetMonth'];
$targetYm = $targetMonth->format('Ym');
$staff = $page['staff'];

$calendar = $page['calendar'];
$daily = $page['daily'];

?>

<article id="worktime-daily">

   <div class="pb-3">
      <ul class="nav nav-tabs justify-content-center">
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('worktime/daily/' . $ymLink['prev']['link'] . '/' . $staff->staff_no); ?>"><?= $ymLink['prev']['name'] ?></a>
         </li>
         <li class="nav-item">
            <a class="nav-link active" href="<?= site_url('worktime/daily/' . $ymLink['this']['link'] . '/' . $staff->staff_no); ?>"><?= $ymLink['this']['name'] ?></a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('worktime/daily/' . $ymLink['next']['link'] . '/' . $staff->staff_no); ?>"><?= $ymLink['next']['name'] ?></a>
         </li>
      </ul>
   </div>

   <div class="monthly-summary mb-3">

      <div class="monthly-total">
         <div class="target-month">
            <?= $targetMonth->format('Y年n月') ?>
         </div>

         <div class="monthly-total-worktime">
            <div class="label">
               トータル勤務時間
            </div>
            <div class="value">
               <?= $daily->getMonthTotalWorkTime() ?>
               <span class="unit">時間</span>
            </div>

         </div>

         <div class="monthly-total-worktime-actual">
            <div class="label">うち実働時間</div>
            <div class="value">
               <?= $daily->getMonthTotalActualWorkTime() ?>
               <span class="unit">時間</span>
            </div>
         </div>
      </div>

      <div class="monthly-detail">
         <h2 class="block-title">スタッフ情報</h2>
         <div class="card staff-info mb-3">
            <table class="table-staff-info">
               <tbody>
                  <tr>
                     <th>スタッフ番号</th>
                     <td><?= $staff->staff_no ?></td>
                     <th>週基準勤務時間</th>
                     <td><?= $staff->getWeeklyStandardWorkingTimeForScreen() ?></td>
                  </tr>
                  <tr>
                     <th>スタッフ名</th>
                     <td><?= $staff->staff_name ?></td>
                     <th>社会保険加入</th>
                     <td>
                        <span
                           class="label-insurance <?= $staff->getSocialInsuranceClassName() ?>">
                           <?= $staff->getSocialInsurance() ?>
                        </span>
                     </td>
                  </tr>
               </tbody>
            </table>
         </div>

         <?php if ($daily->weeklyAlerts) : ?>

            <div class="monthly-alert">

               <h2 class="block-title">週ごとの勤務時間</h2>

               <div class="weekly-alert">

                  <?php foreach ($daily->weeklyAlerts as $alert) : ?>

                     <div class="monthly-alert-item <?= $alert->getClassName() ?>">
                        <div class="week-range">
                           <?= $alert->getStartDate('m/d') ?> ～ <?= $alert->getEndDate('m/d') ?>
                        </div>
                        <div class="work-weekly-total">
                           <strong class="weekly-work-time"><?= $alert->getWorkTime() ?></strong>
                           <span class="unit">時間</span>
                        </div>
                     </div>

                  <?php endforeach; ?>

               </div>

            </div>

         <?php endif; ?>

      </div>
   </div>

   <table class="table-worktime-daily">
      <thead>
         <tr>
            <th
               rowspan="2"
               colspan="3"
               class="cell-space"></th>

            <?php foreach ($calendar as $v) : ?>

               <?php if ($v->isTargetMonth($targetYm)) : ?>

                  <td class="cell-d <?= $v->getCssClassName() ?> "><?= $v->getDay(); ?></td>

               <?php endif; ?>

            <?php endforeach; ?>

         </tr>
         <tr>
            <?php foreach ($calendar as $v) : ?>

               <?php if ($v->isTargetMonth($targetYm)) : ?>

                  <td class="cell-d <?= $v->getCssClassName() ?> "><?= $v->getWeekName(); ?></td>

               <?php endif; ?>

            <?php endforeach; ?>
         </tr>
      </thead>

      <tbody>

         <?php if (count($daily->shiftType)): ?>

            <?php foreach ($daily->shiftType as $sno => $s): ?>

               <tr>

                  <?php if ($sno == array_key_first($daily->shiftType)): ?>

                     <td
                        rowspan="<?= $daily->getAbilityTotalCount() ?>"
                        class="cell-block cell-block-shift">シフト</td>

                  <?php endif; ?>

                  <td
                     class="cell-shift-type"
                     rowspan="<?= count($s->shiftAbility); ?>"><?= $s->shift_type_name; ?></td>

                  <?php foreach ($s->shiftAbility as $ano => $ability) : ?>

                     <?= ($ano !== array_key_first($s->shiftAbility)) ? "<tr>" : ""; ?>

                     <td class="cell-ability"><?= $ability->ability_name; ?></td>

                     <?php foreach ($ability->calendar as $cal): ?>

                        <?php if ($cal->isTargetMonth($targetYm)) : ?>

                           <td class="cell-r <?= $cal->getCssClassName() ?> <?= $cal->isShiftClassName() ?>"><?= $cal->getShiftDisplay() ?></td>

                        <?php endif; ?>

                     <?php endforeach; ?>

                     <?= ($ano !== array_key_first($s->shiftAbility)) ? "</tr>" : ""; ?>

                  <?php endforeach; ?>

               </tr>

            <?php endforeach; ?>



            <?php foreach ($daily->shiftType as $wno => $s): ?>

               <tr>

                  <?php if ($wno == array_key_first($daily->shiftType)): ?>

                     <td
                        rowspan="<?= $daily->getAbilityTotalCount() ?>"
                        class="cell-block cell-block-shift">勤務時間</td>

                  <?php endif; ?>

                  <td
                     class="cell-shift-type"
                     rowspan="<?= count($s->shiftAbility); ?>"><?= $s->shift_type_name; ?></td>

                  <?php foreach ($s->shiftAbility as $ano => $ability) : ?>

                     <?= ($ano !== array_key_first($s->shiftAbility)) ? "<tr>" : ""; ?>

                     <td class="cell-ability"><?= $ability->ability_name; ?></td>

                     <?php foreach ($ability->calendar as $cal): ?>

                        <?php if ($cal->isTargetMonth($targetYm)) : ?>

                           <td class="cell-r <?= $cal->getCssClassName() ?> <?= $cal->isShiftClassName() ?>">
                              <?= $cal->getShiftWorkTime() ?>
                           </td>

                        <?php endif; ?>

                     <?php endforeach; ?>

                     <?= ($ano !== array_key_first($s->shiftAbility)) ? "</tr>" : ""; ?>

                  <?php endforeach; ?>

               </tr>

            <?php endforeach; ?>

         <?php else: ?>

            <tr>
               <td
                  colspan="<?= count($calendar) + 3 ?>"
                  class="cell-no-shift">シフトが作成されていません</td>
            </tr>

         <?php endif; ?>

         <tr class="tr-final">
            <td
               colspan="3"
               class="cell-block">採用勤務時間</td>

            <?php foreach ($daily->compareCalendar as $cal) : ?>

               <?php if ($cal->isTargetMonth($targetYm)) : ?>

                  <td class="cell-r cell-final-work-time <?= $cal->getCssClassName() ?>">
                     <?= $cal->getFinalWorkTime() ?>
                  </td>

               <?php endif; ?>

            <?php endforeach; ?>

         </tr>

         <tr class="tr-actual">
            <td
               colspan="3"
               class="cell-block">実働時間（エムフロー）</td>

            <?php foreach ($daily->compareCalendar as $cal) : ?>

               <?php if ($cal->isTargetMonth($targetYm)) : ?>

                  <td class="cell-r <?= $cal->getCssClassName() ?> <?= $cal->getWorkClassName() ?>">
                     <?= $cal->getWorkTime() ?>
                  </td>

               <?php endif; ?>

            <?php endforeach; ?>

         </tr>



      </tbody>


   </table>

</article>


<?php
$this->endSection();
