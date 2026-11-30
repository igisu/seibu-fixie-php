<?php

namespace App\Models;

use App\Entities\Api\ApiCalendar;
use App\Entities\Data\MStaff;
use App\Entities\Screen\StaffRequestProv;
use App\Entities\Data\MStaffRequest;
use App\Models\Data\MStaffRequestModel;
use App\Models\Data\MStaffRequestProvModel;
use App\Models\Data\MStaffModel;
use App\Models\Data\MHolidayModel;

use DateTime;

class StaffRequestModel extends BaseModel
{

   /**
    * ログインユーザー
    *
    * @var MStaff
    */
   private MStaff $loginStaff;


   /**
    * 対象月初日
    *
    * @var DateTime
    */
   private DateTime $firstDay;

   /**
    * 対象月末日
    *
    * @var DateTime
    */
   private DateTime $lastDay;

   /**
    * スタッフの希望休リスト
    *
    * @var array
    */
   private array $mRequestList;

   /**
    * コンストラクタ
    *
    * @param MStaff $loginStaff ログイン者
    */
   public function __construct(MStaff $loginStaff)
   {
      parent::__construct();

      //ログインユーザー情報を受取
      $this->loginStaff = $loginStaff;

      //履歴用モデル
      $this->historyModel = new HistoryModel($loginStaff);
   }

   public function setRequestRange(DateTime $from, DateTime $to): void
   {
      $this->firstDay = $from;
      $this->lastDay = $to;
   }

   public function getCalendar()
   {
      // 祝日取得
      $mHolidayModel = new MHolidayModel();
      $mHoliday = $mHolidayModel->list([
         'holiday >=' => $this->firstDay->format('Y-m-d'),
         'holiday <=' => $this->lastDay->format('Y-m-d')
      ]);

      $holidays = [];

      foreach ($mHoliday as $v) {
         $holidays[] = $v->holiday;
      }

      $result = [];

      for ($day = 1; $day <= $this->lastDay->format('j'); $day++) {

         // 一旦Entityへ
         $sCalendar = new ApiCalendar($this->firstDay->format('Y'), $this->firstDay->format('m'), $day);

         // 対象日が祝日かどうか
         $isHoliday = in_array($sCalendar->getTargetDateFormat('Y-m-d'), $holidays);

         // 曜日タイプをセット
         $sCalendar->setWeekType($isHoliday);

         $result[] = $sCalendar;
      }

      return $result;
   }

   public function setRequest()
   {
      $mStaffRequestProvModel = new MStaffRequestProvModel();
      $mRequestProv = $mStaffRequestProvModel->list([
         'request_date >=' => $this->firstDay->format('Y-m-d'),
         'request_date <=' => $this->lastDay->format('Y-m-d'),
      ]);

      $this->mRequestList = $mRequestProv;
   }

   /**
    * provisionalな状態になっている希望休リストを作成(画面表示で使用)
    *
    * @param string $requestYm 対象年月
    * @return array
    */
   public function getProvRequestList(): array
   {
      $result = [];

      if (!$this->mRequestList) {
         return [];
      }

      $mRequestProv = $this->mRequestList;

      //希望休を申請しているスタッフの情報を取得する
      $sql = '';

      $sql .= ' SELECT ';
      $sql .= '    MS.staff_no, ';
      $sql .= '    MS.staff_name ';
      $sql .= ' FROM ';
      $sql .= '    m_staff AS MS ';
      $sql .= '    INNER JOIN ';
      $sql .= '    ( ';
      $sql .= '      SELECT ';
      $sql .= '        staff_no ';
      $sql .= '      FROM ';
      $sql .= '        m_staff_request_provisional ';
      $sql .= '      WHERE ';
      $sql .= '         request_date >= ' . $this->db->escape($this->firstDay->format('Y-m-d')) . ' ';
      $sql .= '         AND request_date <= ' . $this->db->escape($this->lastDay->format('Y-m-d')) . ' ';
      $sql .= '      GROUP BY ';
      $sql .= '         staff_no ';
      $sql .= '     ) AS MSRP ON MSRP.staff_no = MS.staff_no ';
      $sql .= ' ORDER BY ';
      $sql .= '    MS.sort ASC, ';
      $sql .= '    MS.staff_no ASC ';

      $query = $this->db->query($sql);

      foreach ($query->getResult() as $v) {
         $staffRequest = new StaffRequestProv($this->lastDay);
         $staffRequest->fill($v);
         $result[$v->staff_no] = $staffRequest;
      }

      //一番上で取ってきた希望休情報をもとに、
      //キーが存在したものに関して希望休データを詰めていく。
      foreach ($mRequestProv as $v) {
         if (array_key_exists($v->staff_no, $result)) {
            $result[$v->staff_no]->setStaffRequest($v);
         }
      }

      return $result;
   }


   /**
    * すでに実行されたことがあるかを確認
    *
    * @param array<MStaffRequestProvisional> $mRequestProv
    * @return string|null すでに確定実行したことがあり、その後で申請希望休が増えたことが確認された場合、最後の実行日時を、
    *                     そうでない場合はnullを返す。ただし、取り消されていないところだけをとる。
    */
   public function getIsNewRequest()
   {
      if (!$this->mRequestList) {
         return;
      }

      $mRequestProv = $this->mRequestList;

      //リクエストの中で、フロントで取り消されていないものだけを抽出
      $filteredStatus = array_filter($mRequestProv, function ($mRequestProv) {
         return $mRequestProv->request_status_cd === 1;
      });

      //proc_dateカラムを配列にして抽出
      $procDate = array_map(fn($filteredStatus) => $filteredStatus->request_proc_date, $filteredStatus);

      //全部がnullであるわけではなく、かつ一つでもnullがあるとき
      if (
         (count(array_filter($procDate, fn($v) => $v === null)) > 0)
         && (count(array_filter($procDate, fn($v) => $v === null)) < count($procDate))
      ) {

         //最終実行日時を取得
         $lastConfirmation = new Datetime(max($procDate));

         return $lastConfirmation->format('Y年n月j日');
      }
   }

   public function getIsAlreadyConfirmed()
   {

      if (!$this->mRequestList) {
         return;
      }

      $mRequestProv = $this->mRequestList;

      //proc_dateカラムを配列にして抽出
      $procDate = array_map(fn($mRequestProv) => $mRequestProv->request_proc_date, $mRequestProv);

      if (
         (count(array_filter($procDate, fn($v) => $v != null)) > 0)
      ) {

         //最終実行日時を取得
         $lastConfirmation = new Datetime(max($procDate));

         return $lastConfirmation->format('Y年n月j日');
      }
   }

   /**
    * 希望休の受付を実行するか判定
    *
    * @return boolean
    */
   public function isConfirm(): bool
   {
      //過去の年月は処理できなくする
      $now = new DateTime();
      return $now->format('Ym') <= $this->lastDay->format('Ym');
   }

   /**
    * provisionalなデータを確定的なデータに変換
    *
    * @return bool
    */
   public function confirmRequest(): bool
   {

      //今登録されているprovisionalな希望休を取ってきて配列に追加していく
      $mStaffRequestProvModel = new MStaffRequestProvModel();
      $mRequestProv = $mStaffRequestProvModel->list([
         'request_date >=' => $this->firstDay->format('Y-m-d'),
         'request_date <=' => $this->lastDay->format('Y-m-d'),
      ]);

      //挿入するデータを準備(status_cdが1のものだけを挿入データとする)
      $insertData = [];
      foreach ($mRequestProv as $v) {
         if ($v->request_status_cd == 1) {
            $insertData[] = $v;
         }
      }

      //挿入メタ情報を準備
      $now = new DateTime();
      $ymd = $now->format('Y-m-d H:i:s');
      $user = $this->loginStaff->staff_name;

      //トランザクション開始
      $this->db->transStart();

      $countAddition = 0;
      $mStaffRequestModel = new MStaffRequestModel();
      $mStaffRequestProvModel = new MStaffRequestProvModel();
      foreach ($mRequestProv as $v) {

         $staffRequest = new MStaffRequest();
         $staffRequest->fill($v);

         //現在の希望休データを処理
         if ($v->request_status_cd == 1) {
            //申請状況が1のデータを追加
            $staffRequest->create_date = $ymd;
            $staffRequest->create_user = $user;
            $staffRequest->last_modify = $ymd;
            $staffRequest->last_modify_user = $user;

            $mStaffRequestModel->replace($staffRequest);

            $countAddition++;
         } else {
            //申請状況が2になったデータを削除
            $mStaffRequestModel->remove($staffRequest);
         }

         //申請中希望休のデータに申請年月と更新年月を設定
         $v->request_proc_date = $ymd;
         $v->last_modify = $ymd;
         $v->last_modify_user = $user;
         $mStaffRequestProvModel->edit($v);
      }

      //トランザクション終了
      $this->db->transComplete();

      $result = $this->db->transStatus();

      //成否
      if ($result) {
         //成功
         $message = $this->firstDay->format('Y') . "年" . $this->firstDay->format('n') . "月" . "の申請中希望休(" . $countAddition . "件)を登録しました。";
      } else {
         //失敗時
         $message = $this->firstDay->format('Y') . "年" . $this->firstDay->format('n') . "月" . "の申請中希望休の登録に失敗しました。";
      }

      //履歴とメッセージをセット
      $this->historyModel->add($message, $result);
      $this->message = $message;

      return $result;
   }
}
