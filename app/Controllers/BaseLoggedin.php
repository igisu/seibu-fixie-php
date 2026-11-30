<?php

namespace App\Controllers;

use App\Models\LoginModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use DateTime;

class BaseLoggedin extends BaseController
{
	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		// Do Not Edit This Line
		parent::initController($request, $response, $logger);

		//セッション確認
		if (!session()->has('authKey')) {
			//セッション破棄
			session()->remove('authKey');
			redirect()->to('login')->send();
			exit;
		}

		$authKey = session('authKey');

		$loginModel = new LoginModel();

		if (!$loginModel->isAuth($authKey)) {
			//セッション破棄
			session()->remove('authKey');
			redirect()->to('login')->send();
			exit;
		}

		//ビューへセット
		$this->viewModel->setLoginStaff($loginModel->getLoginStaff());
	}
}
