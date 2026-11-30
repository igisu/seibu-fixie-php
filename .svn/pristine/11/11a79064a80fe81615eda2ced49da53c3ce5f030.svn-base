<?php

namespace App\Entities\Data;

use App\Entities\BaseMasterEntity;

/**
 * スタッフ承認待希望休
 * m_staff_request_provisional
 */
class MStaffRequestProvisional extends BaseMasterEntity
{
   protected int $staff_no;
   protected string $request_ym;
   protected string $request_date;
   protected int $request_status_cd;
   protected ?string $request_proc_date;

   /**
    * フォーマットされた希望日を取得する
    *
    * @param string|null $format
    * @return string
    */
   public function getRequestDateFormat(string $format = null): ?string
   {
      return $this->_formatDateTime($this->request_date, $format);
   }

   /**
    * 希望休のステータスを取得する
    *
    * @return void 1で申請中, 2でフロントで削除済み
    */
   public function getRequestStatus()
   {
      return $this->request_status_cd;
   }
}
