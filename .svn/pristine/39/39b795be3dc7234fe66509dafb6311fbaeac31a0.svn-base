<?php

namespace App\Controllers;

use App\Models\ShiftTypeListModel;
use App\Models\ShiftTypeModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class ShiftType extends BaseLoggedin
{

   public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
   {
      parent::initController($request, $response, $logger);

      //bodyIDを付与
      $this->viewModel->setBodyId(__CLASS__);
   }

   /**
    * シフトタイプ一覧
    *
    * @return string
    */
   public function index(): string
   {
      //タイトル
      $this->viewModel->setPageTitle('シフトタイプ一覧');

      $shiftTypeListModel = new ShiftTypeListModel();

      $get = $this->request->getGet();

      //パラメーターを取得・セット
      if ($get) {
         $shiftTypeListModel->setCondition($get);
      }

      //検索実行
      $shiftTypeListModel->doSearch();

      //ビューへ
      $page = [
         'condition' => $shiftTypeListModel->getCondition(),
         'list' => $shiftTypeListModel->getList(),
         'count' => $shiftTypeListModel->getCount(),
         'pager' => $shiftTypeListModel->getPager()
      ];
      $this->viewModel->setPage($page);

      return view('shifttype/index', ['view' => $this->viewModel]);
   }

   /**
    * シフトタイプ登録
    *
    * @return string|RedirectResponse
    */
   public function add(): string|RedirectResponse
   {
      //タイトル
      $this->viewModel->setPageTitle('シフトタイプ登録');

      //対応モデル読込
      $shiftTypeModel = new ShiftTypeModel($this->viewModel->getLoginStaff());

      $post = $this->request->getPost();

      if ($post) {

         //データセット
         $shiftTypeModel->setData($post);

         //バリデーション
         if (!$shiftTypeModel->validate()) {
            $this->viewModel->setMessage($shiftTypeModel->getMessage(), 'alert-warning');
         } else {
            //DB登録
            if ($shiftTypeModel->add()) {
               //成功
               $inputedType = $shiftTypeModel->getShiftType();

               //メッセージ
               session()->setFlashdata('message', $shiftTypeModel->getMessage());
               session()->setFlashdata('messageLevel', 'alert-success');

               //リダイレクト
               return redirect()->to('shifttype');
            } else {
               //失敗
               $this->viewModel->setMessage($shiftTypeModel->getMessage(), 'alert-danger');
            }
         }
      }

      //ビューへ
      $page = [
         'inputed' => $shiftTypeModel->getShiftType(),
         'errors' => $shiftTypeModel->getErrors(),
      ];

      $this->viewModel->setPage($page);

      //戻り先
      $this->viewModel->setBackUrl('shifttype', 'シフトタイプ一覧');

      return view('shifttype/add', ['view' => $this->viewModel]);
   }

   /**
    * シフトタイプ詳細
    *
    * @param integer $shiftTypeCD
    * @return string|RedirectResponse
    */
   public function detail(int $shiftTypeCD): string|RedirectResponse
   {
      //対応モデル読込
      $shiftTypeModel = new ShiftTypeModel($this->viewModel->getLoginStaff());

      if (!$shiftTypeModel->doSearch($shiftTypeCD)) {
         return redirect()->to('shifttype');
      }

      $shiftType = $shiftTypeModel->getShiftType();

      $page = [
         'row' => $shiftType,
         'resourceList' => $shiftTypeModel->getShiftResourceList(),
         'canDelete' => $shiftTypeModel->canDeleteShiftType()
      ];

      $this->viewModel->setPage($page);

      //タイトル
      $this->viewModel->setPageTitle('シフトタイプ詳細', $shiftType->shift_type_name);

      //戻り先
      $this->viewModel->setBackUrl('shifttype', 'シフトタイプ一覧');

      return view('shifttype/detail', ['view' => $this->viewModel]);
   }

   /**
    * シフトタイプ編集
    *
    * @param integer $shiftTypeCD
    * @return string|RedirectResponse
    */
   public function edit(int $shiftTypeCD): string|RedirectResponse
   {
      //対応モデル読込
      $shiftTypeModel = new ShiftTypeModel($this->viewModel->getLoginStaff());

      if (!$shiftTypeModel->doSearch($shiftTypeCD)) {
         return redirect()->to('shifttype');
      }

      $post = $this->request->getPost();

      if ($post) {
         //データセット
         $shiftTypeModel->setData($post);

         //バリデーション
         if (!$shiftTypeModel->validate()) {
            $this->viewModel->setMessage($shiftTypeModel->getMessage(), 'alert-warning');
         } else {
            //DB更新
            if ($shiftTypeModel->edit()) {

               //成功
               $inputedType = $shiftTypeModel->getShiftType();

               //メッセージ
               session()->setFlashdata('message', $shiftTypeModel->getMessage());
               session()->setFlashdata('messageLevel', 'alert-success');

               //リダイレクト
               return redirect()->to('shifttype/detail/' . $inputedType->shift_type_cd);
            } else {
               //失敗
               $this->viewModel->setMessage($shiftTypeModel->getMessage(), 'alert-danger');
            }
         }
      }

      $shiftType = $shiftTypeModel->getShiftType();

      $page = [
         'row' => $shiftType,
         'errors' => $shiftTypeModel->getErrors(),
         'isModeChange' => $shiftTypeModel->isModeChange()
      ];

      $this->viewModel->setPage($page);

      //タイトル
      $this->viewModel->setPageTitle('シフトタイプ編集', $shiftType->shift_type_name);

      //戻り先
      $this->viewModel->setBackUrl('shifttype', 'シフトタイプ一覧');

      return view('shifttype/edit', ['view' => $this->viewModel]);
   }

   /**
    * シフトタイプ削除
    *
    * @return RedirectResponse
    */
   public function doDelete(): RedirectResponse
   {
      //対応モデル読込
      $shiftTypeModel = new ShiftTypeModel($this->viewModel->getLoginStaff());

      $post = $this->request->getPost();

      if (!isset($post['shift_type_cd']) || !$shiftTypeModel->doSearch($post['shift_type_cd'])) {
         return redirect()->to('shifttype');
      }

      //DB削除
      if ($shiftTypeModel->remove()) {

         //成功
         session()->setFlashdata('message', $shiftTypeModel->getMessage());
         session()->setFlashdata('messageLevel', 'alert-success');

         //一覧へ
         return redirect()->to('shifttype');
      }

      //失敗
      session()->setFlashdata('message', $shiftTypeModel->getMessage());
      session()->setFlashdata('messageLevel', 'alert-danger');

      //詳細へ
      return redirect()->to('shifttype/detail/' . $post['shift_type_cd']);
   }

   /**
    * シフト能力設定
    *
    * @param integer $shiftTypeCD
    * @return string|RedirectResponse
    */
   public function ability(int $shiftTypeCD): string|RedirectResponse
   {
      //対応モデル読込
      $shiftTypeModel = new ShiftTypeModel($this->viewModel->getLoginStaff());

      if (!$shiftTypeModel->doSearch($shiftTypeCD)) {
         return redirect()->to('shifttype');
      }

      $shiftType = $shiftTypeModel->getShiftType();

      $page = [
         'row' => $shiftType,
         'abilityList' => $shiftTypeModel->getShiftAbilityList(),
      ];

      $this->viewModel->setPage($page);

      //タイトル
      $this->viewModel->setPageTitle('シフト能力設定', $shiftType->shift_type_name);

      //戻り先
      $this->viewModel->setBackUrl('shifttype', 'シフトタイプ一覧');

      return view('shifttype/ability', ['view' => $this->viewModel]);
   }

   /**
    * 能力登録
    *
    * @return RedirectResponse
    */
   public function doAbilityAdd(): RedirectResponse
   {
      $post = $this->request->getPost();

      if (!is_array($post)) {
         return redirect()->to('shifttype');
      }

      //必要なキー
      $needKeys = [
         'shift_type_cd',
      ];

      //必要なキーがすべて揃っているか
      foreach ($needKeys as $key) {
         if (!array_key_exists($key, $post)) {
            return redirect()->to('shifttype');
         }
      }

      //対応モデル読込
      $shiftTypeModel = new ShiftTypeModel($this->viewModel->getLoginStaff());

      if (!$shiftTypeModel->doSearch($post['shift_type_cd'])) {
         return redirect()->to('shifttype');
      }

      //対象シフトタイプ
      $shiftType = $shiftTypeModel->getShiftType();

      //追加実行
      if ($shiftTypeModel->addShiftAbility($post)) {
         session()->setFlashdata('messageLevel', 'alert-success');
      } else {
         session()->setFlashdata('messageLevel', 'alert-danger');
      }

      //メッセージ
      session()->setFlashdata('message', $shiftTypeModel->getMessage());

      return redirect()->to('shifttype/ability/' . $shiftType->shift_type_cd);
   }

   /**
    * 能力編集
    *
    * @return RedirectResponse
    */
   public function doAbilityEdit(): RedirectResponse
   {
      $post = $this->request->getPost();

      if (!is_array($post)) {
         return redirect()->to('shifttype');
      }

      //必要なキー
      $needKeys = [
         'shift_type_cd',
         'ability_cd',
      ];

      //必要なキーがすべて揃っているか
      foreach ($needKeys as $key) {
         if (!array_key_exists($key, $post)) {
            return redirect()->to('shifttype');
         }
      }

      //対応モデル読込
      $shiftTypeModel = new ShiftTypeModel($this->viewModel->getLoginStaff());

      if (!$shiftTypeModel->doSearch($post['shift_type_cd'])) {
         return redirect()->to('shifttype');
      }

      //対象シフトタイプ
      $shiftType = $shiftTypeModel->getShiftType();

      //更新実行
      if ($shiftTypeModel->editShiftAbility($post)) {
         session()->setFlashdata('messageLevel', 'alert-success');
      } else {
         session()->setFlashdata('messageLevel', 'alert-danger');
      }

      //メッセージ
      session()->setFlashdata('message', $shiftTypeModel->getMessage());

      return redirect()->to('shifttype/ability/' . $shiftType->shift_type_cd);
   }

   /**
    * 能力削除
    *
    * @return RedirectResponse
    */
   public function doAbilityDelete(): RedirectResponse
   {
      $post = $this->request->getPost();

      if (!is_array($post)) {
         return redirect()->to('shifttype');
      }

      //必要なキー
      $needKeys = [
         'shift_type_cd',
         'ability_cd',
      ];

      //必要なキーがすべて揃っているか
      foreach ($needKeys as $key) {
         if (!array_key_exists($key, $post)) {
            return redirect()->to('shifttype');
         }
      }

      //対応モデル読込
      $shiftTypeModel = new ShiftTypeModel($this->viewModel->getLoginStaff());

      if (!$shiftTypeModel->doSearch($post['shift_type_cd'])) {
         return redirect()->to('shifttype');
      }

      //対象シフトタイプ
      $shiftType = $shiftTypeModel->getShiftType();

      //削除実行
      if ($shiftTypeModel->deleteShiftAbility($post)) {
         session()->setFlashdata('messageLevel', 'alert-success');
      } else {
         session()->setFlashdata('messageLevel', 'alert-danger');
      }

      //メッセージ
      session()->setFlashdata('message', $shiftTypeModel->getMessage());

      return redirect()->to('shifttype/ability/' . $shiftType->shift_type_cd);
   }

   /**
    * スタッフ能力設定
    *
    * @return RedirectResponse
    */
   public function doAbilitySetting(): RedirectResponse
   {
      $post = $this->request->getPost();

      if (!is_array($post)) {
         return redirect()->to('shifttype');
      }

      //必要なキー
      $needKeys = [
         'replace-data',
         'staff_no',
         'shift_type_cd',
         'ability_cd',
         'ability_pt',
         'priority',
         'assign_rate',
         'min_assign_count'
      ];
      //必要なキーがすべて揃っているか
      foreach ($needKeys as $key) {
         if (!array_key_exists($key, $post)) {
            return redirect()->to('staff');
         }
      }

      $shiftTypeModel = new ShiftTypeModel($this->viewModel->getLoginStaff());

      if (!$shiftTypeModel->doSearch($post['shift_type_cd'])) {
         return redirect()->to('shifttype');
      }

      //対象シフトタイプ
      $shiftType = $shiftTypeModel->getShiftType();

      //設定処理
      if ($shiftTypeModel->replaceStaffAbility($post)) {
         session()->setFlashdata('messageLevel', 'alert-success');
      } else {
         session()->setFlashdata('messageLevel', 'alert-danger');
      }

      //メッセージ
      session()->setFlashdata('message', $shiftTypeModel->getMessage());

      return redirect()->to('shifttype/ability/' . $shiftType->shift_type_cd);
   }

   /**
    * シフトリソース設定
    *
    * @param integer $shiftTypeCD
    * @return string|RedirectResponse
    */
   public function resource(int $shiftTypeCD): string|RedirectResponse
   {
      //対応モデル読込
      $shiftTypeModel = new ShiftTypeModel($this->viewModel->getLoginStaff());

      if (!$shiftTypeModel->doSearch($shiftTypeCD)) {
         return redirect()->to('shifttype');
      }

      $shiftType = $shiftTypeModel->getShiftType();

      $page = [
         'row' => $shiftType,
         'resourceList' => $shiftTypeModel->getShiftResourceList()
      ];

      $this->viewModel->setPage($page);

      //タイトル
      $this->viewModel->setPageTitle('シフトリソース設定', $shiftType->shift_type_name);

      //戻り先
      $this->viewModel->setBackUrl('shifttype', 'シフトタイプ一覧');

      return view('shifttype/resource', ['view' => $this->viewModel]);
   }

   /**
    * シフトリソース登録・編集
    *
    * @return RedirectResponse
    */
   public function doResourceSetting(): RedirectResponse
   {
      $post = $this->request->getPost();

      if (!is_array($post)) {
         return redirect()->to('shifttype');
      }

      //必要なキー
      $needKeys = [
         'shift_type_cd',
         'ability_cd',
      ];

      //必要なキーがすべて揃っているか
      foreach ($needKeys as $key) {
         if (!array_key_exists($key, $post)) {
            return redirect()->to('shifttype');
         }
      }

      //対応モデル読込
      $shiftTypeModel = new ShiftTypeModel($this->viewModel->getLoginStaff());

      if (!$shiftTypeModel->doSearch($post['shift_type_cd'])) {
         return redirect()->to('shifttype');
      }

      //対象シフトタイプ
      $shiftType = $shiftTypeModel->getShiftType();

      //追加実行
      if ($shiftTypeModel->replaceShiftResource($post)) {
         session()->setFlashdata('messageLevel', 'alert-success');
      } else {
         session()->setFlashdata('messageLevel', 'alert-danger');
      }

      //メッセージ
      session()->setFlashdata('message', $shiftTypeModel->getMessage());

      return redirect()->to('shifttype/resource/' . $shiftType->shift_type_cd);
   }
}
