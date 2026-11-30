<?php

namespace App\Entities\Screen\ShiftDetail;

use App\Entities\BaseEntity;
use App\Entities\Data\MStaff;
use App\Entities\Data\MStaffRequest;
use App\Entities\Data\MStaffAbility;
use App\Entities\Data\TShiftResource;
use App\Entities\Data\TShiftStaff;
use DateTime;

class ShiftRequireStaff extends BaseEntity
{
   protected int $ability_cd;
   protected ?string $ability_name;
   protected ?string $ability_name_abbr;
   protected int $staff_no;
   protected string $staff_name;
   protected ?string $staff_name_abbr;
   protected int $ability_pt;
   protected int $priority;
   protected array $resultList = [];

   protected DateTime $lastDay;

   /**
    * コンストラクタ
    *
    * @param DateTime $to 期間最終日（末日）
    */
   public function __construct(DateTime $to)
   {
      //空のリソースを作成する
      for ($i = 1; $i <= $to->format('j'); $i++) {
         $res = new ShiftStaffResult();
         $this->resultList[$i] = $res;
      }

      $this->lastDay = $to;
   }

   /**
    * 勤務実績をセット
    *
    * @param TShiftResource $data
    * @return void
    */
   public function setResultResource(TShiftResource $data): void
   {
      $day = $data->getTargetDay();
      if (array_key_exists($day, $this->resultList)) {
         $this->resultList[$day]->isWork = true;
      }
   }

   /**
    * スタッフ希望休をセット
    *
    * @param array<MStaffRequest> $data
    * @return void
    */
   public function setStaffRequest(array $data): void
   {
      foreach ($data as $v) {
         $day = $v->getRequestDateFormat('j');
         if (array_key_exists($day, $this->resultList)) {
            $this->resultList[$day]->isRequestHoliday = true;
         }
      }
   }

   /**
    * スタッフマスタをセット
    *
    * @param array $data
    * @return void
    */
   public function setStaffMaster(array $data): void
   {
      foreach ($data as $v) {
         // スタッフの略称をセット
         $this->staff_name_abbr = $v->staff_name_abbr;

         if (is_null($v->week_holiday)) {
            return;
         }

         //固定休曜日を抽出
         $dayoff = explode(',', $v->week_holiday);

         if (!$dayoff) {
            return;
         }

         $year = $this->lastDay->format('Y');
         $month = $this->lastDay->format('m');
         foreach (array_keys($this->resultList) as $day) {
            $date = new DateTime();
            $date->setDate($year, $month, $day);
            //曜日
            $w = $date->format('w');
            if (in_array($w, $dayoff)) {
               $this->resultList[$day]->isWeekHoliday = true;
            }
         }
      }
   }

   /**
    * 削除を考慮したシフトタイプ名を取得する
    *
    * @return string
    */
   public function getAbilityName(): string
   {
      return $this->ability_name ? $this->ability_name : '（削除された能力）';
   }

   /**
    * 削除を考慮したシフトタイプ略称を取得する
    *
    * @return string
    */
   public function getAbilityNameAbbr(): string
   {
      if (!$this->ability_name) {
         return '（削除された能力）';
      } else if ($this->ability_name_abbr === null || trim($this->ability_name_abbr) === '') {
         return '（略称未設定）';
      }

      return $this->ability_name_abbr;
   }

   /**
    * 削除を考慮したスタッフ略称を取得する
    *
    * @return string
    */
   public function getStaffNameAbbr(): string
   {
      // 空白にすると行のパディングが小さくなってしまうので明示的に文字を入れる
      if ($this->staff_name_abbr === null || trim($this->staff_name_abbr) === '') {
         return '(スタッフ略称未設定)';
      }

      return $this->staff_name_abbr;
   }
}
