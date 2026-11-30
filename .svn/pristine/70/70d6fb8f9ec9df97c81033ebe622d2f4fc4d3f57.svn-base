<?php

namespace App\Entities\Screen;

use App\Entities\BaseEntity;
use App\Entities\Data\MStaffRequest;
use App\Entities\Data\MStaffRequestProvisional;
use App\Entities\Screen\StaffRequestResult;
use DateTime;

class StaffRequest extends BaseEntity
{
   protected int $staff_no;
   protected string $staff_name;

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
    * 希望休をセットする
    *
    * @param MStaffRequestProvisional $data
    * @return void
    */
   public function setStaffRequestProv(MStaffRequestProvisional $data): void
   {
      $day = $data->getRequestDateFormat('j');
      if (array_key_exists($day, $this->requestList)) {

         if ($data->getRequestStatus() == 1) {
            $this->requestList[$day]->isRequested = true;
         } else if ($data->getRequestStatus() == 2) {
            $this->requestList[$day]->isRequested = false;
         }
      }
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
      if (array_key_exists($day, $this->requestList)) {
         $this->requestList[$day]->isRequested = true;
      }
   }
}
