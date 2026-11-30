<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class SiteSettings extends BaseConfig
{
    // サイト名
    private string $siteName = "FIXIE";

    // 認証時間の更新を行う間隔（分）
    private int $reauthInterval = 30;

    // ログイン認証情報の保存日数
    private int $deleteAuthRange = 30;

    // 操作履歴の保存年数
    private int $historySaveLimitYear = 1;

    // 1ページあたりのリスト表示件数
    private int $perPage = 50;

    // 勤務時間表示月範囲
    private int $workTimeMonthRange = 7;

    // 勤怠連携FLG(0:連携なし 1:連携あり)
    private int $AttendanceIntegrationFlg = 1;

    // 開発用PythonAPIのURL
    private string $devPythonApiUrl = "http://127.0.0.1:5000/optimalShiftInvestigator";

    // 本番用PythonAPIのURL
    private string $pythonApiUrl = "https://app.seibu.work/optimalShiftInvestigator";

    // 祝日取得用APIのURL
    private string $holidayApiUrl = "https://emu-jp.net/api/holiday/";

    // 勤務時間取得用APIのURL
    private string $workTimeBaseURL = "";

    // 勤務時間取得用APIのURL(開発用)
    private string $workTimeBaseURLDev = "http://localhost/emuflow-api.seibu.work/public/shift";

    /**
     * 勤務時間の最小単位（分）
     *
     * @var integer
     */
    private int $minMinutes = 10;

    // 曜日
    private array $week = [];

    // 曜日タイプ
    private array $weekType = [];

    public function __construct()
    {
        //列挙値をセット
        $this->week = eWeek();
        $this->weekType = eWeekType();
    }

    /**
     * サイト名を返却する
     *
     * @return string
     */
    public function getSiteName(): string
    {
        return env("fixie.siteName", $this->siteName);
    }

    /**
     * 認証キーの再認証時間を更新する間隔（分）を返却する
     *
     * @return integer
     */
    public function getReauthInterval(): int
    {
        return env("fixie.reauthInterval", $this->reauthInterval);
    }

    /**
     * 認証情報の保存期間(日)を返却する
     *
     * @return int
     */
    public function getDeleteAuthRange(): int
    {
        return env("fixie.deleteAuthRange", $this->deleteAuthRange);
    }

    /**
     * 操作履歴を残す期限（年数）を返却する
     *
     * @return integer
     */
    public function getHistorySaveLimitYear(): int
    {
        return env("fixie.historySaveLimitYear", $this->historySaveLimitYear);
    }

    /**
     * 1ページあたりのリスト表示件数を返却する
     *
     * @return integer
     */
    public function getPerPage(): int
    {
        return env("fixie.perPage", $this->perPage);
    }

    /**
     * 勤務時間表示月範囲を返却する
     *
     * @return integer
     */
    public function getWorkTimeMonthRange(): int
    {
        return env("fixie.workTimeMonthRange", $this->workTimeMonthRange);
    }

    /**
     * 勤怠連携FLGを返却する
     *
     * @return int
     */
    public function getAttendanceIntegrationFlg(): int
    {
        return env("fixie.attendanceIntegrationFlg", $this->AttendanceIntegrationFlg);
    }

    /**
     * PythonAPIへのURLを返却する
     *
     * @return string
     */
    public function getPythonApiUrl(): string
    {
        if (uIsRelease()) {
            return env("fixie.pythonApiUrl", $this->pythonApiUrl);
        }

        return env("fixie.devPythonApiUrl", $this->devPythonApiUrl);
    }

    /**
     * 祝日取得用APIのURLを返却する
     *
     * @return string
     */
    public function getHolidayApiUrl(): string
    {
        return env("fixie.holidayApiUrl", $this->holidayApiUrl);
    }

    /**
     * 勤務時間取得用APIのURLを返却する
     *
     * @return string
     */
    public function getWorkTimeBaseURL(): string
    {
        if (uIsRelease()) {
            return env('fixie.workTimeBaseURL', $this->workTimeBaseURL);
        }

        return env('fixie.workTimeBaseURLDev', $this->workTimeBaseURLDev);
    }

    /**
     * 勤務時間の最小単位（分）を返却する
     *
     * @return integer
     */
    public function getMinMinutes(): int
    {
        return env('fixie.minMinutes', $this->minMinutes);
    }

    /**
     * 曜日列挙値を返却する
     *
     * @return array
     */
    public function getEnumWeek(): array
    {
        return $this->week;
    }

    /**
     * 曜日タイプを返却する
     *
     * @return array
     */
    public function getWeekType(): array
    {
        return $this->weekType;
    }
}
