<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$row = $page['row'];
$abilityList = $page['abilityList'];

?>

<article id="shifttype-ability">

   <div class="pb-3">
      <ul class="nav nav-tabs">
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('shifttype/detail/' . $row->shift_type_cd) ?>">詳細</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('shifttype/edit/' . $row->shift_type_cd) ?>">業務グループ編集</a>
         </li>
         <li class="nav-item">
            <a class="nav-link active" href="<?= site_url('shifttype/ability/' . $row->shift_type_cd) ?>">業務設定</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('shifttype/resource/' . $row->shift_type_cd) ?>">必要人数設定</a>
         </li>
      </ul>
   </div>

   <div class="row">

      <div class="col-4">

         <form method="post" action="<?= site_url('shifttype/ability/add'); ?>">
            <div class="mb-3">
               <h2 class="block-title">業務を設定してください</h2>
               <table class="table-v table-input table-add-ability">
                  <tbody>
                     <tr>
                        <th class="require">業務名</th>
                        <td>
                           <input
                              type="text"
                              name="ability_name"
                              maxlength="50"
                              class="form-control form-control-sm"
                              value="">

                        </td>
                     </tr>
                     <tr>
                        <th>業務略称（印刷用）</th>
                        <td>
                           <input
                              type="text"
                              name="ability_name_abbr"
                              maxlength="25"
                              class="form-control form-control-sm"
                              value="">

                        </td>
                     </tr>
                     <tr>
                        <th>予定勤務時間</th>
                        <td>
                           <div class="d-flex align-items-center gap-2">
                              <input
                                 type="number"
                                 id="planned-worktime-hour"
                                 class="form-control form-control-sm text-center"
                                 min="0"
                                 max="23"
                                 step="1"
                                 style="width: 80px;">

                              <span>.</span>

                              <select
                                 id="planned-worktime-decimal"
                                 class="form-select form-select-sm"
                                 style="width: 70px;">

                                 <option value="">
                                 </option>

                                 <?php for ($i = 0; $i <= 5; $i++): ?>
                                    <option value="<?= $i; ?>"><?= $i; ?></option>
                                 <?php endfor; ?>
                              </select>

                              <span>時間</span>

                              <input
                                 type="hidden"
                                 id="planned-worktime"
                                 name="planned_working_time">
                           </div>
                        </td>
                     </tr>
                     <tr>
                        <th>表示順</th>
                        <td>
                           <input
                              type="text"
                              name="sort"
                              maxlength="3"
                              class="form-control form-control-sm js-number-only"
                              value="">

                        </td>
                     </tr>
                  </tbody>
               </table>
            </div>
            <?= csrf_field() ?>
            <input type="hidden" name="shift_type_cd" value="<?= $row->shift_type_cd; ?>">
            <div class="text-end">
               <button type="submit" class="btn btn-primary">登録</button>
            </div>
         </form>

      </div>

      <div class="col-6">

         <div class="mb-3">
            <h2 class="block-title">設定された業務</h2>

            <?php if ($abilityList) : ?>

               <div class="card">
                  <table class="table-in-card-h table-edit-ability">
                     <thead>
                        <tr>
                           <th class="cell-sort">表示順</th>
                           <th class="cell-name">業務名</th>
                           <th class="cell-name-abbr">業務略称（印刷用）</th>
                           <th class="cell-planned-working-time">予定勤務時間</th>
                           <th class="cell-ope" colspan="3">操作</th>
                        </tr>
                     </thead>
                     <tbody>

                        <?php foreach ($abilityList as $v) : ?>

                           <tr>
                              <td class="cell-sort"><?= $v->sort; ?></td>
                              <td class="cell-name"><?= $v->ability_name; ?></td>
                              <td class="cell-name-abbr"><?= $v->ability_name_abbr; ?></td>
                              <td class="cell-planned-working-time"><?= $v->planned_working_time; ?> <?php if ($v->planned_working_time) : ?><small>時間</small><?php endif; ?></td>

                              <td class="cell-btn">
                                 <button
                                    type="button"
                                    class="btn btn-sm btn-success btn-open-modal"
                                    data-ability-cd="<?= $v->ability_cd; ?>"
                                    data-ability-name="<?= $v->ability_name; ?>"
                                    data-ability-name-abbr="<?= $v->ability_name_abbr; ?>"
                                    data-planned-working-time="<?= $v->planned_working_time; ?>"
                                    data-sort="<?= $v->sort; ?>">
                                    編集
                                 </button>
                              </td>
                              <td class="cell-btn cell-btn-rate">
                                 <button
                                    type="button"
                                    class="btn btn-sm btn-primary btn-open-modal-rate"
                                    data-assign-method="<?= $row->assign_method; ?>"
                                    data-shift-type-cd="<?= $row->shift_type_cd; ?>"
                                    data-ability-cd="<?= $v->ability_cd; ?>"
                                    data-mode="<?= $row->assign_method; ?>"
                                    data-ability-name="<?= $v->ability_name; ?>"
                                    data-ability-name-abbr="<?= $v->ability_name_abbr; ?>"
                                    data-sort="<?= $v->sort; ?>"
                                    <?php echo ($row->isAssignRate()) ? '' : 'disabled'; ?>>
                                    比率
                                 </button>
                              </td>
                              <td class="cell-btn cell-btn-delete">
                                 <button
                                    type="button"
                                    class="btn btn-sm btn-danger btn-open-modal-delete"
                                    data-ability-cd="<?= $v->ability_cd; ?>"
                                    data-ability-name="<?= $v->ability_name; ?>"
                                    data-ability-name-abbr="<?= $v->ability_name_abbr; ?>"
                                    data-sort="<?= $v->sort; ?>"
                                    data-planned-working-time="<?= $v->planned_working_time; ?>"
                                    data-can-delete="<?= $v->can_delete ? 'true' : 'false'; ?>">
                                    <i class="bi bi-trash3-fill"></i>
                                 </button>
                              </td>
                           </tr>

                        <?php endforeach; ?>

                     </tbody>
                  </table>
               </div>

            <?php else : ?>

               <div class="alert alert-warning">
                  業務はまだ登録されていません。
               </div>

            <?php endif; ?>

         </div>

      </div>

   </div>

   <!-- 設定用モーダル -->
   <div class="modal fade" id="modal-input" tabindex="-1">
      <div class="modal-dialog">
         <div class="modal-content">
            <form method="post" action="<?= site_url('shifttype/ability/edit') ?>">
               <div class="modal-header">
                  <h1 class="modal-title fs-5">業務の設定</h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div class="modal-body">
                  選択した業務の設定を行ってください。
                  <?= csrf_field() ?>
               </div>
               <table class="table-in-modal table-input table-input-ability">
                  <tbody>
                     <tr>
                        <th>業務グループ</th>
                        <td>
                           <span class="modal-label">
                              <?= $row->shift_type_name; ?>
                           </span>
                           <input type="hidden" name="shift_type_cd" value="<?= $row->shift_type_cd; ?>">
                        </td>
                     </tr>
                     <tr>
                        <th>業務名</th>
                        <td>
                           <input type="hidden" name="ability_cd" id="modal-ability-cd">
                           <input
                              type="text"
                              name="ability_name"
                              id="modal-ability-name"
                              class="form-control form-control-sm"
                              maxlength="50">
                        </td>
                     </tr>
                     <tr>
                        <th>業務略称（印刷用）</th>
                        <td>
                           <input
                              type="text"
                              name="ability_name_abbr"
                              id="modal-ability-name-abbr"
                              class="form-control form-control-sm"
                              maxlength="25">
                        </td>
                     </tr>
                     <tr>
                        <th>予定勤務時間</th>
                        <td>
                           <div class="d-flex align-items-center gap-2">
                              <input
                                 type="number"
                                 id="modal-planned-worktime-hour"
                                 class="form-control form-control-sm text-center"
                                 min="0"
                                 max="23"
                                 step="1"
                                 style="width: 80px;">

                              <span>.</span>

                              <select
                                 id="modal-planned-worktime-decimal"
                                 class="form-select form-select-sm"
                                 style="width: 70px;">
                                 <option value="">
                                 </option>
                                 <?php for ($i = 0; $i <= 5; $i++): ?>
                                    <option value="<?= $i; ?>"><?= $i; ?></option>
                                 <?php endfor; ?>
                              </select>

                              <span>時間</span>

                              <input
                                 type="hidden"
                                 id="modal-planned-worktime"
                                 name="planned_working_time">
                           </div>
                        </td>
                     </tr>
                     <tr>
                        <th>表示順</th>
                        <td>
                           <input
                              type="text"
                              name="sort"
                              id="modal-sort"
                              class="form-control form-control-sm js-number-only"
                              maxlength="3">
                        </td>
                     </tr>
                  </tbody>
               </table>
               <div class="modal-footer justify-content-between">
                  <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">キャンセル</button>
                  <button type="submit" class="btn btn-success" id="btn-submit">編集</button>
               </div>
            </form>
         </div>
      </div>
   </div>

   <!-- 比率設定用モーダル -->
   <div class="modal fade" id="modal-input-rate" tabindex="-1">
      <div class="modal-dialog">
         <div class="modal-content">
            <form class="form-staff-list" method="post" action="<?= site_url('shifttype/ability/setting') ?>">
               <input type="hidden" name="replace-data" id="replace-data">
               <div class="modal-header">
                  <h1 class="modal-title fs-5">業務の設定</h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div id="modal-flex">
                  <div id="ability">
                     <div class="modal-body">
                        選択した業務の設定を行ってください。
                        <?= csrf_field() ?>
                        <input type="hidden" name="staff_no" id="modal-staff-no">
                        <input type="hidden" name="mode" id="modal-input-mode" value="<?= $row->assign_method; ?>">
                        <input type="hidden" name="shift_type_cd" id="modal-shift-type-cd" value="<?= $row->shift_type_cd; ?>">
                     </div>
                     <table class="table-in-modal table-input table-input-ability">
                        <tbody>
                           <tr>
                              <th>業務名</th>
                              <td>
                                 <span class="modal-label" id="modal-ability"></span>
                                 <input type="hidden" name="ability_cd" id="modal-ability-cd-rate">
                              </td>
                           </tr>
                           <tr>
                              <th>ワークパワー</th>
                              <td>
                                 <div class="input-group input-group-sm input-group-ability-pt">
                                    <input
                                       type="text"
                                       name="ability_pt"
                                       id="modal-ability-pt"
                                       class="form-control js-number-only"
                                       maxlength="3">
                                    <span class="input-group-text">PT</span>
                                 </div>
                                 <input type="hidden" name="ability_pt" id="modal-ability-pt-hidden">
                              </td>
                           </tr>
                           <tr>
                              <th>優先順位</th>
                              <td>
                                 <input
                                    type="text"
                                    name="priority"
                                    id="modal-priority"
                                    class="form-control form-control-sm js-number-only"
                                    maxlength="2">
                                 <input type="hidden" name="priority" id="modal-priority-hidden">
                              </td>
                           </tr>
                           <tr>
                              <th>割当比率</th>
                              <td>
                                 <div class="input-group input-group-sm input-group-assign-rate">
                                    <select
                                       name="assign_rate"
                                       id="modal-assign-rate"
                                       class="form-select">
                                       <option value="" disabled selected>選択してください</option>
                                       <option value="0">0</option>
                                       <option value="10">10</option>
                                       <option value="20">20</option>
                                       <option value="30">30</option>
                                       <option value="40">40</option>
                                       <option value="50">50</option>
                                       <option value="60">60</option>
                                       <option value="70">70</option>
                                       <option value="80">80</option>
                                       <option value="90">90</option>
                                       <option value="100">100</option>
                                    </select>
                                    <input type="hidden" name="assign_rate" id="modal-assign-rate-hidden">
                                    <a href="#"
                                       data-bs-toggle="tooltip"
                                       data-bs-placement="right"
                                       data-bs-title="希望割当回数が0の場合のみ有効">
                                       <i class="bi bi-exclamation-diamond-fill text-success"></i>
                                    </a>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <th>希望割当回数</th>
                              <td>
                                 <input
                                    type="text"
                                    name="min_assign_count"
                                    id="modal-min-assign-count"
                                    class="form-control form-control-sm js-number-only"
                                    maxlength="2">
                                 <input type="hidden" name="min_assign_count" id="modal-min-assign-count-hidden">
                              </td>
                           </tr>
                        </tbody>
                     </table>
                     <div class="modal-footer modal-footer-rate d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">キャンセル</button>
                        <button type="" class="btn btn-success" id="btn-submit-staffs">編集</button>
                     </div>
                  </div>
               </div>
            </form>
         </div>
      </div>
   </div>

   <!-- 削除用モーダル -->
   <div class="modal fade" id="modal-delete" tabindex="-1">
      <div class="modal-dialog">
         <div class="modal-content">
            <div class="modal-header">
               <h1 class="modal-title fs-5">業務の削除</h1>
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
               下記の業務を削除しますか？
               <span class="text-danger">スタッフの担当可能業務としてこの業務が設定されている場合や、この業務に必要人数が設定されている場合は全て削除されます。</span>
            </div>
            <table class="table-in-modal table-input table-delete-ability">
               <tbody>
                  <tr>
                     <th>業務グループ</th>
                     <td>
                        <span class="modal-label">
                           <?= $row->shift_type_name; ?>
                        </span>
                     </td>
                  </tr>
                  <tr>
                     <th>業務名</th>
                     <td>
                        <span class="modal-label" id="delete-ability"></span>
                     </td>
                  </tr>
                  <tr>
                     <th>業務略称（印刷用）</th>
                     <td>
                        <span class="modal-label" id="delete-ability-abbr"></span>
                     </td>
                  </tr>
                  <tr>
                     <th>予定勤務時間</th>
                     <td>
                        <span class="modal-label" id="delete-planned-working-time"></span>
                     </td>
                  </tr>
                  <tr>
                     <th>表示順</th>
                     <td>
                        <span class="modal-label" id="delete-sort"></span>
                     </td>
                  </tr>
               </tbody>
            </table>
            <div class="modal-footer justify-content-between">
               <div id="modal-footer-message" class="">
                  この業務は既にシフト表に使用されています。
               </div>
               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">キャンセル</button>
               <form method="post" action="<?= site_url('shifttype/ability/delete'); ?>">
                  <?= csrf_field() ?>
                  <input type="hidden" name="shift_type_cd" value="<?= $row->shift_type_cd; ?>">
                  <input type="hidden" name="ability_cd" id="delete-ability-cd">
                  <button type="submit" class="btn btn-danger">削除</button>
               </form>
            </div>
         </div>
      </div>
   </div>

</article>

<script>
   //編集用モーダル
   const inputModal = document.getElementById('modal-input');

   //モーダル起動ボタン
   const openModalButtons = document.querySelectorAll('.btn-open-modal');

   //ボタンへイベントを追加
   openModalButtons.forEach(function(target) {
      target.addEventListener('click', function() {
         //データをモーダルへ渡す
         inputModal.data = this.dataset;

         //BSモーダル駆動
         const modal = new bootstrap.Modal(inputModal);
         modal.show();
      });
   });

   //モーダル起動時
   inputModal.addEventListener('show.bs.modal', function() {

      //業務CD
      const abilityCd = document.getElementById('modal-ability-cd');
      abilityCd.value = this.data.abilityCd;

      //業務名
      const abilityName = document.getElementById('modal-ability-name');
      abilityName.value = this.data.abilityName;

      //業務略称
      const abilityNameAbbr = document.getElementById('modal-ability-name-abbr');
      abilityNameAbbr.value = this.data.abilityNameAbbr;

      //予定勤務時間
      const hour = document.getElementById('modal-planned-worktime-hour');
      const decimal = document.getElementById('modal-planned-worktime-decimal');
      const hidden = document.getElementById('modal-planned-worktime');

      const val = parseFloat(this.data.plannedWorkingTime);
      if (!isNaN(val)) {
         hour.value = Math.floor(val);
         decimal.value = Math.round((val - Math.floor(val)) * 10);
      } else {
         hour.value = '';
         decimal.value = '';
         hidden.value = '';
      }

      function updatePlannedWorkTime() {

         // 両方未入力なら空文字
         if (hour.value === '' && decimal.value === '') {
            hidden.value = '';
            return;
         }

         // hiddenに設定するときだけ空欄を0として扱う
         const h = hour.value === '' ? '0' : hour.value;
         const d = decimal.value === '' ? '0' : decimal.value;

         hidden.value = `${h}.${d}`;
      }

      hour.addEventListener('input', updatePlannedWorkTime);
      decimal.addEventListener('change', updatePlannedWorkTime);

      // 初期値も反映
      updatePlannedWorkTime();

      //表示順
      const sort = document.getElementById('modal-sort');
      sort.value = this.data.sort;

   });

   //比率編集用モーダル
   const inputModalRate = document.getElementById('modal-input-rate');

   //モーダル起動ボタン
   const openModalButtonsRate = document.querySelectorAll('.btn-open-modal-rate');

   // 登録用データ保存インプットタグ
   const replaceData = document.getElementById('replace-data');

   // 現在編集中のstaffNo
   let edittedStaffNo = null;

   // 現在のモーダル上のスタッフリスト
   // 現在選択中のスタッフ
   let staffList = [];
   let taregetItem = null;

   //ボタンへイベントを追加
   openModalButtonsRate.forEach(function(target) {
      target.addEventListener('click', function() {
         //データをモーダルへ渡す
         inputModalRate.data = this.dataset;

         const modalFlex = document.getElementById('modal-flex');

         const staffList = document.getElementsByClassName('staff-list');

         if (staffList.length > 0) {
            Array.from(staffList).forEach((staff) => staff.remove());
         }

         //優先順
         if (inputModalRate.data.assignMethod == 0) {
            inputModalRate.children[0].classList.remove('modal-lg');
            modalFlex.classList.remove('modal-flex');
         }
         //割当比
         else {
            inputModalRate.children[0].classList.add('modal-lg');
            modalFlex.classList.add('modal-flex');

            //スタッフ一覧表示用のテーブルを作成
            const staffList = document.createElement('div');
            staffList.classList.add('staff-list');
            modalFlex.appendChild(staffList);

            const tableLabel = document.createElement('div');
            tableLabel.classList.add('table-label');
            tableLabel.textContent = "この業務の担当スタッフ一覧";
            staffList.appendChild(tableLabel);

            //スタッフ一覧表示用のテーブルを作成
            const table = document.createElement('table');
            table.classList.add('table');
            tableLabel.appendChild(table);

            //thead
            const thead = document.createElement('thead');
            // スクロールバーがあるとヘッダ幅がボディとずれるのでマージンを確保しておく
            thead.style.marginRight = "20px";
            table.appendChild(thead);

            //tr
            const theadRow = document.createElement('tr');
            thead.appendChild(theadRow);

            //th
            const th1 = document.createElement('th');
            th1.textContent = 'スタッフ名';
            theadRow.appendChild(th1);

            const th2 = document.createElement('th');
            th2.textContent = '割当比率(%)';
            theadRow.appendChild(th2);

            const th3 = document.createElement('th');
            th3.textContent = '希望割当回数';
            theadRow.appendChild(th3);

            const th4 = document.createElement('th');
            th4.classList.add('staff-operation');
            th4.textContent = '操作';
            theadRow.appendChild(th4);

            //tbody
            const tbody = document.createElement('tbody');
            tbody.classList.add('modal-staff-list-body');
            table.appendChild(tbody);

            //割当比率合計
            const totalAssignRateElement = document.createElement('div');
            totalAssignRateElement.classList.add('total-assign-rate');
            staffList.appendChild(totalAssignRateElement);

            const totalAssignRateElementLabel = document.createElement('div');
            totalAssignRateElementLabel.classList.add('total-assign-rate-label');
            totalAssignRateElementLabel.textContent = "割当比率合計:";
            totalAssignRateElement.appendChild(totalAssignRateElementLabel);

            const totalAssignRateElementValue = document.createElement('div');
            totalAssignRateElementValue.classList.add('total-assign-rate-value');
            totalAssignRateElement.appendChild(totalAssignRateElementValue);
         }

         //BSモーダル駆動
         const modal = new bootstrap.Modal(inputModalRate);
         modal.show();
      })
   });

   //モーダル起動時
   inputModalRate.addEventListener('show.bs.modal', function() {

      // 追加・編集ボタン
      const btnSubmit = document.getElementById('btn-submit-staffs');

      // スタッフNo
      const staffNo = document.getElementById('modal-staff-no');

      //業務グループ
      // const shiftName = document.getElementById('modal-shift-type');
      // shiftName.textContent = this.data.shiftName;

      //業務グループCD
      const shiftCd = document.getElementById('modal-shift-type-cd');
      shiftCd.value = this.data.shiftCd;

      //業務名
      const abilityName = document.getElementById('modal-ability');
      abilityName.textContent = this.data.abilityName;

      //業務CD
      const abilityCd = document.getElementById('modal-ability-cd-rate');
      abilityCd.value = this.data.abilityCd;

      //ワークパワー
      const abilityPt = document.getElementById('modal-ability-pt');
      const hiddenAbilityPt = document.getElementById('modal-ability-pt-hidden');
      if (this.data.abilityPt != undefined) {
         abilityPt.value = this.data.abilityPt;
         hiddenAbilityPt.value = this.data.abilityPt;
      } else {
         abilityPt.value = null;
         hiddenAbilityPt.value = null;
      }
      abilityPt.disabled = true;
      hiddenAbilityPt.disabled = false;

      //優先順位
      const priority = document.getElementById('modal-priority');
      const hiddenPriority = document.getElementById('modal-priority-hidden');
      if (this.data.priority != undefined) {
         priority.value = this.data.priority;
         hiddenPriority.value = this.data.priority;
      } else {
         priority.value = null;
         hiddenPriority.value = null;
      }
      priority.disabled = true;
      hiddenPriority.disabled = false;

      //割当比率
      const assignRate = document.getElementById('modal-assign-rate');
      const hiddenAssignRate = document.getElementById('modal-assign-rate-hidden');
      if (this.data.assignRate != undefined) {
         assignRate.value = this.data.assignRate;
         if (isNaN(assignRate.value) || assignRate.value == '') {
            assignRate.value = 0;
         }
         hiddenAssignRate.value = this.data.assignRate;
         assignRate.disabled = false;
         hiddenAssignRate.disabled = false;
      } else {
         assignRate.value = null;
         hiddenAssignRate.value = null;
         assignRate.disabled = true;
         hiddenAssignRate.disabled = false;
      }

      //希望割当回数
      const minAssignCount = document.getElementById('modal-min-assign-count');
      const hiddenMinAssignCount = document.getElementById('modal-min-assign-count-hidden');
      if (this.data.minAssignCount != undefined) {
         minAssignCount.value = this.data.minAssignCount;
         hiddenMinAssignCount.value = this.data.minAssignCount;
         minAssignCount.disabled = false;
         hiddenMinAssignCount.disabled = false;
      } else {
         minAssignCount.value = null;
         hiddenMinAssignCount.value = null;
         minAssignCount.disabled = true;
         hiddenMinAssignCount.disabled = false;
      }

      //処理モード
      const mode = document.getElementById('modal-input-mode');
      mode.value = this.data.mode;

      <?php //ワークパワーのバリデーション 
      ?>
      abilityPt.addEventListener('input', () => {
         removeHeadZero(abilityPt);
      })

      <?php //優先順位のバリデーション 
      ?>
      priority.addEventListener('input', () => {
         removeHeadZero(priority);
      })

      <?php //割当比率のバリデーション 
      ?>
      assignRate.addEventListener('change', () => {
         //希望割当回数を0にする
         minAssignCount.value = '0';
         changeTableFromUI();
      })

      <?php //希望割当回数バリデーション 
      ?>
      minAssignCount.addEventListener('input', () => {
         removeHeadZero(minAssignCount);
         if (isNaN(minAssignCount.value) || minAssignCount.value == '') {
            minAssignCount.value = 0;
         }

         if (minAssignCount.value < 0) {
            minAssignCount.value = 0;
         }
         if (minAssignCount.value > 31) {
            minAssignCount.value = 31;
         }

         //割当比率を0にする
         assignRate.value = '0';
         changeTableFromUI();
      })


      <?php // 追加・編集ボタンのクリックイベントを追加 
      ?>
      btnSubmit.addEventListener('click', () => {
         replaceData.value = JSON.stringify(staffList);
      });

      document.querySelector(".form-staff-list").addEventListener("submit", function() {
         if (btnSubmit.textContent == "追加" && staffList.length == 0) {
            // リストに該当スタッフのデータを追加
            staffList.push({
               staff_no: staffNo,
               shift_type_cd: shiftCd.value,
               ability_cd: abilityCd.value,
               staff_name: staffName,
               ability_pt: abilityPt.value,
               priority: priority.value,
               assign_rate: assignRate.value,
               min_assign_count: minAssignCount.value
            });
         }

         replaceData.value = JSON.stringify(staffList);
      });

      function removeHeadZero(element) {
         if (element.value.length > 1 && element.value.charAt(0) == "0") {
            element.value = element.value.substr(1, element.value.length - 1);
         }
      }

      <?php //UI操作に応じてスタッフ一覧表を更新する 
      ?>

      function changeTableFromUI() {
         //スタッフ一覧テーブル
         const staffListTable = document.getElementsByClassName('modal-staff-list-body')[0];

         //テーブルが存在しないならreturn
         if (staffListTable == null) {
            return;
         }
         <?php //スタッフ一覧を取得 
         ?>
         const staffListTableRows = staffListTable.children;

         let isStaffExists = false;
         let totalAssignRate = 0;


         <?php //スタッフ一覧に編集中のスタッフが存在するか確認 
         ?>
         for (const staff of staffListTableRows) {

            if (staff.dataset.staffNo == edittedStaffNo) {
               isStaffExists = true;
            }
         }

         <?php //スタッフ一覧に編集中のスタッフが存在する場合は表を編集 
         ?>
         var target = null;
         if (isStaffExists) {
            for (const staff of staffListTableRows) {
               if (staff.dataset.staffNo == edittedStaffNo) {
                  <?php //値が更新された場合はnewクラスを付与して強調表示 
                  ?>
                  let beforeAssignRateValue = staff.children[1].textContent;
                  let beforeMinAssignCountValue = staff.children[2].textContent;
                  if (!isAssignRateEdited && beforeAssignRateValue != assignRate.value) {
                     isAssignRateEdited = true;
                     staff.children[1].classList.add("new");
                  }
                  if (!isMinAssignCountEdited && beforeMinAssignCountValue != minAssignCount.value) {
                     isMinAssignCountEdited = true;
                     staff.children[2].classList.add("new");
                  }

                  staff.children[1].textContent = assignRate.value;
                  staff.children[2].textContent = minAssignCount.value;

                  targetItem = staffList.find(x => x.staff_no === edittedStaffNo);
                  targetItem.assign_rate = assignRate.value;
                  targetItem.min_assign_count = minAssignCount.value;
               }
               totalAssignRate += parseInt(staff.children[1].textContent);
            }
         }
         <?php //スタッフ一覧に編集中のスタッフが存在しない場合は表を追加
         ?>else {
            const totalAssignRateValueElement = document.getElementsByClassName('total-assign-rate-value')[0];
            let alreadyExistsAssignRate = parseInt(totalAssignRateValueElement.textContent.substr(0, totalAssignRateValueElement.textContent.indexOf('%')));

            //tr
            const tbodyRow = document.createElement('tr');
            tbodyRow.dataset.staffNo = staffNo;
            staffListTable.appendChild(tbodyRow);

            //td
            const td1 = document.createElement('td');
            td1.textContent = staffName;
            td1.classList.add("new");
            tbodyRow.appendChild(td1);

            const td2 = document.createElement('td');
            td2.textContent = assignRate.value;
            td2.classList.add("new");
            tbodyRow.appendChild(td2);

            const td3 = document.createElement('td');
            td3.textContent = minAssignCount.value;
            td3.classList.add("new");
            tbodyRow.appendChild(td3);

            // リストに該当スタッフのデータを追加
            staffList.push({
               staff_no: staffNo,
               shift_type_cd: shiftCd.value,
               ability_cd: abilityCd.value,
               staff_name: staffName,
               ability_pt: abilityPt.value,
               priority: priority.value,
               assign_rate: assignRate.value,
               min_assign_count: minAssignCount.value
            });

            totalAssignRate += parseInt(assignRate.value) + alreadyExistsAssignRate;
         }

         <?php //割当比率の合計が100を超えていた場合は、合計値が100以下となる最大の選択肢へ変更 
         ?>
         targetItem = staffList.find(x => x.staff_no === edittedStaffNo);
         if (totalAssignRate > 100) {
            const overValue = totalAssignRate - 100;
            if (assignRate.value > Math.ceil(overValue)) {
               assignRate.value = assignRate.value - Math.ceil(overValue);
               totalAssignRate -= Math.ceil(overValue);
               // リスト側も書き換え
               targetItem.assign_rate -= Math.ceil(overValue);
               //changeTableFromUI();
            } else {
               //変更の取り消し
               const assignRateBeforeClear = assignRate.value;
               totalAssignRate -= assignRateBeforeClear;
               // リスト側も書き換え
               targetItem.assign_rate -= assignRateBeforeClear;

               assignRate.value = 0;
            }

            //表の表示を変更
            for (const staff of staffListTableRows) {
               if (staff.dataset.staffNo == edittedStaffNo) {
                  staff.children[1].textContent = assignRate.value;
                  staff.children[2].textContent = minAssignCount.value;
               }
            }
         }

         <?php //割当比率の合計値が100ではない場合は警告表示 
         ?>
         const totalAssignRateValueElement = document.getElementsByClassName('total-assign-rate-value')[0];
         totalAssignRateValueElement.textContent = totalAssignRate + '%';
         if (parseInt(totalAssignRate) != 100) {
            totalAssignRateValueElement.classList.add('warn');

            //割当比率が100を超えている場合のみ更新ボタンを無効化
            if (parseInt(totalAssignRate) > 100) {
               btnSubmit.disabled = true;
            }
         } else {
            totalAssignRateValueElement.classList.remove('warn');
            btnSubmit.disabled = false;
         }
      }

      <?php //割り当て方法が割当比の場合に、モーダルオープン時にスタッフ一覧を取得する(非同期) 
      ?>
      if (this.data.assignMethod == 1) {

         //通信成功するまで各種ボタンを無効化
         assignRate.disabled = true;
         minAssignCount.disabled = true;

         //編集状況の初期化
         isNewRow = false;
         isAssignRateEdited = false;
         isMinAssignCountEdited = false;

         //ポストデータ
         const postData = {
            shiftTypeCD: this.data.shiftTypeCd,
            abilityCD: this.data.abilityCd,
         };

         const totalAssignRateValueElement = document.getElementsByClassName('total-assign-rate-value')[0];
         totalAssignRateValueElement.textContent = '0%';
         totalAssignRateValueElement.classList.add('warn');
         btnSubmit.disabled = true;

         //疎通開始
         axios.post(ROOT + 'api/staff/get', postData)
            .then((res) => {
               //通信成功

               //スタッフ一覧テーブル(モーダルオープン時にstaffTableListを作成してある)
               const staffListTable = document.getElementsByClassName('modal-staff-list-body')[0];

               //通信エラーメッセージがあるなら削除
               const alert = document.getElementsByClassName('connection-failuer-alert')[0];
               if (alert != null) {
                  alert.remove();
               }

               const staffArray = JSON.parse(res.data.body);
               staffList = staffArray;
               let totalAssignRate = 0;
               staffArray.forEach(function(staff) {
                  //tr
                  const tbodyRow = document.createElement('tr');
                  tbodyRow.dataset.staffNo = staff.staff_no;
                  staffListTable.appendChild(tbodyRow);

                  //スタッフ名カラム
                  const td1 = document.createElement('td');
                  td1.textContent = staff.staff_name;
                  tbodyRow.appendChild(td1);

                  // 割当比カラム
                  const td2 = document.createElement('td');

                  if (staff.assign_rate == null) {
                     select.selectedIndex = 0;
                  }
                  td2.textContent = staff.assign_rate;

                  tbodyRow.appendChild(td2);

                  // 最小割当回数カラム
                  const td3 = document.createElement('td');
                  if (staff.min_assign_count == null) {
                     staff.min_assign_count = 0;
                  }
                  td3.textContent = staff.min_assign_count;
                  tbodyRow.appendChild(td3);

                  totalAssignRate += parseInt(staff.assign_rate);

                  // スタッフ割当比変更ボタン
                  const td4 = document.createElement('td');
                  const btnStaffEdit = document.createElement('button');
                  btnStaffEdit.textContent = "選択";
                  btnStaffEdit.classList.add('btn');
                  btnStaffEdit.classList.add('btn-dark');
                  btnStaffEdit.classList.add('btn-sm');
                  btnStaffEdit.classList.add(`btn-staff-${staff.staff_no}`);
                  btnStaffEdit.type = "button";
                  btnStaffEdit.addEventListener('click', () => {
                     // 編集中のスタッフを書き換え   
                     edittedStaffNo = staff.staff_no;

                     // 一旦全部リセット（任意）
                     document.querySelectorAll("tr").forEach(tr => {
                        if (tr.classList.contains("table-secondary")) {
                           tr.classList.remove("table-secondary");
                        }
                     });

                     // 該当行を取得して、クリックで選択行の背景色を変更
                     const target = document.querySelector(`tr[data-staff-no="${staff.staff_no}"]`);
                     if (target) {
                        target.classList.add("table-secondary");
                     }

                     targetItem = staffList.find(x => x.staff_no === staff.staff_no);

                     // クリックしたら該当行のデータをUIに反映
                     staffNo.value = targetItem.staff_no;
                     shiftCd.value = targetItem.shift_type_cd;
                     abilityCd.value = targetItem.ability_cd;
                     abilityPt.value = targetItem.ability_pt;
                     priority.value = targetItem.priority;
                     assignRate.value = targetItem.assign_rate;
                     minAssignCount.value = targetItem.min_assign_count;
                     hiddenAbilityPt.value = targetItem.ability_pt;
                     hiddenPriority.value = targetItem.priority;
                     hiddenAssignRate.value = targetItem.assign_rate;
                     hiddenMinAssignCount.value = targetItem.min_assign_count;
                  });

                  td4.appendChild(btnStaffEdit);
                  tbodyRow.appendChild(td4);

                  // リスト初期選択は、現在編集中のスタッフに
                  if (staffArray.length > 0 && staff == staffArray[0]) {
                     btnStaffEdit.click();
                  }
               });

               if (staffList.length <= 0) {
                  //tr
                  const tbodyRow = document.createElement('tr');
                  const td = document.createElement('td');
                  const alert = `<div class= "alert alert-warning text-center">
                                    この業務にはスタッフが登録されていません。
                                 </div>`
                  tbodyRow.appendChild(td);
                  staffListTable.appendChild(tbodyRow);
                  staffListTable.classList.add("text-center");
                  td.style.width = "100%";
                  td.colSpan = "4";
                  td.innerHTML = alert;
                  td.classList.add("pb-0");
               }

               totalAssignRateValueElement.textContent = totalAssignRate + '%';
               if (parseInt(totalAssignRate) <= 100) {
                  btnSubmit.disabled = false;
                  if (parseInt(totalAssignRate) == 100) {
                     totalAssignRateValueElement.classList.remove('warn');
                  }
               }
            })
            .catch(err => {
               //通信失敗
               console.log(err);
               const tableLabel = document.getElementsByClassName('table-label')[0];

               const alertDiv = document.createElement('div');
               alertDiv.classList.add('alert');
               alertDiv.classList.add('alert-danger');
               alertDiv.classList.add('d-flex');
               alertDiv.classList.add('align-items-center');
               alertDiv.classList.add('connection-failuer-alert');
               tableLabel.appendChild(alertDiv);

               const alertIcon = document.createElement('i');
               alertIcon.classList.add('bi-exclamation-octagon-fill');
               alertDiv.appendChild(alertIcon);

               const alertMessage = document.createElement('div');
               alertMessage.classList.add('mx-2');
               alertMessage.textContent = "スタッフ一覧の取得に失敗しました"
               alertDiv.appendChild(alertMessage);
            })
            .finally(() => {
               // データが存在すれば
               if (assignRate.value != undefined && assignRate.value != null && assignRate.value != '') {
                  assignRate.disabled = false;
               }

               if (minAssignCount.value != undefined && minAssignCount.value != null && assignRate.value != '') {
                  minAssignCount.disabled = false;
               }

               if (staffList.length <= 0) {
                  btnSubmit.disabled = true;
               } else {
                  btnSubmit.disabled = false;
               }
            });
      }
   });

   //削除用モーダル
   const deleteModal = document.getElementById('modal-delete');

   //モーダル起動ボタン
   const openDeleteModalButtons = document.querySelectorAll('.btn-open-modal-delete');

   //イベント付与
   openDeleteModalButtons.forEach(function(target) {
      target.addEventListener('click', function() {
         deleteModal.data = this.dataset;

         //BSモーダル駆動
         const modal = new bootstrap.Modal(deleteModal);
         modal.show();
      });
   });

   //削除モーダルのオープン時
   deleteModal.addEventListener('show.bs.modal', function() {

      //業務CD
      const abilityCd = document.getElementById('delete-ability-cd');
      abilityCd.value = this.data.abilityCd;

      //業務名
      const abilityName = document.getElementById('delete-ability');
      abilityName.textContent = this.data.abilityName;

      //業務略称
      const abilityNameAbbr = document.getElementById('delete-ability-abbr');
      abilityNameAbbr.textContent = this.data.abilityNameAbbr;

      //予定勤務時間
      const plannedWorkingTime = document.getElementById('delete-planned-working-time');
      plannedWorkingTime.textContent = this.data.plannedWorkingTime;

      //表示順
      const sort = document.getElementById('delete-sort');
      sort.textContent = this.data.sort;

      //メッセージ
      const footerMsg = document.getElementById('modal-footer-message');

      if (this.data.canDelete == 'true') {
         footerMsg.classList.remove('open');
      } else {
         footerMsg.classList.add('open');
      }
   });

   // 予定勤務時間のハンドリング
   const hour = document.getElementById('planned-worktime-hour');
   const decimal = document.getElementById('planned-worktime-decimal');
   const hidden = document.getElementById('planned-worktime');

   function updatePlannedWorkTime() {

      // 両方未入力なら空文字
      if (hour.value === '' && decimal.value === '') {
         hidden.value = '';
         return;
      }

      // hiddenに設定するときだけ空欄を0として扱う
      const h = hour.value === '' ? '0' : hour.value;
      const d = decimal.value === '' ? '0' : decimal.value;

      hidden.value = `${h}.${d}`;
   }

   hour.addEventListener('input', updatePlannedWorkTime);
   decimal.addEventListener('change', updatePlannedWorkTime);

   // 初期値も反映
   updatePlannedWorkTime();
</script>

<?php
$this->endSection();
