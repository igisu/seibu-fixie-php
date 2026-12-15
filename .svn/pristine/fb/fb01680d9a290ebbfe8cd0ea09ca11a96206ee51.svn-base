<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$shiftTypeList = $page['shiftTypeList'];

?>

<div id="app" v-cloak>

	<div v-if="autoCreateResult.success" v-bind:class="['auto-create-result-message', {optimal: autoCreateResult.optimal}]">
		{{ autoCreateResult.message }}
	</div>

	<article id="shift-add">

		<p>対象月とタイプを選択してシフトを表示してください。</p>

		<div class="d-flex justify-content-between align-items-center gap-3 pb-3">

			<div class="block-shift-header">
				<div class="input-group input-group-sm">
					<span class="input-group-text">対象月</span>
					<select class="form-select" v-model="selectedYm" v-bind:disabled="isShow">
						<option v-for="ym in yearMonth" v-bind:value="ym">{{ getFormatDate(ym + '01', 'Y年m月') }}</option>
					</select>
					<span class="input-group-text">タイプ</span>
					<select class="form-select" v-model="selectedTypeCD" v-bind:disabled="isShow">

						<option value="">未選択</option>

						<?php foreach ($shiftTypeList as $v) : ?>

							<option value="<?php echo $v->shift_type_cd; ?>"><?php echo $v->shift_type_name; ?></option>

						<?php endforeach; ?>

					</select>
					<span class="input-group-text">最新リビジョン</span>
					<input type="text" class="form-control input-max-rev" v-bind:value="maxRevText" disabled>
					<span class="input-group-text">割当方法</span>
					<input type="text" class="form-control input-assign-method" v-bind:value="assignMethodText" disabled>

					<button class="btn btn-sm btn-outline-primary" type="button" v-on:click="onClickShow()" v-bind:disabled="!isSelected || isShow">表示</button>
					<button class="btn btn-sm btn-outline-secondary" type="button" v-on:click="onClickClear()">クリア</button>
				</div>
			</div>

			<div v-if="isShow && revMessage" class="first-rev-message">
				{{ revMessage }}
			</div>

			<div class="shift-operation ms-auto">
				<button class="btn btn-sm btn-dark" type="button" v-on:click="onClickAutoCreate()" v-bind:disabled="!isShow">自動生成</button>
				<button class="btn btn-sm btn-primary" type="button" v-on:click="onClickAdd()" v-bind:disabled="!isShow">登録</button>
			</div>

		</div>

		<div class="shift-calendar" v-if="shiftResource.length > 0 || staffResource.length > 0">

			<div class="block-shift-name d-flex gap-3 pb-3">
				<div class="input-group input-group-sm">
					<span class="input-group-text">シフト名</span>
					<input type="text" class="form-control input-shift-name" maxlength="35" v-model="shiftName" autofocus>
				</div>
			</div>

			<table class="table-shift-add">
				<thead>

					<tr>
						<td rowspan="2" colspan="3" class="cell-space"></td>
						<td
							v-for="d in shiftResource[0].shift"
							v-bind:class="['cell-d', getWeekCssClassName(d), { 'cell-today': isToday(d.target_date.date) }]"
							v-on:click="onClickDayCell(d)">
							{{ getFormatDate(d.target_date.date, 'j') }}
						</td>
						<td class="text-center cell-actual" rowspan="2">実働</td>
						<td class="text-center cell-other-shift" rowspan="2">他シフト予定</td>
						<td class="text-center cell-planned" rowspan="2">予定</td>
						<td class="text-center cell-estimated" rowspan="2">推定</td>
					</tr>

					<tr>
						<td
							v-for="d in shiftResource[0].shift"
							v-bind:class="['cell-w', getWeekCssClassName(d), { 'cell-today': isToday(d.target_date.date) }]">
							{{ getFormatDate(d.target_date.date, 'w') }}
						</td>
					</tr>

					<tr v-for="(rsc, i) in shiftResource">

						<td
							v-if="(i == 0)"
							class="cell-title"
							v-bind:rowspan="shiftRscCnt"
							colspan="2">
							<span class="vertical-title">必要リソース</span>
						</td>

						<td class="cell-ability-name">{{ rsc.ability_name }}</td>

						<td
							v-for="d in rsc.shift"
							v-bind:class="['cell-r', getRscCssClassName(d), { 'cell-today': isToday(d.target_date.date) }]">
							{{ d.require_resource }}
						</td>

						<template v-if="i == 0">
							<td :rowspan="shiftRscCnt"></td>
							<td :rowspan="shiftRscCnt"></td>
							<td :rowspan="shiftRscCnt"></td>
							<td :rowspan="shiftRscCnt"></td>
						</template>
					</tr>

				</thead>
				<tbody>

					<tr v-for="(rsc, i) in staffResource">

						<td
							v-if="(i == 0)"
							class="cell-title-staff-list"
							v-bind:rowspan="staffRscCnt">
							<span class="vertical-title">対応スタッフ</span>
						</td>

						<td
							v-if="(i == 0 || rsc.ability_cd != staffResource[i-1].ability_cd)"
							class="cell-ability-name"
							v-bind:rowspan="getStaffCnt(rsc.ability_cd)">
							{{ rsc.ability_name }}
						</td>

						<td class="cell-staff-name">
							{{ rsc.staff_name }}　{{ rsc.ability_pt }}　
							<small class="text-muted">pt</small>
							<i v-if="Number(rsc.attendance_staff_exist) === 1"
								class="bi bi-link-45deg text-primary ms-1"
								title="勤怠スタッフ連携あり"></i>
						</td>

						<td
							v-for="d in rsc.shift"
							class="cell-working"
							v-bind:class="['cell-d', getStaffCssClassName(d, rsc.twice_work_flg), { 'cell-today': isToday(d.target_date.date) }]"
							v-on:click="onClickStaffCell(rsc, d)">
							{{ d.workday_flg ? "〇" : "" }}
						</td>

						<td class="text-center cell-worktime"
							:class="{ 'cell-worktime-alert': staffWorkTimeMap[rsc.staff_no]?.actual_over }"
							@mouseenter="showWorkTimePopover($event, rsc, 'actual')"
							@mouseleave="hideWorkTimePopover($event)">
							{{ (staffWorkTimeMap[rsc.staff_no]?.worktime ?? 0).toFixed(1) }}
						</td>

						<td class="text-center cell-worktime"
							:class="{ 'cell-worktime-alert': staffWorkTimeMap[rsc.staff_no]?.other_planned_over }"
							@mouseenter="showWorkTimePopover($event, rsc, 'other')"
							@mouseleave="hideWorkTimePopover($event)">
							{{ (staffWorkTimeMap[rsc.staff_no]?.other_shift_planned_work_time ?? 0).toFixed(1) }}
						</td>

						<td class="text-center cell-worktime"
							:class="{ 'cell-worktime-alert': staffWorkTimeMap[rsc.staff_no]?.planned_over }"
							@mouseenter="showWorkTimePopover($event, rsc, 'planned')"
							@mouseleave="hideWorkTimePopover($event)">
							{{ (staffWorkTimeMap[rsc.staff_no]?.monthly_planned_work_time ?? 0).toFixed(1) }}
						</td>

						<td
							class="text-center cell-worktime"
							:class="{ 'cell-worktime-alert': staffWorkTimeMap[rsc.staff_no]?.estimated_over }"
							@mouseenter="showWorkTimePopover($event, rsc, 'estimated')"
							@mouseleave="hideWorkTimePopover($event)">
							{{ (staffWorkTimeMap[rsc.staff_no]?.estimated_work_time ?? 0).toFixed(1) }}
						</td>

					</tr>

				</tbody>
			</table>

			<div class="d-flex justify-content-end gap-3">
				<div class="form-check constraint-apply">
					<div class="constraint-title">シフト自動生成　ルール</div>

					<div class="form-check form-switch">
						<input
							type="checkbox"
							class="form-check-input"
							id="weeklyWorkingTimeConstraint"
							v-model="constraints.weekly_working_time">

						<label
							class="form-check-label"
							for="weeklyWorkingTimeConstraint">
							週の勤務時間を考慮する
						</label>
					</div>

					<div class="form-check form-switch">
						<input
							type="checkbox"
							class="form-check-input"
							id="consecutiveWorkConstraint"
							v-model="constraints.consecutive_work_limit">

						<label
							class="form-check-label"
							for="consecutiveWorkConstraint">
							連続勤務を5日以内にする
						</label>
					</div>

					<div class="form-check form-switch">
						<input
							type="checkbox"
							class="form-check-input"
							id="fixedHolidayConstraint"
							v-model="constraints.fixed_holiday">

						<label
							class="form-check-label"
							for="fixedHolidayConstraint">
							固定休を反映する
						</label>
					</div>

					<div class="form-check form-switch">
						<input
							type="checkbox"
							class="form-check-input"
							id="requestedHolidayConstraint"
							v-model="constraints.requested_holiday">

						<label
							class="form-check-label"
							for="requestedHolidayConstraint">
							希望休を反映する
						</label>
					</div>

					<div class="form-check form-switch">
						<input
							type="checkbox"
							class="form-check-input"
							id="exclusionConstraint"
							v-model="constraints.exclusion">

						<label
							class="form-check-label"
							for="exclusionConstraint">
							スタッフ相性を考慮する
						</label>
					</div>

					<div class="form-check form-switch">
						<input
							type="checkbox"
							class="form-check-input"
							id="dailyWorkLimitConstraint"
							v-model="constraints.daily_work_limit">

						<label
							class="form-check-label"
							for="dailyWorkLimitConstraint">
							スタッフの勤務回数の上限を守る
						</label>
					</div>

					<div class="form-check form-switch">
						<input
							type="checkbox"
							class="form-check-input"
							id="weeklyWorkdayConstraint"
							v-model="constraints.weekly_workday">

						<label
							class="form-check-label"
							for="weeklyWorkdayConstraint">
							週の勤務日数を考慮する
						</label>
					</div>

					<div class="form-check form-switch">
						<input
							type="checkbox"
							class="form-check-input"
							id="requireResourceConstraint"
							v-model="constraints.require_resource">

						<label
							class="form-check-label"
							for="requireResourceConstraint">
							必要人数を考慮する
						</label>
					</div>

				</div>


				<div class="block-shift-remark">
					<div class="remark-container d-inline-block">
						<div class="remark-title">シフト表　凡例</div>
						<div class="remark-work">勤務日</div>
						<div class="remark-holiday">固定休曜日</div>
						<div class="remark-request-holiday">希望休</div>
						<div class="remark-present-over">登録中シフト内で勤務回数が超過</div>
						<div class="remark-present-other-over">他のシフトでの勤務回数が上限に到達</div>
					</div>
				</div>
			</div>



		</div>

		<change-resource-modal
			v-show="changeResourceModal.open"
			v-bind:modal="changeResourceModal"
			v-bind:week-resource="weekResource"
			v-on:set-change-resource="setChangeResource">
		</change-resource-modal>

	</article>

	<?= $this->include('loader/cube_grid'); ?>

	<?= $this->include('modal/result'); ?>

</div>

<script>
	const PYTHON_API_URL = '<?= $page['pythonApiUrl']; ?>';
	const ATTENDANCE_API_URL = '<?= $page['attendanceApiUrl']; ?>';
	const TARGET_TYPE = '<?= $page['type']; ?>';
</script>

<script src="<?= site_url('assets/js/shift/components.js'); ?>"></script>
<script src="<?= site_url(uGetFileTimestamp('assets/js/shift/add.js')); ?>"></script>

<?php
$this->endSection();
