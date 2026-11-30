<?php

namespace App\Controllers;

use App\Models\ViewModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use DateTime;

/**
 * ログイン済の画面の継承元として利用する
 */
class BaseLoggedinScreen extends BaseLoggedin
{

	/**
	 * データをビューへ格納するためのプロパティ
	 *
	 * @var array
	 */
	protected array $viewData = [];


	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		// 現在の日付オブジェクト
		$this->viewData['today'] = new DateTime();

		//一時メッセージがあればビューに詰める
		$this->viewData['message'] = [
			'text' => session()->getFlashdata('message'),
			'level' => session()->getFlashdata('messageLevel')
		];



		// CSSファイル読み込み
		// $cssPath = "assets/css/style.css";
		// if (uIsRelease()) {
		// 	$cssPath = "assets/css/style.min.css";
		// }
		// $this->viewData['cssPath'] = uGetFileTimestamp($cssPath);
	}
}
