<?php

namespace App\Controllers;

use App\Entities\Data\MStaff;
use App\Models\ApiShiftModel;
use App\Models\ApiWorkableStaffModel;
use App\Models\ApiStaffWorktimeModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use DateTime;
use CodeIgniter\HTTP\CURLRequest;

class ApiShift extends BaseLoggedin
{
	use ResponseTrait;

	private ApiShiftModel $apiShiftModel;

	/**
	 * @var CURLRequest
	 */
	protected CURLRequest $client;

	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		parent::initController($request, $response, $logger);

		// モデル読込
		$this->apiShiftModel = new ApiShiftModel($this->viewModel->getLoginStaff());

		// クライアントの初期化
		$this->client = \Config\Services::curlrequest();
	}

	/**
	 * 表示
	 *
	 * @return void
	 */
	public function load(): ResponseInterface
	{
		$json =  $this->request->getJson(true);

		// 作成
		$result = $this->apiShiftModel->createResource($json);

		$response = [
			'header' => [
				'result' => $result,
				'message' => $this->apiShiftModel->getMessage(),
			],
			'body' => $this->apiShiftModel->getResBody()
		];

		return $this->setResponseFormat('json')->respond($response, 200);
	}

	/**
	 * 登録
	 *
	 * @return void
	 */
	public function add(): ResponseInterface
	{
		$json =  $this->request->getJson(true);

		// 登録
		$result = $this->apiShiftModel->saveResource($json);

		$response = [
			'header' => [
				'result' => $result,
				'message' => $this->apiShiftModel->getMessage(),
			],
		];

		return $this->setResponseFormat('json')->respond($response, 200);
	}

	/**
	 * 勤務可能スタッフ取得
	 *
	 * @return void
	 */
	public function getStaffWorkable(): ResponseInterface
	{
		$json =  $this->request->getJson(true);

		// モデル読込
		$apiWorkableStaffModel = new ApiWorkableStaffModel($this->viewModel->getLoginStaff());

		// 作成
		$result = $apiWorkableStaffModel->getStaffWorkable($json);

		$response = [
			'header' => [
				'result' => $result,
				'message' => $apiWorkableStaffModel->getMessage(),
			],
			'body' => $apiWorkableStaffModel->getResBody()
		];

		return $this->setResponseFormat('json')->respond($response, 200);
	}

	/**
	 * 勤務実績取得
	 *
	 * @return ResponseInterface
	 */
	public function getAttendanceWorkTimes(): ResponseInterface
	{

		// モデル読込
		$json = $this->request->getJSON(true);

		$rules = [
			'base_ym' => 'required|regex_match[/^[0-9]{6}$/]',
			'month_range' => 'required|integer|greater_than[0]',
			'months_before' => 'required|integer|greater_than_equal_to[0]',
			'staffs' => 'required',
		];

		$validation = \Config\Services::validation();

		if (!$validation->setRules($rules)->run($json ?? [])) {
			return $this->setResponseFormat('json')->respond([
				'header' => [
					'result' => false,
					'message' => implode("\n", $validation->getErrors()),
				],
				'body' => [],
			], 200);
		}

		// APIリクエストデータを取得
		$requestData = [
			'base_ym' => $json['base_ym'],
			'month_range' => $json['month_range'],
			'months_before' => $json['months_before'],
			'staffs' => $json['staffs'],
		];

		$result = false;
		$message = '';
		$body = [];

		if ($this->siteSettings->getAttendanceIntegrationFlg() == 1) {

			try {
				$apiResponse = $this->client->post(
					$this->siteSettings->getWorkTimeBaseURL() . '/get_monthly_working_time',
					[
						'headers' => [
							'X-Fixie-Token' => getenv('fixie.token'),
							'Accept' => 'application/json',
						],
						'json' => $requestData,
					]
				);

				if ($apiResponse->getStatusCode() !== 200) {
					$message = '勤怠APIへの通信に失敗しました。';
				} else {
					$apiBody = json_decode(
						(string) $apiResponse->getBody(),
						true,
						512,
						JSON_THROW_ON_ERROR
					);

					$result = ($apiBody['header']['result'] ?? false) === true;

					$message = $apiBody['header']['message'] ?? '';

					if ($result) {
						$body = $apiBody['body'] ?? [];
					}
				}
			} catch (\Throwable $e) {
				log_message('error', $e->getMessage());
				$message = '勤務時間データの取得に失敗しました。';
			}
		} else {
			// 勤怠連携なしの場合
			$result = true;
		}

		return $this->setResponseFormat('json')->respond([
			'header' => [
				'result' => $result,
				'message' => $message,
			],
			'body' => $body,
		], 200);
	}
}
