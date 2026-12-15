<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

//入力値
$row = $page['inputed'];

//エラー
$errors = $page['errors'];

// 予定勤務時間
$plannedWorkTime = $row->planned_working_time;

// nullの場合は未入力
$hour = '';
$decimal = '';

if ($plannedWorkTime !== null && $plannedWorkTime !== '') {
   $parts = explode('.', (string)$plannedWorkTime);

   $hour = $parts[0];
   $decimal = substr(str_pad($parts[1] ?? '0', 1, '0'), 0, 1);
}

?>

<article id="shifttype-add">

   <p>登録する業務グループの情報を入力してください。</p>

   <form method="post">

      <div class="mb-3">
         <h2 class="block-title">基本情報</h2>
         <table class="table-v table-input">
            <tbody>
               <tr>
                  <th class="require">業務グループ名</th>
                  <td>
                     <input
                        type="text"
                        name="shift_type_name"
                        maxlength="25"
                        class="form-control form-control-sm"
                        value="<?= $row->shift_type_name; ?>">

                     <?= ($errors->shift_type_name) ? '<span class="input-error">' . $errors->shift_type_name . '</span>' : ''; ?>
                  </td>
               </tr>
               <tr>
                  <th>モード</th>
                  <td>

                     <div class="d-flex gap-3 align-items-center">
                        <div>
                           <?php foreach ($row->getModeList() as $lk => $lv): ?>

                              <div class="form-check form-check-inline">
                                 <input
                                    name="multi_flg"
                                    class="form-check-input"
                                    type="radio"
                                    id="input-mode-<?= $lk; ?>"
                                    value="<?= $lk; ?>"
                                    <?= ($row->multi_flg == $lk) ? 'checked' : ''  ?>>
                                 <label
                                    class="form-check-label"
                                    for="input-mode-<?= $lk; ?>"><?= $lv; ?></label>
                              </div>

                           <?php endforeach; ?>
                        </div>

                        <a href="#"
                           data-bs-toggle="tooltip"
                           data-bs-placement="right"
                           data-bs-title="マルチモードでは、1人のスタッフが1つのシフト表で複数の業務を担当可能">
                           <i class="bi bi-exclamation-diamond-fill text-success"></i>
                        </a>
                     </div>

                     <?= ($errors->multi_flg) ? '<span class="input-error">' . $errors->multi_flg . '</span>' : ''; ?>

                  </td>
               </tr>
               <tr>
                  <th>割当方法</th>
                  <td>

                     <div class="d-flex gap-3 align-items-center">
                        <div>
                           <?php foreach ($row->getAssignMethodList() as $lk => $lv): ?>

                              <div class="form-check form-check-inline">
                                 <input
                                    name="assign_method"
                                    class="form-check-input"
                                    type="radio"
                                    id="input-mode-<?= $lk; ?>"
                                    value="<?= $lk; ?>"
                                    <?= ($row->assign_method == $lk) ? 'checked' : ''  ?>>
                                 <label
                                    class="form-check-label"
                                    for="input-mode-<?= $lk; ?>"><?= $lv; ?></label>
                              </div>

                           <?php endforeach; ?>
                        </div>
                     </div>

                     <?= ($errors->assign_method) ? '<span class="input-error">' . $errors->assign_method . '</span>' : ''; ?>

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
                           value="<?= esc($hour); ?>"
                           style="width: 80px;">

                        <span>.</span>

                        <select
                           id="planned-worktime-decimal"
                           class="form-select form-select-sm"
                           style="width: 70px;">

                           <option value="">
                           </option>

                           <?php for ($i = 0; $i <= 5; $i++): ?>
                              <option
                                 value="<?= $i; ?>"
                                 <?= (string)$i === $decimal ? 'selected' : ''; ?>>
                                 <?= $i; ?>
                              </option>
                           <?php endfor; ?>

                        </select>

                        <span>時間</span>

                        <input
                           type="hidden"
                           id="planned-working-time"
                           name="planned_working_time"
                           value="<?= esc($plannedWorkTime ?? ''); ?>">

                     </div>

                     <?= ($errors->planned_working_time)
                        ? '<span class="input-error">' . $errors->planned_working_time . '</span>'
                        : ''; ?>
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
                        value="<?= $row->sort; ?>">

                     <?= ($errors->sort) ? '<span class="input-error">' . $errors->sort . '</span>' : ''; ?>
                  </td>
               </tr>
            </tbody>
         </table>
      </div>

      <div class="d-flex justify-content-between">
         <a href="<?= site_url('shifttype'); ?>" class="btn btn-outline-secondary">キャンセル</a>
         <button type="submit" class="btn btn-primary">登録</button>
      </div>

      <?= csrf_field() ?>

   </form>

</article>

<script>
   const hour = document.getElementById('planned-worktime-hour');
   const decimal = document.getElementById('planned-worktime-decimal');
   const hidden = document.getElementById('planned-working-time');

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
   updateWeeklyWorkTime();
</script>

<?php
$this->endSection();
