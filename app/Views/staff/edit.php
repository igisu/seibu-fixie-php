<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$row = $page['row'];

//エラー
$errors = $page['errors'];

//飛び石回避の選択肢
$avoidStepstone = $page['avoidStepstone'];

//権限の選択肢
$authLevel = $page['authLevel'];

//1日2回勤務の選択肢
$twiceWork = $page['twiceWork'];

// 週基準勤務時間
$weeklyWorkTime = $row->weekly_standard_working_time;

// nullの場合は未入力
$hour = '';
$decimal = '';

if ($weeklyWorkTime !== null && $weeklyWorkTime !== '') {
   $parts = explode('.', (string)$weeklyWorkTime);

   $hour = $parts[0];
   $decimal = substr(str_pad($parts[1] ?? '0', 1, '0'), 0, 1);
}

?>

<article id="staff-edit">

   <div class="pb-3">
      <ul class="nav nav-tabs">
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/detail/' . $row->staff_no) ?>">詳細</a>
         </li>
         <li class="nav-item">
            <a class="nav-link active" href="<?= site_url('staff/edit/' . $row->staff_no) ?>">スタッフ編集</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/ability/' . $row->staff_no) ?>">業務設定</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/holiday/' . $row->staff_no) ?>">希望休設定</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/shift/' . $row->staff_no) ?>">業務grp設定</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/affinity/' . $row->staff_no) ?>">相性設定</a>
         </li>
      </ul>
   </div>

   <p>編集するスタッフの情報を入力してください。</p>

   <form method="post">

      <div class="mb-3">
         <h2 class="block-title">基本情報</h2>
         <table class="table-v table-input">
            <tbody>
               <tr>
                  <th class="require">スタッフ名</th>
                  <td>
                     <input
                        type="text"
                        name="staff_name"
                        maxlength="35"
                        class="form-control form-control-sm"
                        value="<?= $row->staff_name; ?>">

                     <?= ($errors->staff_name) ? '<span class="input-error">' . $errors->staff_name . '</span>' : ''; ?>
                  </td>
               </tr>
               <tr>
                  <th>スタッフ略称（印刷用）</th>
                  <td>
                     <input
                        type="text"
                        name="staff_name_abbr"
                        maxlength="25"
                        class="form-control form-control-sm"
                        value="<?= $row->staff_name_abbr; ?>">

                     <?= ($errors->staff_name_abbr) ? '<span class="input-error">' . $errors->staff_name_abbr . '</span>' : ''; ?>
                  </td>
               </tr>
               <tr>
               <tr>
                  <th>勤怠スタッフ番号</th>
                  <td>
                     <input
                        type="text"
                        name="attendance_staff_no"
                        maxlength="10"
                        class="form-control form-control-sm"
                        value="<?= $row->attendance_staff_no; ?>">

                     <?= ($errors->attendance_staff_no) ? '<span class="input-error">' . $errors->attendance_staff_no . '</span>' : ''; ?>
                  </td>
               </tr>
               <tr>
                  <th>固定休曜日</th>
                  <td>

                     <?php foreach ($view->getEnumWeek() as $k => $v) : ?>

                        <div class="form-check form-check-inline">
                           <input type="checkbox" name="week_holiday[]" id="week-holidary-<?= $k; ?>" class="form-check-input" value="<?= $k; ?>" <?php if (in_array($k, $row->getWeekHolidayArray())) echo 'checked'; ?>>
                           <label class="form-check-label" for="week-holidary-<?= $k; ?>"><?= $v; ?></label>
                        </div>

                     <?Php endforeach; ?>

                     <?= ($errors->week_holiday) ? '<span class="input-error">' . $errors->week_holiday . '</span>' : ''; ?>
                  </td>
               </tr>
               <tr>
                  <th>週勤務日数</th>
                  <td>
                     <div class="d-flex gap-3 align-items-center">
                        <div class="input-group input-group-sm w-auto">
                           <input
                              type="text"
                              name="week_workday"
                              class="form-control js-number-only"
                              maxlength="1"
                              value="<?= $row->week_workday; ?>">
                           <span class="input-group-text">日</span>
                        </div>
                        <a href="#"
                           data-bs-toggle="tooltip"
                           data-bs-placement="right"
                           data-bs-title="固定休曜日を設定されていない場合のみ有効">
                           <i class="bi bi-exclamation-diamond-fill text-success"></i>
                        </a>
                     </div>

                     <?= ($errors->week_workday) ? '<span class="input-error">' . $errors->week_workday . '</span>' : ''; ?>
                  </td>
               </tr>

               <tr>
                  <th class="require">飛び石休日</th>
                  <td>

                     <div class="d-flex gap-3 align-items-center">
                        <div>
                           <?php foreach ($avoidStepstone as $k => $v) : ?>

                              <div class="form-check form-check-inline">
                                 <input
                                    type="radio"
                                    name="avoid_stepstone_flg"
                                    id="input-nostep-<?= $k; ?>"
                                    class="form-check-input"
                                    value="<?= $k; ?>"
                                    <?php if ($k == $row->avoid_stepstone_flg) echo 'checked'; ?>>
                                 <label class="form-check-label" for="input-nostep-<?= $k; ?>"><?= $v; ?></label>
                              </div>

                           <?Php endforeach; ?>
                        </div>
                        <a href="#"
                           data-bs-toggle="tooltip"
                           data-bs-placement="right"
                           data-bs-title="固定休曜日を設定されていない場合のみ有効">
                           <i class="bi bi-exclamation-diamond-fill text-success"></i>
                        </a>
                     </div>

                     <?= ($errors->avoid_stepstone_flg) ? '<span class="input-error">' . $errors->avoid_stepstone_flg . '</span>' : ''; ?>

                  </td>
               </tr>
               <tr>
                  <th class="require">1日の担当業務数</th>
                  <td>

                     <?php foreach ($twiceWork as $k => $v) : ?>

                        <div class="form-check form-check-inline">
                           <input
                              type="radio"
                              name="twice_work_flg"
                              id="twice-work-<?= $k; ?>"
                              class="form-check-input"
                              value="<?= $k; ?>"
                              <?php if ($k == $row->twice_work_flg) echo 'checked'; ?>>
                           <label class="form-check-label" for="twice-work-<?= $k; ?>"><?= $v; ?></label>
                        </div>

                     <?Php endforeach; ?>

                     <?= ($errors->twice_work_flg) ? '<span class="input-error">' . $errors->twice_work_flg . '</span>' : ''; ?>

                  </td>
               </tr>
               <tr>
               <tr>
                  <th>週基準勤務時間</th>
                  <td>
                     <div class="d-flex align-items-center gap-2">

                        <input
                           type="number"
                           id="weekly-worktime-hour"
                           class="form-control form-control-sm text-center"
                           min="0"
                           max="167"
                           step="1"
                           value="<?= esc($hour); ?>"
                           style="width: 80px;">

                        <span>.</span>

                        <select
                           id="weekly-worktime-decimal"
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
                           id="weekly-standard-working-time"
                           name="weekly_standard_working_time"
                           value="<?= esc($weeklyWorkTime ?? ''); ?>">

                     </div>

                     <?= ($errors->weekly_standard_working_time)
                        ? '<span class="input-error">' . $errors->weekly_standard_working_time . '</span>'
                        : ''; ?>
                  </td>
               </tr>
               </tr>
               <tr>
                  <th class="require">権限</th>
                  <td>

                     <?php foreach ($authLevel as $k => $v) : ?>

                        <div class="form-check form-check-inline">
                           <input
                              type="radio"
                              name="auth_level"
                              id="auth-level-<?= $k; ?>"
                              class="form-check-input"
                              value="<?= $k; ?>"
                              <?php if ($k == $row->auth_level) echo 'checked'; ?>>
                           <label class="form-check-label" for="auth-level-<?= $k; ?>"><?= $v; ?></label>
                        </div>

                     <?Php endforeach; ?>

                     <?= ($errors->auth_level) ? '<span class="input-error">' . $errors->auth_level . '</span>' : ''; ?>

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
         </table>
      </div>

      <div class="mb-3">
         <h2 class="block-title with-note">
            ログイン情報
            <span class="note">管理者権限、かつログインIDとパスワードを設定すると、ログインが可能となります。</span>
         </h2>
         <table class="table-v table-input">
            <tbody>

               <tr>
                  <th>ログインID</th>
                  <td>
                     <input
                        type="text"
                        name="login_id"
                        maxlength="20"
                        class="form-control form-control-sm"
                        value="<?= $row->login_id; ?>">


                     <?= ($errors->login_id) ? '<span class="input-error">' . $errors->login_id . '</span>' : ''; ?>
                  </td>
               </tr>
               <tr>
                  <th>パスワード</th>
                  <td>
                     <input
                        type="text"
                        name="login_pw"
                        maxlength="20"
                        class="form-control form-control-sm"
                        value="<?= $row->login_pw; ?>">

                     <?= ($errors->login_pw) ? '<span class="input-error">' . $errors->login_pw . '</span>' : ''; ?>
                  </td>
               </tr>
            </tbody>
         </table>
      </div>

      <div class="text-end">
         <button type="submit" class="btn btn-success">更新</button>
      </div>

      <?= csrf_field() ?>

   </form>

</article>
<script>
   const hour = document.getElementById('weekly-worktime-hour');
   const decimal = document.getElementById('weekly-worktime-decimal');
   const hidden = document.getElementById('weekly-standard-working-time');

   function updateWeeklyWorkTime() {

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

   hour.addEventListener('input', updateWeeklyWorkTime);
   decimal.addEventListener('change', updateWeeklyWorkTime);

   // 初期値も反映
   updateWeeklyWorkTime();
</script>
<?php
$this->endSection();
