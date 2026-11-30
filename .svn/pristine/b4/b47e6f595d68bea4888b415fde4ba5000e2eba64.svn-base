<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$row = $page['row'];

$abilityList = $page['abilityList'];

?>

<article id="staff-ability">

   <div class="pb-3">
      <ul class="nav nav-tabs">
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/detail/' . $row->staff_no) ?>">詳細</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/edit/' . $row->staff_no) ?>">スタッフ編集</a>
         </li>
         <li class="nav-item">
            <a class="nav-link active" href="<?= site_url('staff/ability/' . $row->staff_no) ?>">能力設定</a>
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

   <div>
      <h2 class="block-title">能力を設定してください</h2>
      <p>
         100PT = 1人分で設定を行ってください。<br>
         シングルタイプは、<strong class="text-danger">1つのシフトで設定可能な能力は1つのみ</strong>です。<br>
         マルチタイプは、<strong class="text-danger">1つのシフトで複数の能力を設定可能</strong>です。
      </p>

      <div class="shift-types">

         <?php foreach ($abilityList as $st) : ?>

            <div class="card shift-type-block">
               <h3 class="shift-type-name">
                  <div class="name-block">
                     <span>
                        <?= $st->shift_type_name; ?>
                     </span>
                     <div class="ability-mode">
                        <span class="assign-method method-<?= $st->assign_method; ?>"><?= $st->getAssignMethodName(); ?></span>
                        <span class="mode mode-<?= $st->multi_flg; ?>"><?= $st->getModeName(); ?></span>
                     </div>
                  </div>
               </h3>
               <table class="table-in-card-h table-add-ability">
                  <thead>
                     <tr>
                        <th class="cell-ability-name">能力名</th>
                        <th class="cell-ability-pt">能力値</th>
                        <th class="cell-priority <?= ($st->assign_method == 1) ? 'disabled' : ''; ?>">優先順</th>
                        <th class="cell-assign-rate <?= ($st->assign_method == 0) ? 'disabled' : ''; ?>">割当比率</th>
                        <th class="cell-min-assign-count <?= ($st->assign_method == 0) ? 'disabled' : ''; ?>">希望割当回数</th>
                        <th class="cell-btns" colspan="2">操作</th>
                     </tr>
                  </thead>
                  <tbody>

                     <?php foreach ($st->abilityList as $ab) :  ?>

                        <tr class="<?php if (!$ab->isSetting()) echo 'no-set'; ?>">
                           <?php $totalAssignRateWrongFlg = $ab->isSetting() && $st->assign_method == 1 && $ab->total_assign_rate != null && $ab->total_assign_rate != 100 ? 1 : 0 ?>
                           <td class="cell-ability-name<?= ($totalAssignRateWrongFlg == 1) ? ' wrong' : ''; ?>"><?= $ab->ability_name; ?></td>
                           <td class="cell-ability-pt <?= ($st->assign_method == 1) ? 'disabled' : ''; ?><?= ($totalAssignRateWrongFlg == 1) ? ' wrong' : ''; ?>"><?= $ab->ability_pt; ?></td>
                           <td class="cell-priority <?= ($st->assign_method == 1) ? 'disabled' : ''; ?><?= ($totalAssignRateWrongFlg == 1) ? ' wrong' : ''; ?>"><?= $ab->priority; ?></td>
                           <td class="cell-assign-rate <?= ($st->assign_method == 0) ? 'disabled' : ''; ?><?= ($totalAssignRateWrongFlg == 1) ? ' wrong' : ''; ?>"><?= $ab->assign_rate; ?></td>
                           <td class="cell-min-assign-count <?= ($st->assign_method == 0) ? 'disabled' : ''; ?><?= ($totalAssignRateWrongFlg == 1) ? ' wrong' : ''; ?>"><?= $ab->min_assign_count; ?></td>

                           <td class="cell-btn<?= ($totalAssignRateWrongFlg == 1) ? ' wrong' : ''; ?>">
                              <button
                                 type="button"
                                 class="btn btn-sm btn-open-modal <?= ($ab->isSetting()) ? 'btn-success' : 'btn-primary'; ?>"
                                 data-shift-cd="<?= $st->shift_type_cd; ?>"
                                 data-shift-name="<?= $st->shift_type_name; ?>"
                                 data-ability-cd="<?= $ab->ability_cd; ?>"
                                 data-ability-name="<?= $ab->ability_name; ?>"
                                 data-ability-pt="<?= $ab->getAbilityPt(); ?>"
                                 data-priority="<?= $ab->getPriority(); ?>"
                                 data-assign-rate="<?= $ab->getAssignRate(); ?>"
                                 data-min-assign-count="<?= $ab->getMinAssignCount(); ?>"
                                 data-mode="<?= $ab->getModeName(); ?>"
                                 data-assign-method="<?= $st->assign_method ?>"
                                 data-total-assign-rate="<?= $ab->total_assign_rate != null ? $ab->total_assign_rate : 0 ?>"
                                 <?= (!$st->isAdd() && !$ab->isSetting()) ? 'disabled' : ''; ?>>
                                 <?= $ab->getButtonName(); ?>
                              </button>
                           </td>
                           <td class="cell-btn cell-btn-delete<?= ($totalAssignRateWrongFlg == 1) ? ' wrong' : ''; ?>">
                              <button
                                 type="button"
                                 class="btn btn-sm btn-danger btn-open-modal-delete"
                                 data-shift-cd="<?= $st->shift_type_cd; ?>"
                                 data-shift-name="<?= $st->shift_type_name; ?>"
                                 data-ability-cd="<?= $ab->ability_cd; ?>"
                                 data-ability-name="<?= $ab->ability_name; ?>"
                                 data-ability-pt="<?= $ab->getAbilityPt(); ?>"
                                 data-priority="<?= $ab->getPriority(); ?>"
                                 data-assign-rate="<?= $ab->getAssignRate(); ?>"
                                 data-min-assign-count="<?= $ab->getMinAssignCount(); ?>"
                                 <?= ($ab->isSetting()) ? '' : 'disabled'; ?>>
                                 <i class="bi bi-trash3-fill"></i>
                              </button>
                           </td>

                        </tr>

                     <?php endforeach; ?>

                  </tbody>
               </table>
               <div class="shift-info">
                  能力数 <?= count($st->abilityList); ?>
               </div>
            </div>

         <?php endforeach; ?>

      </div>

   </div>

   <!-- 設定用モーダル -->
   <div class="modal fade" id="modal-input" tabindex="-1">
      <div class="modal-dialog">
         <div class="modal-content">
            <form class="form-staff-list" method="post" action="<?= site_url('staff/ability/setting') ?>">
               <input type="hidden" name="replace-data" id="replace-data">
               <div class="modal-header">
                  <h1 class="modal-title fs-5">能力の設定</h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div id="modal-flex">
                  <div id="ability">
                     <div class="modal-body">
                        選択したシフト能力の設定を行ってください。
                        <?= csrf_field() ?>
                        <input type="hidden" name="staff_no" value="<?= $row->staff_no; ?>">
                        <input type="hidden" name="mode" id="modal-input-mode">
                     </div>
                     <table class="table-in-modal table-input table-input-ability">
                        <tbody>
                           <tr>
                              <th>シフトタイプ</th>
                              <td>
                                 <span class="modal-label" id="modal-shift-type"></span>
                                 <input type="hidden" name="shift_type_cd" id="modal-shift-type-cd">
                              </td>
                           </tr>
                           <tr>
                              <th>能力名</th>
                              <td>
                                 <span class="modal-label" id="modal-ability"></span>
                                 <input type="hidden" name="ability_cd" id="modal-ability-cd">
                              </td>
                           </tr>
                           <tr>
                              <th>能力値</th>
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
                     <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">キャンセル</button>
                        <button type="" class="btn btn-primary" id="btn-submit"></button>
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
               <h1 class="modal-title fs-5">能力の削除</h1>
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
               下記の能力を削除しますか？
            </div>
            <table class="table-in-modal table-input table-delete-ability">
               <tbody>
                  <tr>
                     <th>シフトタイプ</th>
                     <td>
                        <span class="modal-label" id="delete-shift-type"></span>
                     </td>
                  </tr>
                  <tr>
                     <th>能力名</th>
                     <td>
                        <span class="modal-label" id="delete-ability"></span>
                     </td>
                  </tr>
                  <tr>
                     <th>能力値</th>
                     <td>
                        <span class="modal-label" id="delete-ability-pt"></span> PT
                     </td>
                  </tr>
                  <tr>
                     <th>優先順位</th>
                     <td>
                        <span class="modal-label" id="delete-priority"></span>
                     </td>
                  </tr>
                  <tr>
                     <th>割当比率</th>
                     <td>
                        <span class="modal-label" id="delete-assign-rate"></span> %
                     </td>
                  </tr>
                  <tr>
                     <th>希望割当回数</th>
                     <td>
                        <span class="modal-label" id="delete-min-assign-count"></span>
                     </td>
                  </tr>
               </tbody>
            </table>
            <div class="modal-footer justify-content-between">
               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">キャンセル</button>
               <form method="post" action="<?= site_url('staff/ability/delete'); ?>">
                  <?= csrf_field() ?>
                  <input type="hidden" name="staff_no" value="<?= $row->staff_no; ?>">
                  <input type="hidden" name="shift_type_cd" id="delete-shift-type-cd">
                  <input type="hidden" name="ability_cd" id="delete-ability-cd">
                  <button type="submit" class="btn btn-danger">削除</button>
               </form>
            </div>
         </div>
      </div>
   </div>

</article>


<script>
   //編集状況確認用フラグ
   let isNewRow = false;
   let isAssignRateEdited = false;
   let isMinAssignCountEdited = false;

   //スタッフNo
   const staffNo = <?= $row->staff_no ?>;

   //スタッフ名
   const staffName = '<?= $row->staff_name ?>';

   //追加・編集用モーダル
   const inputModal = document.getElementById('modal-input');

   //モーダル起動ボタン
   const openModalButtons = document.querySelectorAll('.btn-open-modal');

   // 登録用データ保存インプットタグ
   const replaceData = document.getElementById('replace-data');

   // 現在編集中のstaffNo
   let edittedStaffNo = null;

   // 現在のモーダル上のスタッフリスト
   // 現在選択中のスタッフ
   let staffList = [];
   let taregetItem = null;

   //ボタンへイベントを追加
   openModalButtons.forEach(function(target) {
      target.addEventListener('click', function() {
         //データをモーダルへ渡す
         inputModal.data = this.dataset;
         const modalFlex = document.getElementById('modal-flex');

         const staffList = document.getElementsByClassName('staff-list');

         if (staffList.length > 0) {
            Array.from(staffList).forEach((staff) => staff.remove());
         }

         //優先順
         if (inputModal.data.assignMethod == 0) {
            inputModal.children[0].classList.remove('modal-lg');
            modalFlex.classList.remove('modal-flex');
         }
         //割当比
         else {
            inputModal.children[0].classList.add('modal-lg');
            modalFlex.classList.add('modal-flex');

            //スタッフ一覧表示用のテーブルを作成
            const staffList = document.createElement('div');
            staffList.classList.add('staff-list');
            modalFlex.appendChild(staffList);

            const tableLabel = document.createElement('div');
            tableLabel.classList.add('table-label');
            tableLabel.textContent = "この能力に割り当てられたスタッフ一覧";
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
         const modal = new bootstrap.Modal(inputModal);
         modal.show();
      })
   });

   //モーダル起動時
   inputModal.addEventListener('show.bs.modal', function() {

      // 追加・編集ボタン
      const btnSubmit = document.getElementById('btn-submit');

      //シフトタイプ
      const shiftName = document.getElementById('modal-shift-type');
      shiftName.textContent = this.data.shiftName;

      //シフトタイプCD
      const shiftCd = document.getElementById('modal-shift-type-cd');
      shiftCd.value = this.data.shiftCd;

      //能力名
      const abilityName = document.getElementById('modal-ability');
      abilityName.textContent = this.data.abilityName;

      //能力CD
      const abilityCd = document.getElementById('modal-ability-cd');
      abilityCd.value = this.data.abilityCd;

      //能力値
      const abilityPt = document.getElementById('modal-ability-pt');
      const hiddenAbilityPt = document.getElementById('modal-ability-pt-hidden');
      abilityPt.value = this.data.abilityPt;
      hiddenAbilityPt.value = this.data.abilityPt;
      if (this.data.assignMethod == 0) {
         abilityPt.disabled = false;
         hiddenAbilityPt.disabled = false;
      } else {
         abilityPt.disabled = true;
         hiddenAbilityPt.disabled = false;
      }

      //優先順位
      const priority = document.getElementById('modal-priority');
      const hiddenPriority = document.getElementById('modal-priority-hidden');
      priority.value = this.data.priority;
      hiddenPriority.value = this.data.priority;
      if (this.data.assignMethod == 0) {
         priority.disabled = false;
         hiddenPriority.disabled = false;
      } else {
         priority.disabled = true;
         hiddenPriority.disabled = false;
      }

      //割当比率
      const assignRate = document.getElementById('modal-assign-rate');
      const hiddenAssignRate = document.getElementById('modal-assign-rate-hidden');
      assignRate.value = this.data.assignRate;
      if (isNaN(assignRate.value) || assignRate.value == '') {
         assignRate.value = 0;
      }
      hiddenAssignRate.value = this.data.assignRate;
      if (this.data.assignMethod == 0) {
         assignRate.disabled = true;
         hiddenAssignRate.disabled = false;
      } else {
         assignRate.disabled = false;
         hiddenAssignRate.disabled = false;
      }

      //希望割当回数
      const minAssignCount = document.getElementById('modal-min-assign-count');
      const hiddenMinAssignCount = document.getElementById('modal-min-assign-count-hidden');
      minAssignCount.value = this.data.minAssignCount;
      hiddenMinAssignCount.value = this.data.minAssignCount;
      if (this.data.assignMethod == 0) {
         minAssignCount.disabled = true;
         hiddenMinAssignCount.disabled = false;
      } else {
         minAssignCount.disabled = false;
         hiddenMinAssignCount.disabled = false;
      }

      //処理モード
      const mode = document.getElementById('modal-input-mode');
      mode.value = this.data.mode;

      <?php //能力値のバリデーション 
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

      if (this.data.mode == "edit") {
         btnSubmit.textContent = "編集";
         btnSubmit.classList.add('btn-success');
         btnSubmit.classList.remove('btn-primary');
      } else {
         btnSubmit.textContent = "追加";
         btnSubmit.classList.add('btn-primary');
         btnSubmit.classList.remove('btn-success');
         // 追加モードの場合には、常に編集中スタッフが固定される
         edittedStaffNo = staffNo;
      }


      <?php // 追加・編集ボタンのクリックイベントを追加 
      ?>
      btnSubmit.addEventListener('click', () => {
         if (this.data.mode = "edit") {
            replaceData.value = JSON.stringify(staffList);
         } else {
            replaceData.value = JSON.stringify(staffList);
         }
      });

      document.querySelector(".form-staff-list").addEventListener("submit", function() {
         if (btnSubmit.textContent == "追加" && staffList.find(x => x.staff_no === staffNo) == undefined) {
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
            shiftTypeCD: this.data.shiftCd,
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

                  // 編集モードの場合には、スタッフの割当比変更ボタンカラムを追加
                  if (mode.value == "edit") {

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
                     if (staff.staff_no == staffNo) {
                        btnStaffEdit.click();
                     }
                  } else {
                     let operationHeader = document.getElementsByClassName('staff-operation')[0];
                     operationHeader.style.display = "none";
                  }
               });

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
               //無効化していたボタンを復活
               assignRate.disabled = false;
               minAssignCount.disabled = false;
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

      //シフトタイプ
      const shiftName = document.getElementById('delete-shift-type');
      shiftName.textContent = this.data.shiftName;

      //シフトタイプCD
      const shiftCd = document.getElementById('delete-shift-type-cd');
      shiftCd.value = this.data.shiftCd;

      //能力名
      const abilityName = document.getElementById('delete-ability');
      abilityName.textContent = this.data.abilityName;

      //能力CD
      const abilityCd = document.getElementById('delete-ability-cd');
      abilityCd.value = this.data.abilityCd;

      //能力値
      const abilityPt = document.getElementById('delete-ability-pt');
      abilityPt.textContent = this.data.abilityPt;

      //優先順位
      const priority = document.getElementById('delete-priority');
      priority.textContent = this.data.priority;

      //割当比率
      const assignRate = document.getElementById('delete-assign-rate');
      assignRate.textContent = this.data.assignRate;

      //希望割当回数
      const minAssignCount = document.getElementById('delete-min-assign-count');
      minAssignCount.textContent = this.data.minAssignCount;
   })
</script>

<?php
$this->endSection();
