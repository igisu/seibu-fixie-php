<?php

namespace App\Entities\Data;

use App\Entities\BaseMasterEntity;
use DateTime;

/**
 * スタッフ希望休
 * m_staff_request
 */
class MStaffRequestStatus extends BaseMasterEntity
{
   protected int $staff_no;
   protected string $decline_ym;

   /**
    * フォーマットされた希望無年月を取得する
    *
    * @param string|null $format
    * @return string
    */
   public function getRequestDeclineYmFormat(string $format = null): ?string
   {
      //パラメータの精査
      if (
         is_numeric($this->decline_ym)
         || strlen($this->decline_ym) == 6
         || uCheckDate(substr($this->decline_ym, 0, 4) . '-' . substr($this->decline_ym, 4, 2) . '-01')
      ) {
         $requestDate = uGetDateForYmString($this->decline_ym);

         return $requestDate->format($format);
      } else {
         return '';
      }
   }
}
