<?php

namespace App\Controllers;

use App\Entities\Data\MStaff;
use App\Models\ApiStaffModel;
use App\Models\StaffModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\RedirectResponse;
use Psr\Log\LoggerInterface;
use DateTime;

use Exception;

class ApiStaff extends BaseLoggedin
{
	use ResponseTrait;

	private ApiStaffModel $apiStaffModel;

	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		parent::initController($request, $response, $logger);

		// モデル読込
		$this->apiStaffModel = new ApiStaffModel($this->viewModel->getLoginStaff());
	}

	/**
	 * 能力に割り当てられたスタッフの一覧を取得
	 *
	 * @return void
	 */
	public function get(): ResponseInterface
	{
		$json =  $this->request->getJson(true);

		$body = null;

		$response = [
			'header' => [
				'result' => true,
				'message' => '',
			],
			'body' => json_encode($this->apiStaffModel->getStaffListAttendedInAbility($json['shiftTypeCD'], $json['abilityCD']))
		];

		return $this->setResponseFormat('json')->respond($response, 200);
	}
}
