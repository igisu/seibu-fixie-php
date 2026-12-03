// 通信結果
const STATUS = {
	SUCCESS: 1,
	ERROR: 2,
	FAILED: 3,
};

const { createApp } = Vue;

const app = createApp({
	data() {
		return {
			isEdit: false,
			openLoader: false,

			autoCreateResult: {
				success: false,
				message: null,
				optimal: false,
			},

			changeResourceModal: {
				open: false,
				weekTypeCD: null,
				targetDate: null,
				formatDate: null,
				resourceList: [],
				staffList: [],
			},

			resultModal: {
				open: false,
				success: false,
				title: null,
				message: null,
				url1: null,
				url2: null,
			},

			eWeek: ["日", "月", "火", "水", "木", "金", "土"],

			yearMonth: [],

			selectedYm: null,
			selectedTypeCD: null,
			selectedRev: 0,
			maxRev: 0,
			assign_method: null,

			// シフト名
			shiftName: null,

			// 既存データは省略
			constraints: {
				weekly_working_time: true,
				consecutive_work_limit: true,
				fixed_holiday: true,
				requested_holiday: true,
				exclusion: true,
				daily_work_limit: true,
				weekly_workday: true,
				require_resource: true,
			},

			/**
			 * vue-flatpickr
			 */
			pickrDate: null,
			pickrConfig: {
				disableMobile: true,
				locale: "ja",
				altInput: true,
				altFormat: "Y年m月d日（D）",
				dateFormat: "Y-m-d",
				minDate: null,
				maxDate: null,
			},

			/**
			 * 曜日タイプリソース（主にリソース変更で使用）
			 *
			 * weekResource: [
			 *    {
			 *       cd: 1,
			 *       name: "平日",
			 *       resource_list: [
			 *          {
			 *             ability_cd: 1,
			 *             ability_name: "工場長クラス",
			 *             require_resource: 3
			 *          },
			 *          ...
			 *       ]
			 *    },
			 *    ...
			 * ]
			 */
			weekResource: [],

			/**
			 * シフトリソース（表上段）
			 *
			 * shiftResource: [
			 *    {
			 *       ability_cd: 1,
			 *       ability_name: "工場長クラス",
			 *       shift: [
			 *          {
			 *             target_date: {
			 *                date: "2024-11-01 00:00:00.000000",
			 *                timezone: "Asia/Tokyo",
			 *                timezone_type: 3,
			 *             },
			 *             week_type_cd: 1,
			 *             require_resource: 1,
			 *             require_ability_pt: 100,
			 *             input_ability_pt: 0,
			 *             sort: 1
			 *          },
			 *          ...
			 *       ]
			 *    },
			 *    ...
			 * ]
			 */
			shiftResource: [],

			/**
			 * スタッフリソース（表左側）
			 *
			 * staffResource: [
			 *    {
			 *       ability_cd: 1,
			 *       ability_name: "工場長クラス",
			 *       staff_no: 1,
			 *       staff_name: "江村　恵夢子",
			 *       ability_pt: 100,
			 *       week_workday: 3,
			 *       avoid_stepstone_flg: true,
			 *       twice_work_flg: true,
			 *       priority: 1,
			 *       sort: 1,
			 *       shift: [
			 *          {
			 *             target_date: {
			 *                date: "2024-11-01 00:00:00.000000",
			 *                timezone: "Asia/Tokyo",
			 *                timezone_type: 3,
			 *             },
			 *             holiday_flg: false,
			 *             requestday_flg: true,
			 *             workday_flg: false,
			 *             other_works: 0
			 *          },
			 *          ...
			 *       ]
			 *    },
			 *    ...
			 * ]
			 */
			staffResource: [],
		};
	},

	computed: {
		maxRevText() {
			return this.maxRev > 0 ? this.maxRev : "--";
		},

		assignMethodText() {
			return this.assign_method == 1 ? "割当比" : "優先順";
		},

		revMessage() {
			return this.maxRev == 0 ? "このシフトはまだ作成されていません。" : "";
		},

		isSelected() {
			if (this.selectedYm == null || this.selectedYm == "") {
				return false;
			}
			if (this.selectedTypeCD == null || this.selectedTypeCD == "") {
				return false;
			}

			return true;
		},

		isShow() {
			return this.shiftResource.length > 0 && this.staffResource.length > 0;
		},

		shiftRscCnt() {
			return this.shiftResource.length;
		},

		staffRscCnt() {
			return this.staffResource.length;
		},

		staffWorkTimeMap() {
			const result = {};

			// ① スタッフ・日付別の他シフト予定勤務時間
			const otherPlannedByDate = {};

			this.staffResource.forEach((rsc) => {
				const staffNo = rsc.staff_no;

				const monthly = rsc.monthly_work_times?.find(
					(m) => String(m.ym) === String(this.selectedYm),
				);

				if (!result[staffNo]) {
					const monthly = rsc.monthly_work_times?.find(
						(m) => String(m.ym) === String(this.selectedYm),
					);

					result[staffNo] = {
						worktime: Number(monthly?.worktime || 0),
						monthly_planned_work_time: 0,
						other_shift_planned_work_time: 0,
						estimated_work_time: 0,

						weekly_standard_working_time:
							rsc.weekly_standard_working_time,
						social_insurance_flg: rsc.social_insurance_flg,

						weekly_actual: {},
						weekly_planned: {},
						weekly_other_planned: {},

						actual_over: false,
						other_planned_over: false,
						planned_over: false,
						estimated_over: false,
					};

					// APIの週別実働時間
					monthly?.weekly_work_times?.forEach((w) => {
						const weekStart = String(w.week_start_date).substring(0, 10);

						result[staffNo].weekly_actual[weekStart] = Number(
							w.worktime || 0,
						);
					});
				}

				// 既存の予定勤務時間計算
				result[staffNo].monthly_planned_work_time = this.addWorkTime(
					result[staffNo].monthly_planned_work_time,
					this.calculatePlannedWorkTime(
						rsc,
						result[staffNo].weekly_planned,
					),
				);

				const now = new Date();

				const today =
					now.getFullYear() +
					"-" +
					String(now.getMonth() + 1).padStart(2, "0") +
					"-" +
					String(now.getDate()).padStart(2, "0");

				// ② 他シフト予定をスタッフ・日付別に集約
				// ここでは月別・週別の合計はまだ計算しない
				rsc.shift.forEach((day) => {
					const worktime = Number(day.planned_working_time || 0);

					if (worktime === 0) return;

					const targetDate = this.getFormatDate(day.target_date.date);

					// 過去の日付は加算しない
					if (targetDate < today) return;

					// 今日の実働が存在する場合、今日の予定勤務時間は加算しない
					if (
						targetDate === today &&
						Number(monthly?.today_work_exist) === 1
					) {
						return;
					}

					if (!otherPlannedByDate[staffNo]) {
						otherPlannedByDate[staffNo] = {};
					}

					const current = otherPlannedByDate[staffNo][targetDate] || 0;

					// 同一スタッフ・同一日付は最大値のみ採用
					otherPlannedByDate[staffNo][targetDate] = Math.max(
						current,
						worktime,
					);
				});
			});

			// 他シフト予定勤務時間を月別・週別に集計
			// staffResourceのループが終了した後に実行する
			Object.entries(otherPlannedByDate).forEach(([staffNo, days]) => {
				const data = result[staffNo];

				Object.entries(days).forEach(([targetDate, worktime]) => {
					// 月間の他シフト予定勤務時間
					data.other_shift_planned_work_time = this.addWorkTime(
						data.other_shift_planned_work_time,
						worktime,
					);

					// 週開始日（月曜日）を算出
					const date = new Date(targetDate + "T00:00:00");

					date.setDate(date.getDate() - ((date.getDay() + 6) % 7));

					const weekStart =
						date.getFullYear() +
						"-" +
						String(date.getMonth() + 1).padStart(2, "0") +
						"-" +
						String(date.getDate()).padStart(2, "0");

					// 週別の他シフト予定勤務時間
					data.weekly_other_planned[weekStart] = this.addWorkTime(
						data.weekly_other_planned[weekStart] || 0,
						worktime,
					);
				});
			});

			// ④ 推定勤務時間と週基準勤務時間の超過判定
			Object.values(result).forEach((v) => {
				// 推定勤務時間
				v.estimated_work_time = this.addWorkTime(
					this.addWorkTime(v.worktime, v.monthly_planned_work_time),
					v.other_shift_planned_work_time,
				);

				// 社保加入済み、または週基準勤務時間が未設定なら警告しない
				if (v.weekly_standard_working_time == null) {
					return;
				}

				const standard = Number(v.weekly_standard_working_time);

				// 対象となるすべての週
				const weeks = new Set([
					...Object.keys(v.weekly_actual),
					...Object.keys(v.weekly_planned),
					...Object.keys(v.weekly_other_planned),
				]);

				[...weeks].forEach((week) => {
					const actual = v.weekly_actual[week] || 0;
					const planned = v.weekly_planned[week] || 0;
					const other = v.weekly_other_planned[week] || 0;

					// 予定勤務時間（現在のシフト＋他シフト）
					const totalPlanned = this.addWorkTime(planned, other);

					// 推定勤務時間（実働＋予定＋他シフト）
					const estimated = this.addWorkTime(actual, totalPlanned);

					if (actual > standard) {
						v.actual_over = true;
					}

					if (other > standard) {
						v.other_planned_over = true;
					}

					if (planned > standard) {
						v.planned_over = true;
					}

					if (estimated > standard) {
						v.estimated_over = true;
					}
				});
			});

			// console.log(result);

			return result;
		},
	},

	watch: {},

	mounted() {
		// 初期化
		this.init();

		// ヘッダ情報がすべて揃っていれば編集
		this.isEdit =
			typeof TARGET_YM != "undefined" &&
			typeof TARGET_TYPE != "undefined" &&
			typeof TARGET_REV != "undefined";

		if (this.isEdit) {
			// 編集 - 年月とリビジョンを設定
			this.selectedYm = TARGET_YM;
			this.selectedRev = TARGET_REV;
		} else {
			// 新規 - 年月設定
			this.setDefaultYm();
		}

		// シフトタイプCDは編集またはダッシュボードからの新規で指定される
		this.selectedTypeCD =
			typeof TARGET_TYPE != "undefined" ? TARGET_TYPE : "";

		// シフトタイプが指定されていればリソースを取得
		if (this.selectedTypeCD) this.getResource();
	},

	methods: {
		// event系

		/**
		 * 表示ボタン
		 */
		onClickShow() {
			this.getResource();
		},

		/**
		 * 自動生成ボタン
		 */
		onClickAutoCreate() {
			this.getAutoShift();
		},

		/**
		 * 登録/更新ボタン
		 */
		onClickAdd() {
			this.saveResource();
		},

		/**
		 * クリアボタン
		 */
		onClickClear() {
			this.init();
		},

		isToday(targetDate) {
			const now = new Date();

			const today =
				now.getFullYear() +
				"-" +
				String(now.getMonth() + 1).padStart(2, "0") +
				"-" +
				String(now.getDate()).padStart(2, "0");

			return this.getFormatDate(targetDate) === today;
		},

		addWorkTime(a, b) {
			// 6進数形式の時間を10分単位に変換
			const toUnits = (value) => {
				const num = Number(value || 0);

				const hours = Math.floor(num);
				const minutes = Math.round((num - hours) * 100);

				return hours * 60 + minutes;
			};

			// 10分単位で加算
			const total = toUnits(a) + toUnits(b);

			// 6進数形式に戻す
			return Math.floor(total / 60) + (total % 60) / 100;
		},

		/**
		 * 日付セルクリック
		 *
		 * @param {object} cell
		 */
		onClickDayCell(cell) {
			let _this = this;

			// ローダー開く
			this.openLoader = true;

			let url = ROOT + "api/shift/getStaffWorkable";

			// リクエスト
			let param = {
				shift_ym: this.selectedYm,
				shift_type_cd: this.selectedTypeCD,
				target_date: this.getFormatDate(cell.target_date.date, "d"),
				staff_resource: this.staffResource,
				// csrf_token: $('input[name="csrf_token"]').val()    // CI4 Security
			};

			// モーダルに必要な値を詰める
			this.changeResourceModal.weekTypeCD = cell.week_type_cd;
			this.changeResourceModal.targetDate = cell.target_date.date;
			this.changeResourceModal.formatDate = this.getFormatDate(
				cell.target_date.date,
				"Y年m月d日（w）",
			);
			this.changeResourceModal.resourceList = [];
			this.changeResourceModal.checkedStaffList = [];

			// 日付を取得
			let d = this.getFormatDate(cell.target_date.date, "d");

			this.shiftResource.forEach((v) => {
				let resource = {
					ability_cd: v.ability_cd,
					ability_name: v.ability_name,
					require_resource: v.shift[d - 1].require_resource,
				};

				// 能力ごとの必要数を配列に詰める
				this.changeResourceModal.resourceList.push(resource);
			});

			// 通信
			axios
				.post(url, param)
				.then((res) => {
					let header = res.data.header;
					let body = res.data.body;

					// エラー
					if (!header.result) {
						_this.openResultModal(STATUS.ERROR, header.message);
						return;
					}

					// 成功
					staffList = body.staff_list;

					// 勤務可能スタッフのリストを返却する
					this.changeResourceModal.staffList = staffList;

					// モーダル開く
					this.changeResourceModal.open = true;

					// 編集時は入力PTとflatpickrをセットする
					if (_this.isEdit) {
						_this.staffResource.forEach((v) => {
							v.shift.forEach((s) => {
								// 対象日
								let date = _this.getFormatDate(s.target_date.date);

								// 能力PT増減
								_this.setAbilityPt(
									v.ability_cd,
									date,
									s.workday_flg,
									v.ability_pt,
									false,
								);
							});
						});

						// flatpickr設定
						_this.setPickrDate();
					}
				})
				.catch(function (err) {
					console.log(err);

					_this.openResultModal(STATUS.FAILED);
				})
				.finally(function () {
					// ローダー閉じる
					_this.openLoader = false;
				});
		},

		/**
		 * スタッフセルクリック
		 *
		 * @param {object} staff
		 * @param {object} cell
		 */
		onClickStaffCell(staff, cell) {
			// 勤務フラグ切替
			cell.workday_flg = !cell.workday_flg;

			// 現在のシフト内でポチポチして変更された勤務数を変更
			if (cell.workday_flg) {
				this.staffResource = this.staffResource.map((rsc) =>
					rsc.staff_no === staff.staff_no
						? {
								...rsc,
								shift: rsc.shift.map((s) =>
									s.target_date.date === cell.target_date.date
										? { ...s, present_works: s.present_works + 1 }
										: s,
								),
							}
						: rsc,
				);
			} else {
				this.staffResource = this.staffResource.map((rsc) =>
					rsc.staff_no === staff.staff_no
						? {
								...rsc,
								shift: rsc.shift.map((s) =>
									s.target_date.date === cell.target_date.date
										? { ...s, present_works: s.present_works - 1 }
										: s,
								),
							}
						: rsc,
				);
			}

			// 対象日
			let date = this.getFormatDate(cell.target_date.date);

			// 能力PT増減
			this.setAbilityPt(
				staff.ability_cd,
				date,
				cell.workday_flg,
				staff.ability_pt,
				true,
			);
		},

		/**
		 * リソース変更後
		 *  - $emitで子コンポーネントから受取
		 *
		 * @param {object} value
		 */
		setChangeResource(value, checkedStaffList) {
			// 子コンポーネントから値を取得
			let resourceList = value.resourceList;
			let targetDate = value.targetDate;
			let weekTypeCD = value.weekTypeCD;
			let appliedStaffList = checkedStaffList;

			// リソースをセット
			resourceList.forEach((ability) => {
				// 対象能力を取得
				let aIndex = this.shiftResource.findIndex(
					(v) => v.ability_cd == ability.ability_cd,
				);

				if (aIndex < 0) return;

				// 対象日を取得
				let dIndex = this.shiftResource[aIndex].shift.findIndex(
					(v) => v.target_date.date == targetDate,
				);

				if (dIndex < 0) return;

				// 変更後のリソースを設定
				this.shiftResource[aIndex].shift[dIndex].week_type_cd = weekTypeCD;
				this.shiftResource[aIndex].shift[dIndex].require_resource =
					ability.require_resource;
				this.shiftResource[aIndex].shift[dIndex].require_ability_pt =
					ability.require_resource * 100;
			});

			// スタッフを勤務状態に反映
			appliedStaffList.forEach((staff) => {
				let sIndex = this.staffResource.findIndex(
					(v) =>
						v.ability_cd == staff.abilityCd &&
						v.staff_no == staff.staffNo,
				);

				if (sIndex < 0) return;

				// 対象日を取得
				let dIndex = this.staffResource[sIndex].shift.findIndex(
					(v) => v.target_date.date == targetDate,
				);

				if (dIndex < 0) return;

				this.staffResource[sIndex].shift[dIndex].workday_flg = true;

				// 総勤務数も書き換え
				this.staffResource = this.staffResource.map((rsc) =>
					rsc.staff_no === staff.staffNo
						? {
								...rsc,
								shift: rsc.shift.map((s) =>
									s.target_date.date === targetDate
										? { ...s, present_works: s.present_works + 1 }
										: s,
								),
							}
						: rsc,
				);

				// 能力PT増減
				this.setAbilityPt(
					staff.abilityCd,
					this.getFormatDate(targetDate),
					true,
					staff.abilityPt,
					false,
				);
			});
		},

		// method系

		/**
		 * リソース取得
		 */
		getResource() {
			let _this = this;

			// ローダー開く
			this.openLoader = true;

			let url = ROOT + "api/shift/load";

			// リクエスト
			let param = {
				shift_ym: this.selectedYm,
				shift_type_cd: this.selectedTypeCD,
				rev: this.selectedRev,
				// csrf_token: $('input[name="csrf_token"]').val()    // CI4 Security
			};

			// 通信
			axios
				.post(url, param)
				.then(function (res) {
					// console.log(res.data);

					let header = res.data.header;
					let body = res.data.body;

					// エラー
					if (!header.result) {
						_this.openResultModal(STATUS.ERROR, header.message);
						return;
					}

					// 成功
					_this.shiftResource = body.shift_resource;
					_this.staffResource = body.staff_resource;
					_this.weekResource = body.week_resource;
					_this.maxRev = body.max_rev;
					_this.assign_method = body.assign_method;
					_this.shiftName = body.shift_name;

					// _this.presentWorks = body.present_works;

					// 編集時は入力PTとflatpickrをセットする
					if (_this.isEdit) {
						_this.staffResource.forEach((v) => {
							v.shift.forEach((s) => {
								// 対象日
								let date = _this.getFormatDate(s.target_date.date);

								// 能力PT増減
								_this.setAbilityPt(
									v.ability_cd,
									date,
									s.workday_flg,
									v.ability_pt,
									false,
								);
							});
						});

						// flatpickr設定
						_this.setPickrDate();
					}

					// 勤怠情報取得
					return _this.loadAttendanceWorkTimes();
				})
				.catch(function (err) {
					console.log(err);

					_this.openResultModal(STATUS.FAILED, err.message);
				})
				.finally(function () {
					// ローダー閉じる
					_this.openLoader = false;
				});
		},

		/**
		 * 勤怠APIに接続
		 */
		loadAttendanceWorkTimes() {
			let _this = this;

			// ローダー開く
			this.openLoader = true;

			// PHP側のRoute
			let url = ROOT + "api/shift/getAttendanceWorkTimes";

			// スタッフ一覧を作成（重複除外）
			const staffs = [
				...new Map(
					_this.staffResource.map((v) => [
						v.staff_no,
						{
							shift_staff_no: v.staff_no,
							shift_staff_name: v.staff_name,
							attendance_staff_no: v.attendance_staff_no,
							weekly_standard_working_time:
								v.weekly_standard_working_time,
						},
					]),
				).values(),
			];

			// リクエスト
			let param = {
				base_ym: String(this.selectedYm),
				month_range: 1,
				months_before: 0,
				staffs: staffs,
			};

			// Promiseを返す
			return axios.post(url, param).then(function (res) {
				let header = res.data.header;
				let workTimes = res.data.body;

				if (!header.result) {
					throw new Error(header.message);
				}

				// 勤怠情報を格納
				_this.attendanceWorkTimes = workTimes;

				const workTimeMap = new Map(
					workTimes.map((v) => [String(v.shift_staff_no), v]),
				);

				_this.staffResource.forEach((rsc) => {
					const workTime = workTimeMap.get(String(rsc.staff_no));

					if (workTime) {
						Object.assign(rsc, workTime);
					}
				});
			});
		},

		/**
		 * 自動生成シフト取得
		 */
		getAutoShift() {
			let _this = this;

			// ローダー開く
			this.openLoader = true;

			// 入力値クリア
			this.clearAbilityPt();

			/**
			 * リクエストデータ - リソースリスト
			 *
			 * shift_resource: [
			 *    {
			 *       ability_cd: 1,
			 *       shift: [
			 *          {
			 *             target_date: "2024-01-01",
			 *             require_resource: 1,
			 *             require_ability_pt: 100
			 *          },
			 *          ...
			 *       ]
			 *    },
			 *    ...
			 * ]
			 */
			let resource = [];

			this.shiftResource.forEach((v) => {
				let shift = [];

				v.shift.forEach((s) => {
					let date = {
						target_date: this.getFormatDate(s.target_date.date),
						require_resource: s.require_resource,
						require_ability_pt: s.require_ability_pt,
					};

					shift.push(date);
				});

				let ability = {
					ability_cd: v.ability_cd,
					shift: shift,
				};

				resource.push(ability);
			});

			// リクエスト
			let param = {
				shift_ym: String(this.selectedYm),
				shift_type_cd: this.selectedTypeCD,
				rev: this.isEdit ? this.selectedRev : null, // 新規はnull固定
				shift_resource: resource,
				from_date: this.pickrDate,
				constraints: { ...this.constraints },
			};

			// console.log(JSON.stringify(param));

			// 通信
			axios
				.post(PYTHON_API_URL, param)
				.then(function (res) {
					let header = res.data.header;
					let body = res.data.body;

					// 画面に結果を表示
					_this.autoCreateResult.success = header.result;
					_this.autoCreateResult.message = header.message;
					_this.autoCreateResult.optimal = body.response.is_optimal;

					// エラー
					if (!header.result) {
						_this.openResultModal(STATUS.ERROR, header.message);
						return;
					}

					// 成功
					let presentWorkCounts = {};
					body.response.calculated_shift_permutation.forEach((ai) => {
						/**
						 * レスポンスボディ
						 *
						 * body: {
						 *    response: {
						 *       calculated_shift_permutation: [
						 *          {
						 *             ability_cd: 1,
						 *             staff_no: 1,
						 *             target_date: '2024-01-01',
						 *             workday_flg: true
						 *          },
						 *          ...
						 *       ]
						 *    }
						 * }
						 */

						// 対象能力スタッフを取得
						let index = _this.staffResource.findIndex(
							(v) =>
								v.ability_cd == ai.ability_cd &&
								v.staff_no == ai.staff_no,
						);

						if (index < 0) return;

						// 対象スタッフ
						let staff = _this.staffResource[index];

						// 対象日を取得
						let dIndex = staff.shift.findIndex(
							(v) =>
								_this.getFormatDate(v.target_date.date) ==
								ai.target_date,
						);

						if (dIndex < 0) return;

						// 勤務フラグを設定
						staff.shift[dIndex].workday_flg = ai.workday_flg;

						// 能力PT増減
						_this.setAbilityPt(
							ai.ability_cd,
							ai.target_date,
							ai.workday_flg,
							staff.ability_pt,
							false,
						);

						// 各スタッフで、各日の合計勤務数を計算する
						// もしも現在シフトでの勤務回数の連想配列に、対象スタッフのキーがなければ作っておく
						if (!presentWorkCounts[ai.staff_no]) {
							presentWorkCounts[ai.staff_no] = {};
						}

						if (
							!(
								presentWorkCounts[ai.staff_no] &&
								presentWorkCounts[ai.staff_no][ai.target_date]
							)
						) {
							presentWorkCounts[ai.staff_no][ai.target_date] = 0;
						}

						if (ai.workday_flg) {
							presentWorkCounts[ai.staff_no][ai.target_date] += 1;
						}
					});

					// スタッフごとの現シフト内での勤務数合計を設定
					for (const staff_no in presentWorkCounts) {
						for (const target_date in presentWorkCounts[staff_no]) {
							_this.staffResource = _this.staffResource.map((rsc) =>
								rsc.staff_no == staff_no
									? {
											...rsc,
											shift: rsc.shift.map((s) =>
												_this.getFormatDate(s.target_date.date) ==
												target_date
													? {
															...s,
															present_works:
																presentWorkCounts[staff_no][
																	target_date
																],
														}
													: s,
											),
										}
									: rsc,
							);
						}
					}
				})
				.catch(function (err) {
					console.log(err);

					_this.openResultModal(STATUS.FAILED);
				})
				.finally(function () {
					// ローダー閉じる
					_this.openLoader = false;
				});
		},

		/**
		 * リソース登録
		 */
		saveResource() {
			let _this = this;

			// ローダー開く
			this.openLoader = true;

			let url = ROOT + "api/shift/add";

			// リクエスト
			let param = {
				shift_ym: this.selectedYm,
				shift_type_cd: this.selectedTypeCD,
				rev: this.selectedRev,
				shift_name: this.shiftName,
				shift_resource: this.shiftResource,
				staff_resource: this.staffResource,
				// csrf_token: $('input[name="csrf_token"]').val()    // CI4 Security
			};

			// 通信
			axios
				.post(url, param)
				.then(function (res) {
					console.log(res.data);

					if (res.data.header.result) {
						// 成功
						_this.openResultModal(
							STATUS.SUCCESS,
							res.data.header.message,
						);
					} else {
						// 失敗
						_this.openResultModal(STATUS.ERROR, res.data.header.message);
					}
				})
				.catch(function (err) {
					console.log(err);

					_this.openResultModal(STATUS.FAILED);
				})
				.finally(function () {
					// ローダー閉じる
					_this.openLoader = false;
				});
		},

		/**
		 * 必要能力PT増減
		 *
		 * @param {number} aCD 能力CD
		 * @param {string} date 対象日 Y-m-d
		 * @param {boolean} wFlg 勤務日フラグ
		 * @param {number} pt 能力PT
		 * @param {boolean} isClick セルクリックかどうか
		 * @returns
		 */
		setAbilityPt(aCD, date, wFlg, pt, isClick) {
			// 対象能力リソースを取得
			let aIndex = this.shiftResource.findIndex((v) => v.ability_cd == aCD);

			if (aIndex < 0) return;

			// 対象日を取得
			let dIndex = this.shiftResource[aIndex].shift.findIndex(
				(v) => this.getFormatDate(v.target_date.date) == date,
			);

			if (dIndex < 0) return;

			// 対象日
			let target = this.shiftResource[aIndex].shift[dIndex];

			if (wFlg) {
				// 勤務する
				target.input_ability_pt += pt;
			} else if (isClick && !wFlg && target.input_ability_pt > 0) {
				// セルクリックのみマイナス処理をする

				// 勤務しない
				target.input_ability_pt -= pt;
			}
		},

		calculatePlannedWorkTime(rsc, weeklyPlanned = {}) {
			const monthly = rsc.monthly_work_times?.find(
				(m) => String(m.ym) === String(this.selectedYm),
			);

			const todayWorkExists = Number(monthly?.today_work_exist || 0) === 1;

			const now = new Date();

			const today =
				now.getFullYear() +
				"-" +
				String(now.getMonth() + 1).padStart(2, "0") +
				"-" +
				String(now.getDate()).padStart(2, "0");

			let plannedWorkTime = 0;

			rsc.shift.forEach((day) => {
				const targetDate = this.getFormatDate(day.target_date.date);

				if (targetDate < today) return;
				if (targetDate === today && todayWorkExists) return;
				if (!day.workday_flg) return;

				const worktime = Number(rsc.planned_working_time || 0);

				plannedWorkTime = this.addWorkTime(plannedWorkTime, worktime);

				// 週の開始日（月曜日）を取得
				const date = new Date(targetDate + "T00:00:00");
				date.setDate(date.getDate() - ((date.getDay() + 6) % 7));

				const weekStart =
					date.getFullYear() +
					"-" +
					String(date.getMonth() + 1).padStart(2, "0") +
					"-" +
					String(date.getDate()).padStart(2, "0");

				// 週別予定勤務時間
				weeklyPlanned[weekStart] = this.addWorkTime(
					weeklyPlanned[weekStart] || 0,
					worktime,
				);
			});

			return plannedWorkTime;
		},

		getWeeklyOverSummary(rsc, type) {
			const data = this.staffWorkTimeMap[rsc.staff_no];

			if (!data || data.weekly_standard_working_time == null) {
				return "";
			}

			const standard = Number(data.weekly_standard_working_time);

			const weeks = new Set([
				...Object.keys(data.weekly_actual),
				...Object.keys(data.weekly_planned),
				...Object.keys(data.weekly_other_planned),
			]);

			const messages = [];

			[...weeks].sort().forEach((week) => {
				const actual = data.weekly_actual[week] || 0;
				const planned = data.weekly_planned[week] || 0;
				const other = data.weekly_other_planned[week] || 0;

				let worktime = 0;

				switch (type) {
					case "actual":
						worktime = this.addWorkTime(actual, 0);
						break;

					case "other":
						worktime = this.addWorkTime(other, 0);
						break;

					case "planned":
						worktime = this.addWorkTime(planned, 0);
						break;

					case "estimated":
						worktime = this.addWorkTime(
							this.addWorkTime(this.addWorkTime(actual, planned), other),
							actual,
						);
						break;
				}

				if (worktime > standard) {
					// 超過時間も6進数形式で計算
					const toUnits = (value) => {
						const num = Number(value);
						return (
							Math.floor(num) * 6 +
							Math.round((num - Math.floor(num)) * 10)
						);
					};

					const diff = toUnits(worktime) - toUnits(standard);
					const over = Math.floor(diff / 6) + (diff % 6) / 10;

					messages.push(
						`${week}～：${worktime.toFixed(1)}時間（+${over.toFixed(1)}時間）`,
					);
				}
			});

			return messages.join("\n");
		},

		showWorkTimePopover(event, rsc, type) {
			const summary = this.getWeeklyOverSummary(rsc, type);

			if (!summary) {
				// console.log(type);
				return;
			}

			const element = event.currentTarget;

			const popover = new bootstrap.Popover(element, {
				trigger: "manual",
				placement: "top",
				html: true,
				customClass: "worktime-popover",
				title: "週基準勤務時間を超過",
				content: summary.replace(/\n/g, "<br>"),
			});

			popover.show();
		},

		hideWorkTimePopover(event) {
			const popover = bootstrap.Popover.getInstance(event.currentTarget);

			if (popover) {
				popover.dispose();
			}
		},

		/**
		 * 必要能力PTクリア
		 */
		clearAbilityPt() {
			// 入力PTクリア
			this.shiftResource.forEach((ability) => {
				ability.shift.forEach((v) => {
					v.input_ability_pt = 0;
				});
			});

			// 勤務フラグもクリア
			this.staffResource.forEach((staff) => {
				staff.shift.forEach((v) => {
					v.workday_flg = false;
				});
			});
		},

		/**
		 * 対象能力のスタッフ数を返却
		 *
		 * @param {number} aCD 能力CD
		 * @returns
		 */
		getStaffCnt(aCD) {
			let staff = this.staffResource.filter((s) => s.ability_cd === aCD);

			return staff.length;
		},

		/**
		 * 曜日セルのクラス名を返却
		 *
		 * @param {object} cell
		 * @returns
		 */
		getWeekCssClassName(cell) {
			if (cell.week_type_cd == 2) {
				return "sat";
			}

			if (cell.week_type_cd == 3) {
				return "sun";
			}

			if (cell.week_type_cd == 9) {
				return "sp";
			}

			return "";
		},

		/**
		 * リソースセルのクラス名を返却
		 *
		 * @param {object} cell
		 * @returns
		 */
		getRscCssClassName(cell) {
			// 全て（必要値も入力値も）がゼロなら
			if (cell.require_ability_pt == 0 && cell.input_ability_pt == 0) {
				return "zero";
			}

			// 超過している場合
			if (cell.input_ability_pt > cell.require_ability_pt) {
				return "over";
			}

			// 満たしている場合
			if (cell.input_ability_pt == cell.require_ability_pt) {
				return "full";
			}

			// 満たしていない場合
			return "";
		},

		/**
		 * スタッフセルのクラス名を返却
		 *
		 * @param {object} cell
		 * @param {boolean} twiceFlg
		 * @returns
		 */
		getStaffCssClassName(cell, twiceFlg) {
			let className = "";

			// 勤務日
			if (cell.workday_flg) {
				className += " work";
			}

			// 希望休
			if (cell.requestday_flg) {
				className += " requestday";
			}

			// 固定休
			if (cell.holiday_flg) {
				className += " holiday";
			}

			if (twiceFlg && cell.other_works > 1) {
				// 1日2回を満たしている
				className += " other";
			} else if (!twiceFlg && cell.other_works > 0) {
				// 1日1回を満たしている
				className += " other";
			} else if (
				twiceFlg &&
				cell.other_works < 2 && //もともと超過していたもの→赤のままにしたいので避ける
				cell.other_works + cell.present_works > 2 // 現在の画面上でポチポチして超過した場合
			) {
				className += " alert";
			} else if (
				!twiceFlg &&
				cell.other_works < 1 && //もともと超過していたもの→赤のままにしたいので避ける
				cell.other_works + cell.present_works > 1 //現在の画面上でポチポチした分を考慮
			) {
				className += " alert";
			}

			return className;
		},

		/**
		 * 表示する曜日名を返却（未使用）
		 *
		 * @param {object} cell
		 * @returns
		 */
		getWeekName(cell) {
			let name = "";

			// 通常曜日
			name = this.getFormatDate(cell.target_date.date, "w");

			if (cell.week_type_cd == 9) {
				name = "特";
			}

			return name;
		},

		/**
		 * 結果モーダルを開く
		 *
		 * @param {number} status 結果
		 * @param {string} message メッセージ
		 */
		openResultModal(status, message = "") {
			if (status == STATUS.SUCCESS) {
				this.resultModal.success = true;
				this.resultModal.title = "成功";
				this.resultModal.message = message;

				let rev = this.isEdit ? this.selectedRev : this.maxRev + 1;
				this.resultModal.url1 =
					ROOT +
					"shift/edit/" +
					this.selectedYm +
					"/" +
					this.selectedTypeCD +
					"/" +
					rev;
				this.resultModal.url2 =
					ROOT +
					"shift/detail/" +
					this.selectedYm +
					"/" +
					this.selectedTypeCD +
					"/" +
					rev;
			} else if (status == STATUS.ERROR) {
				this.resultModal.success = false;
				this.resultModal.title = "エラー";
				this.resultModal.message = message;
			} else if (status == STATUS.FAILED) {
				this.resultModal.success = false;
				this.resultModal.title = "通信エラー";
				this.resultModal.message = "通信に失敗しました。";
			}

			// モーダル開く
			this.resultModal.open = true;
		},

		/**
		 * 結果モーダルを閉じる
		 */
		closeResultModal() {
			// モーダル閉じる
			this.resultModal.open = false;

			// 初期化
			this.resultModal.success = false;
			this.resultModal.title = null;
			this.resultModal.message = null;
			this.resultModal.url1 = null;
			this.resultModal.url2 = null;
		},

		/**
		 * 初期化
		 */
		init() {
			this.maxRev = 0;
			this.assign_method = 0;

			this.shiftResource = [];
			this.staffResource = [];
			this.weekResource = [];
			this.presentWorks = [];

			this.autoCreateResult.success = false;
			this.autoCreateResult.message = null;
			this.autoCreateResult.optimal = false;
		},

		/**
		 * 年月設定
		 */
		setDefaultYm() {
			this.yearMonth = [];

			// 今月～2ヶ月後までの年月を設定
			let now = new Date();

			for (let i = 1; i <= 3; i++) {
				let year = now.getFullYear();
				let month = now.getMonth();

				// 数字6桁で詰める
				let ym = `${year}${("00" + (month + 1)).slice(-2)}`;
				this.yearMonth.push(ym);

				now.setMonth(month + 1);
			}

			// 初期表示は次月
			this.selectedYm = this.yearMonth[1];
		},

		/**
		 * flatpickr設定
		 */
		setPickrDate() {
			let firstDay = this.shiftResource[0].shift[0].target_date.date;
			let lastDay = this.shiftResource[0].shift.at(-1).target_date.date;

			// 初期値を設定
			this.pickrDate = firstDay;

			// 選択可能範囲を設定
			this.pickrConfig.minDate = firstDay;
			this.pickrConfig.maxDate = lastDay;
		},

		/**
		 * フォーマット日付を返却
		 *
		 * @param {*} date
		 * @param {string} format
		 * @returns
		 */
		getFormatDate(date, format = "Y-m-d") {
			if (!date) {
				return "";
			}

			// 数字8桁だとDateオブジェクトが作成できないので
			if (date.toString().search("[-/]") == -1) {
				date =
					date.substring(0, 4) +
					"-" +
					date.substring(4, 6) +
					"-" +
					date.substring(6);
			}

			// 基本的にPHPと同じ形式にしてます
			// 必要なフォーマットは随時追加してください
			// 他にいい方法があれば...

			// Y - 年（数字4桁）
			// n - 月（数字1桁）
			// m - 月（数字2桁）
			// j - 日（数字1桁）
			// d - 日（数字2桁）
			// w - 曜日（数字1桁）

			let ymd = new Date(date);

			let Y = ymd.getFullYear();
			let n = ymd.getMonth() + 1;
			let m = ("00" + n).slice(-2);
			let j = ymd.getDate();
			let d = ("00" + j).slice(-2);
			let w = this.eWeek[ymd.getDay()];

			if (format == "Y") return Y;
			if (format == "n") return n;
			if (format == "m") return m;
			if (format == "j") return j;
			if (format == "d") return d;
			if (format == "w") return w;

			if (format == "Y年m月") return `${Y}年${m}月`;
			if (format == "Y年m月d日") return `${Y}年${m}月${d}日`;
			if (format == "Y年m月d日（w）") return `${Y}年${m}月${d}日（${w}）`;

			if (format == "Y-m-d") return ymd.toLocaleDateString("sv-SE"); // sv-SEロケールはYYYY-MM-DD形式の日付文字列を戻す

			return date;
		},
	},
});

// コンポーネント追加
app.component("change-resource-modal", components.changeResourceModal);
app.component("input-number-only", components.inputNumberOnly);
app.component("flat-pickr", VueFlatpickr.default);

// app.directive('input-number-only', directives.inputNumberOnly);

app.mount("#app");
