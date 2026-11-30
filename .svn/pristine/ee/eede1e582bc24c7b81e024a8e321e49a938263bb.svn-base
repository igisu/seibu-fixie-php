<?php

namespace App\Controllers;

use App\Models\LoginModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Login extends BaseController
{

	private LoginModel $loginModel;

	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		parent::initController($request, $response, $logger);

		// //モデル読込
		$this->loginModel = new LoginModel();

		//bodyIDを付与
		$this->viewModel->setBodyId(__CLASS__);
	}

	public function index()
	{

		//セッションがあればログイン認証をする
		if (session()->has('authKey') && $this->loginModel->isAuth(session('authKey'))) {

			//既にログインされてたらメインへ
			redirect()->to('')->send();
			exit;
		}

		$page = [];
		$this->viewModel->setPage($page);

		return view('login/index', ['view' => $this->viewModel]);
	}

	/**
	 * ログイン処理
	 *
	 * @return void
	 */
	public function doLogin(): RedirectResponse
	{

		$post = $this->request->getPost();

		//バリデーションルール
		$rule = [
			'login_id' => 'required',
			'login_pw'  => 'required',
		];

		if (!$this->validateData($post, $rule)) {
			session()->setFlashdata('message', 'ログイン情報を正しく入力してください');
			session()->setFlashdata('messageLevel', 'alert-danger');
			return redirect()->to('login');
		}

		//ID、PW確認
		if (!$this->loginModel->doLogin($post['login_id'], $post['login_pw'])) {
			session()->setFlashdata('message', $this->loginModel->getMessage());
			session()->setFlashdata('messageLevel', 'alert-danger');
			return redirect()->to('login');
		}

		//IPとUAを取得
		$ip = $this->request->getIPAddress();
		$ua = $this->request->getUserAgent();

		//認証キー作成
		if (!$this->loginModel->doAuth($ip, $ua)) {
			session()->setFlashdata('message', $this->loginModel->getMessage());
			session()->setFlashdata('messageLevel', 'alert-danger');
			return redirect()->to('login');
		}

		//セッション作成
		session()->set('authKey', $this->loginModel->getAuthKey());
		return redirect()->to('');
	}

	/**
	 * ログアウトを実行して、ログイン画面へ遷移する
	 *
	 * @return void
	 */
	public function doLogout(): RedirectResponse
	{
		//認証テーブルから削除
		if (session()->has('authKey')) {
			$this->loginModel->doLogout(session('authKey'));
		}

		//セッションを削除
		session()->remove('authKey');

		//メッセージ
		session()->setFlashdata('message', '正常にログアウトされました。');
		session()->setFlashdata('messageLevel', 'alert-success');

		return redirect()->to('login');
	}

	public function stop() {}
}
