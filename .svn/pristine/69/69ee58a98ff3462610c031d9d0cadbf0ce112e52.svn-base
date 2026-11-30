<?php

namespace App\Controllers;

use App\Models\ViewModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use DateTime;
use Psr\Log\LoggerInterface;
use Config\SiteSettings;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = ['util', 'enum'];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;

    /**
     * サイト設定
     *
     * @var SiteSettings
     */
    protected SiteSettings $siteSettings;

    /**
     * ビュー表示用モデル
     *
     * @var ViewModel
     */
    protected ViewModel $viewModel;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.

        // E.g.: $this->session = \Config\Services::session();

        // サイト設定読込
        $this->siteSettings = config('SiteSettings');

        //一時停止モード

        // ビュー表示用モデル初期化
        $this->viewModel = new ViewModel();

        // 一時メッセージがあればビューに詰める
        $this->viewModel->setMessage(session()->getFlashdata('message'), session()->getFlashdata('messageLevel'));
    }
}
