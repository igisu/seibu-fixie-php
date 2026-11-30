<?php

namespace App\Entities\Screen;

use App\Entities\BaseEntity;
use App\Entities\Data\MStaffRequest;
use App\Entities\Screen\StaffRequestResult;
use DateTime;

class StaffRequestList extends BaseEntity
{
   protected int $staff_no;
   protected string $staff_name;
   protected int $is_declined;
   protected bool $is_requested = false;

   protected array $requestList = [];

   protected DateTime $lastDay;


   public function __construct(DateTime $to)
   {
      //空のリソースを作成する
      for ($i = 1; $i <= $to->format('j'); $i++) {
         $req = new StaffRequestResult();
         $this->requestList[$i] = $req;
      }

      $this->lastDay = $to;
   }

   /**
    * スタッフ設定側で設定された希望休を詰めていく
    *
    * @param MStaffRequest $data
    * @return void
    */
   public function setStaffRequest(MStaffRequest $data): void
   {
      $day = $data->getRequestDateFormat('j');
      $this->requestList[$day]->isRequested = false;
      if (array_key_exists($day, $this->requestList)) {
         $this->requestList[$day]->isRequested = true;

         // 一件でも希望休があれば、希望休登録済みスタッフとして扱う
         $this->is_requested = true;
      }
   }
}
