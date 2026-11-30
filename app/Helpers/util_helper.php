<?php


if (!function_exists('uCheckDate')) {

	/**
	 * 日付文字列の正当性を判定する
	 *
	 * @param string $date_string
	 * @return boolean
	 */
	function uCheckDate(string $date_string): bool
	{
		if (!$date_string) {
			return false;
		}

		try {
			new DateTime($date_string);
		} catch (Exception $e) {
			return false;
		}

		return true;
	}
}


if (!function_exists('uIsRelease')) {
	/**
	 * リリースモードか開発モードかどうかの判定を行う
	 *
	 * @return boolean
	 */
	function uIsRelease(): bool
	{
		return (ENVIRONMENT != 'development');
	}
}

if (!function_exists('uGetFileTimestamp')) {

	/**
	 * assetsファイル（img,css,jsなど）のタイムスタンプを付与する
	 *
	 * @param string $file_path 対象ファイルの相対パス
	 * @return string タイムスタンプ付きファイルのフルパス
	 */
	function uGetFileTimestamp(string $file_path): string
	{

		$real_path = FCPATH . $file_path;

		//タイムスタンプを付与した文字列を返却
		if (file_exists($real_path) && filemtime($real_path)) {
			$file_path = $file_path . "?ver=" . date('YmdHis', filemtime($real_path));
		}

		return $file_path;
	}
}

if (!function_exists('uCreateAuthKey')) {
	/**
	 * 認証キーを生成する
	 *
	 * @return string
	 */
	function uCreateAuthKey(int $staffNo): string
	{
		$now = new DateTime();

		// $key = $now->format('sdw');
		// $key .= bin2hex(openssl_random_pseudo_bytes(3));
		// $key .= $now->format('y');
		// $key .= bin2hex(openssl_random_pseudo_bytes(3));
		// $key .= $now->format('Hmi');
		// $key .= bin2hex(openssl_random_pseudo_bytes(3));
		// $key .= $staffNo;
		// $key .= bin2hex(openssl_random_pseudo_bytes(3));
		// return $key;

		$pattern = 'xxxx' . $now->format('sdw') . 'xxxx-' . $now->format('Y') . '-yxxx-xxxx-' . $now->format('Hmi') . '-xxxxx-' . $staffNo . 'xxxx';

		$chars = str_split($pattern);

		foreach ($chars as $i => $char) {
			if ($char === 'x') {
				$chars[$i] = dechex(random_int(0, 15));
			} elseif ($char === 'y') {
				$chars[$i] = dechex(random_int(8, 11));
			}
		}

		return implode('', $chars);
	}
}

if (!function_exists('uCreateMonthNextPrev')) {
	/**
	 * 対象月を含む前後の年月を生成する
	 *
	 * @param DateTime $from
	 * @param DateTime $to
	 * @param string $formatLink
	 * @param string $formatName
	 * @return array
	 */
	function uCreateMonthNextPrev(
		DateTime $from,
		DateTime $to
	): array {

		//フォーマット指定
		$monthFormatLink = "Y/m";
		$monthFormatName = "Y年m月";

		//翌月を求める
		$next = clone $to;
		$next->modify('+1 days');

		//前月を求める
		$prev = clone $from;
		$prev->modify('-1 days');

		return [
			'prev' => [
				'link' => $prev->format($monthFormatLink),
				'name' => $prev->format($monthFormatName),
				'o' => $prev
			],
			'this' => [
				'link' => $from->format($monthFormatLink),
				'name' => $from->format($monthFormatName),
				'o' => $from
			],
			'next' => [
				'link' => $next->format($monthFormatLink),
				'name' => $next->format($monthFormatName),
				'o' => $next
			]
		];
	}
}


if (!function_exists('uGetWeekTypeCd')) {

	/**
	 * 曜日CDから、曜日タイプCDを取得する
	 *
	 * @param integer $weekCd
	 * @param boolean $isHoliday
	 * @return integer
	 */
	function uGetWeekTypeCd(int $weekCd, bool $isHoliday): int
	{
		//日祝
		if ($isHoliday || $weekCd == 0) {
			return 3;
		}

		//土
		if ($weekCd == 6) {
			return 2;
		}

		//平日
		return 1;
	}
}

if (!function_exists('uGetWeekCssClass')) {
	/**
	 * 曜日ごとにcssクラス名を取得する
	 * 1 = 平日,
	 * 2 = 土,
	 * 3 = 日祝,
	 * 9 = 特別,
	 *
	 * @param integer $weekCd 曜日CD
	 * @return string
	 */
	function uGetWeekCssClass(int $weekTypeCd): string
	{

		//土
		if ($weekTypeCd == 2) {
			return 'sat';
		}

		//日・祝
		if ($weekTypeCd == 3) {
			return 'sun';
		}

		//特別
		if ($weekTypeCd == 9) {
			return 'sp';
		}

		//平日
		return "";
	}
}

if (!function_exists('uGetDateForYmString')) {
	/**
	 * Ymフォーマットの日付文字列をDateTimeへ変換する
	 *
	 * @param string $ym
	 * @return DateTime|null
	 */
	function uGetDateForYmString(string $ym): ?DateTime
	{
		$year = substr($ym, 0, 4);
		$month = substr($ym, 4, 2);

		if (!$year || !$month) {
			return null;
		}

		$date = new DateTime();
		$date->setDate($year, $month, 1);
		return $date;
	}
}

if (!function_exists('uGetYmMinusMonths')) {
	/**
	 * 基準Ymからnか月前のDateTime（1日付）を取得
	 *
	 * @param string $base_ym 基準年月 (例: '202309')
	 * @param int $n 前に遡る月数
	 * @return DateTime 前の年月のDateTimeオブジェクト（1日設定）
	 */
	function uGetYmMinusMonths(string $base_ym, int $n): DateTime
	{
		$date = uGetDateForYmString($base_ym);
		$date->modify("-{$n} month");

		return $date;
	}
}

if (!function_exists('uGetYmPlusMonths')) {
	/**
	 * 基準Ymからnか月後のDateTime（1日付）を取得
	 *
	 * @param string $base_ym 基準年月 (例: '202309')
	 * @param int $n 後に加算する月数
	 * @return DateTime 後の年月のDateTimeオブジェクト（1日設定）
	 */
	function uGetYmPlusMonths(string $base_ym, int $n): DateTime
	{
		$date = uGetDateForYmString($base_ym);
		$date->modify("+{$n} month");
		return $date;
	}
}


if (!function_exists('uConvertToMinutes')) {
	/**
	 * 時間（独自記法）から分（int）へ変換する
	 *
	 * @param float $timeValue
	 * @param integer $min
	 * @return integer
	 */
	function convertToMinutes(float $timeValue, int $min = 10): int
	{
		// 整数部分（時間）を取得
		$hours = floor($timeValue);

		// 小数部分を取得し、浮動小数点の誤差を防ぐために round() を使用
		$decimalPart = round($timeValue - $hours, 2);

		// 小数第1位の数値を取り出し、$min を掛けて「分」を算出
		// 例: 6.1 の場合、 0.1 * 10 = 1 → 1 * 10 = 10分
		$minutes = round($decimalPart * 10) * $min;

		// 総分数を計算
		$totalMinutes = ($hours * 60) + $minutes;

		return (int)$totalMinutes;
	}
}

/**
 * 分（int）から時間（独自記法）へ変換する
 *
 * @param integer $minutes
 * @param integer $min
 * @return float
 */
function uConvertToTimeFloat(int $minutes, int $min = 10): float
{
	// 時間と余りの分に分解
	$hours = floor($minutes / 60);
	$minutes = $minutes % 60;

	// 分を「小数第1位の数値」に変換（例: 10分なら 1）
	$decimalPart = ($minutes / $min) / 10;

	// 時間と小数部分を合算
	return $hours + $decimalPart;
}

if (!function_exists('uTimeAddition')) {
	/**
	 * 時間の加算を行う（独自記法のfloatの計算）
	 *
	 * @param float $value1 
	 * @param float $value2
	 * @param integer $minMinutes
	 * @return float
	 */
	function uTimeAddition(float $value1, float $value2, int $minMinutes = 10): float
	{
		$v1 = convertToMinutes($value1, $minMinutes);
		$v2 = convertToMinutes($value2, $minMinutes);

		$totalMinutes = $v1 + $v2;

		return uConvertToTimeFloat($totalMinutes, $minMinutes);
	}
}
