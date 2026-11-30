<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$row = $page['row'];

$monthlyList = $page['monthlyList'];

$closeYearList = $page['closeYearList'];

$holidayList = $page['holidayList'];

$holidayDeclineList = $page['holidayDeclineList'];

?>

<article id="staff-holiday">

   <div class="pb-3">
      <ul class="nav nav-tabs">
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/detail/' . $row->staff_no) ?>">詳細</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/edit/' . $row->staff_no) ?>">スタッフ編集</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/ability/' . $row->staff_no) ?>">能力設定</a>
         </li>
         <li class="nav-item">
            <a class="nav-link active" href="<?= site_url('staff/holiday/' . $row->staff_no) ?>">希望休設定</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/shift/' . $row->staff_no) ?>">担当シフト設定</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" href="<?= site_url('staff/affinity/' . $row->staff_no) ?>">相性設定</a>
         </li>
      </ul>
   </div>

   <div class="row">
      <div class="col-3 col-xl-3">

         <h2 class="block-title">希望休を設定してください</h2>
         <div class="card mb-3">
            <div class="card-body">
               <form method="post" action="<?= site_url('staff/holiday/add'); ?>">
                  <input type="hidden" name="staff_no" value="<?= $row->staff_no; ?>">
                  <?= csrf_field() ?>
                  <div class="input-group mb-3">
                     <span class="input-group-text">希望休</span>
                     <input type="text" name="request_date" class="form-control js-date-picker">
                  </div>
                  <button type="submit" class="btn btn-primary">登録</button>
               </form>
            </div>
         </div>

         <div class="card mb-3">
            <div class="card-body">
               <p>または曜日ごとに一括登録出来ます</p>
               <form method="post" action="<?= site_url('staff/holiday/add/week'); ?>">
                  <input type="hidden" name="staff_no" value="<?= $row->staff_no; ?>">
                  <?= csrf_field() ?>
                  <div class="input-group mb-3">
                     <select class="form-select select-week" name="target_week">

                        <?php foreach ($view->getEnumWeek() as $k => $v): ?>

                           <option value="<?= $k; ?>"><?= $v; ?></option>

                        <?php endforeach; ?>

                     </select>
                     <span class="input-group-text">曜日</span>
                     <select class="form-select select-to" name="target_to">

                        <?php foreach ($monthlyList as $k => $v) : ?>

                           <option value="<?= $k; ?>"><?= $v; ?></option>

                        <?php endforeach; ?>

                     </select>

                  </div>

                  <button type="submit" class="btn btn-primary">一括登録</button>
               </form>
            </div>
         </div>

      </div>

      <div class="col-3 col-xl-3">

         <h2 class="block-title">今月以降の設定された希望休</h2>

         <?php if ($holidayList) : ?>

            <div class="card card-staff-holiday">
               <ul class="list-in-card">

                  <?php foreach ($holidayList as $h):  ?>

                     <li class="li-holiday">
                        <div class="date">
                           <?= $h->getRequestDateFormat('Y年m月d日'); ?>
                           <span class="week"><?= $h->getRequestDateWeekName(); ?></span>
                        </div>
                        <div>
                           <button
                              class="btn btn-danger btn-sm btn-delete-modal-open"
                              data-delete-date="<?= $h->request_date; ?>"
                              data-delete-date-label="<?= $h->getRequestDateFormat('Y年m月d日'); ?>">
                              <i class="bi bi-trash3-fill"></i>
                           </button>
                        </div>
                     </li>

                  <?php endforeach; ?>

               </ul>
            </div>

         <?php else: ?>

            <div class="alert alert-warning">
               今月以降の希望休はまだ登録されていません。
            </div>

         <?php endif; ?>

      </div>


      <div class="col-3 col-xl-3">

         <h2 class="block-title">希望休の登録を不要とする月を設定出来ます</h2>
         <div class="card mb-3">
            <div class="card-body">
               <form method="post" action="<?= site_url('staff/holiday/decline'); ?>">
                  <input type="hidden" name="staff_no" value="<?= $row->staff_no; ?>">
                  <?= csrf_field() ?>
                  <div class="input-group mb-3">
                     <select class="form-select" name="decline_ym">

                        <?php foreach ($closeYearList as $k => $v): ?>

                           <option value="<?= $k; ?>"><?= $v; ?></option>

                        <?php endforeach; ?>

                     </select>

                  </div>

                  <button type="submit" class="btn btn-primary">登録</button>
               </form>
            </div>
         </div>

      </div>

      <div class="col-3 col-xl-3">

         <h2 class="block-title">今月以降で希望休を登録不要とされた月</h2>

         <?php if ($holidayDeclineList) : ?>

            <div class="card card-staff-holiday">
               <ul class="list-in-card">

                  <?php foreach ($holidayDeclineList as $h):  ?>

                     <li class="li-holiday">
                        <div class="date">
                           <?= $h->getRequestDeclineYmFormat("Y年m月"); ?>
                        </div>
                        <div>
                           <button
                              class="btn btn-danger btn-sm btn-delete-decline-modal-open"
                              data-delete-ym="<?= $h->decline_ym; ?>"
                              data-delete-ym-label="<?= $h->getRequestDeclineYmFormat("Y年m月"); ?>">
                              <i class="bi bi-trash3-fill"></i>
                           </button>
                        </div>
                     </li>

                  <?php endforeach; ?>

               </ul>
            </div>

         <?php else: ?>

            <div class="alert alert-warning">
               今月以降で希望休を登録不要とされた年月はまだ登録されていません。
            </div>

         <?php endif; ?>

      </div>

   </div>

   <!-- 削除モーダル -->
   <div class="modal fade" id="modal-delete" tabindex="-1">
      <div class="modal-dialog">
         <div class="modal-content">
            <div class="modal-header">
               <h1 class="modal-title fs-5">希望休の削除</h1>
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
               <strong id="delete-date-label"></strong>の希望休を削除しますか？
            </div>
            <div class="modal-footer justify-content-between">
               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">キャンセル</button>
               <form method="post" action="<?= site_url('staff/holiday/delete'); ?>">
                  <?= csrf_field() ?>
                  <input type="hidden" name="staff_no" value="<?= $row->staff_no; ?>">
                  <input type="hidden" name="delete_date" id="delete-date">
                  <button type="submit" class="btn btn-danger">削除</button>
               </form>
            </div>
         </div>
      </div>
   </div>

   <!-- 削除モーダル -->
   <div class="modal fade" id="modal-delete-decline" tabindex="-1">
      <div class="modal-dialog">
         <div class="modal-content">
            <div class="modal-header">
               <h1 class="modal-title fs-5">希望休を登録不要とされた年月の削除</h1>
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
               <strong id="delete-ym-label"></strong>の登録不要とされた年月を削除しますか？
            </div>
            <div class="modal-footer justify-content-between">
               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">キャンセル</button>
               <form method="post" action="<?= site_url('staff/holiday/deleteDecline'); ?>">
                  <?= csrf_field() ?>
                  <input type="hidden" name="staff_no" value="<?= $row->staff_no; ?>">
                  <input type="hidden" name="delete_ym" id="delete-ym">
                  <button type="submit" class="btn btn-danger">削除</button>
               </form>
            </div>
         </div>
      </div>
   </div>

</article>

<script>
   //削除モーダル
   const modalDelete = document.getElementById('modal-delete');
   const modalDeleteDecline = document.getElementById('modal-delete-decline');

   //モーダル起動イベント追加
   const btnDeleteModalOpen = document.querySelectorAll('.btn-delete-modal-open');
   btnDeleteModalOpen.forEach((target) => {
      target.addEventListener('click', function() {
         modalDelete.data = this.dataset;
         const bsModal = new bootstrap.Modal(modalDelete);
         bsModal.show();
      });
   });

   //モーダル起動時の処理
   modalDelete.addEventListener('show.bs.modal', function() {
      console.log(this.data);

      const deleteDate = document.getElementById('delete-date');
      deleteDate.value = this.data.deleteDate;

      const deleteDatelabel = document.getElementById('delete-date-label');
      deleteDatelabel.textContent = this.data.deleteDateLabel;
   });


   //モーダル起動イベント追加
   const btnDeleteDeclineModalOpen = document.querySelectorAll('.btn-delete-decline-modal-open');
   btnDeleteDeclineModalOpen.forEach((target) => {
      target.addEventListener('click', function() {
         modalDeleteDecline.data = this.dataset;
         const bsModal = new bootstrap.Modal(modalDeleteDecline);
         bsModal.show();
      });
   });

   //モーダル起動時の処理
   modalDeleteDecline.addEventListener('show.bs.modal', function() {
      console.log(this.data);

      const deleteYm = document.getElementById('delete-ym');
      deleteYm.value = this.data.deleteYm;

      const deleteYmlabel = document.getElementById('delete-ym-label');
      deleteYmlabel.textContent = this.data.deleteYmLabel;
   });
</script>

<?php
$this->endSection();
