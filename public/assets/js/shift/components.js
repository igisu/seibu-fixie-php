/**
 * コンポーネント
 */
const components = {
	/**
	 * リソース変更モーダル
	 */
	changeResourceModal: {
		data() {
			return {
				visible: false,

				abilityName: "",

				targetStaffList: [],

				checkedStaffList: [],

				selectedAbilityCd: null,
			};
		},

		props: {
			// HTML内のケバブケース(ハイフン区切り) → Vue.jsがキャメルケースに変換してくれる
			// 統一する場合はスネークケースで

			/**
			 * 親の changeResourceModal を受取
			 */
			modal: Object,

			/**
			 * 親の weekResource を受取
			 */
			weekResource: Array,
		},

		computed: {},

		watch: {},

		methods: {
			/**
			 * 取得ボタン
			 */
			onClickResource() {
				// 対象曜日タイプのリソースを取得
				let index = this.weekResource.findIndex(
					(v) => v.cd == this.modal.weekTypeCD,
				);

				if (index < 0) return;

				// 中身が同じ配列をそのまま代入（this.modal.resourceList = this.weekResource[index].resource_list）すると
				// 入力した際に参照元（this.weekResource）の値も変更されてしまうのでループで1つずつ詰める
				this.weekResource[index].resource_list.forEach((ability) => {
					// 対象能力のリソースを取得
					let aIndex = this.modal.resourceList.findIndex(
						(v) => v.ability_cd == ability.ability_cd,
					);

					if (aIndex < 0) return;

					// 変更リソースを設定
					this.modal.resourceList[aIndex].require_resource =
						ability.require_resource;
				});
			},

			/**
			 * 変更ボタン
			 */
			onClickEdit() {
				// 親に変更したリソースを渡す
				this.$emit("setChangeResource", this.modal, this.checkedStaffList);
				// チェックリストをクリア
				this.checkedStaffList = [];

				// スタッフリストを非表示にして閉じる
				this.visible = false;
				// モーダル閉じる
				this.modal.open = false;
			},

			/**
			 * スタッフ取得ボタン
			 */
			onClickGetStaff(rsc) {
				// 取得された能力CDから、該当スタッフを取得
				this.targetStaffList = [];

				let targetList = [];
				for (let i = 0; i < staffList.length; i++) {
					if (
						staffList[i].ability_cd == rsc.ability_cd &&
						staffList[i].can_work
					) {
						targetList.push(staffList[i]);
					}
				}

				this.selectedAbilityCd = rsc.ability_cd;
				this.targetStaffList = targetList;
				this.abilityName = rsc.ability_name;
				this.visible = true;
			},

			/**
			 * キャンセルボタン
			 */
			onClickCancel() {
				// スタッフリストを非表示にしてモーダル閉じる
				this.visible = false;
				this.modal.open = false;
			},
		},

		template: `
		<div class="custom-modal open" id="modal-change-resource">
			<div class="d-flex">
         	<div class="custom-modal-block">
         	   <div class="custom-modal-header">
         	      <h3>{{ modal.formatDate }} リソース変更</h3>
         	   </div>
         	   <div class="custom-modal-body">
				      <div>
         	      	<table class="table-input-resource">
         	      	   <tbody>
         	      	      <tr>
         	      	         <th>曜日タイプ</th>
         	      	         <td>
         	      	            <div class="input-group input-group-sm input-group-week-type">
         	      	               <select class="form-select form-select-sm" v-model="modal.weekTypeCD">
         	      	                  <option v-for="type in weekResource" v-bind:value="type.cd">{{ type.name }}</option>
         	      	               </select>
         	      	               <button class="btn btn-outline-dark" v-on:click="onClickResource()">取得</button>
         	      	            </div>
         	      	         </td>
         	      	      </tr>
         	      	      <tr v-for="rsc in modal.resourceList" :class="{ 'bg-primary-subtle': selectedAbilityCd === rsc.ability_cd }">
         	      	         <th>{{ rsc.ability_name }}</th>
         	      	         <td>
         	      	            <div class="d-flex justify-content-between"> 
         	      	               <div class="input-group input-group-sm input-group-resource">

         	      	                     <input-number-only
         	      	                        v-bind:number-value="rsc.require_resource" 
         	      	                        v-on:change-value="rsc.require_resource = $event" />

         	      	                  <span class="input-group-text">人</span>
         	      	               </div>
         	      	               <button class="btn btn-dark btn-sm" v-on:click="onClickGetStaff(rsc)">スタッフ表示</button>
         	      	            </div>
         	      	         </td>
         	      	      </tr>
         	      	   </tbody>
         	      	</table>
						</div>
         	   </div>
         	   <div class="custom-modal-footer justify-content-between">
         	      <button class="btn btn-outline-secondary" v-on:click="onClickCancel()">キャンセル</button>
         	      <button class="btn btn-success" v-on:click="onClickEdit()">変更</button>
         	   </div>
         	</div>
				<div class="card card-workable-staff" v-show="visible">
					<table class="table table-borderless">
						<tbody>
							<tr>
								<td class="ability-name">{{abilityName}}</td>
								<td></td>
								</tr>
							<tr>
								<td class="workable-staff-title">勤務可能スタッフ</td>
								<td></td>
							</tr>
							<tr v-for="staff in targetStaffList" class="workable-staff-item">
								<td class="workable-staff-name">
									{{ staff.staff_name }}
								</td>
								<td>
										<input
										class="form-check-input" 
										type="checkbox"
										:value="{
        									staffNo: staff.staff_no,
        									abilityCd: staff.ability_cd,
											abilityPt : staff.ability_pt,
											targetDate: modal.formatDate,
      								}"
										v-model="checkedStaffList"
										>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
      </div>
		`,
	},

	/**
	 * 数値入力 input
	 */
	inputNumberOnly: {
		data() {
			return {
				/**
				 * propsはreadonlyなので表示用を作成
				 */
				displayValue: this.numberValue,
			};
		},

		props: {
			numberValue: {
				required: true,
			},
		},

		watch: {
			numberValue: function (_newVal) {
				this.displayValue = _newVal;
			},
		},

		methods: {
			onChangeValue(e) {
				//半角へ変換
				const halfVal = e.target.value.replace(
					/[！-～]/g,
					function (tmpStr) {
						// 文字コードをシフト
						return String.fromCharCode(tmpStr.charCodeAt(0) - 0xfee0);
					},
				);

				//不要な文字を除去
				let val = halfVal.replace(/[^0-9]/g, "");

				//空文字だったら0変換
				this.displayValue = val ? val : 0;

				//親へ通知
				this.$emit("changeValue", this.displayValue);
			},
		},

		template: `
      <input
         type="text"
         class="form-control"
         v-model="displayValue"
         v-on:change="onChangeValue($event)"
         maxlength="3">
		`,
	},
};

/**
 * カスタムディレクティブ
 */
const directives = {
	// 使いたかったけど挙動がおかしい？ので未使用
	/**
	 * v-input-number-only
	 */
	// inputNumberOnly: {
	//    mounted(el, binding, vnode) {
	//       el.addEventListener("change", (e) => {
	//          //半角へ変換
	//          const halfVal = e.target.value.replace(/[！-～]/g, function (tmpStr) {
	//             // 文字コードをシフト
	//             return String.fromCharCode(tmpStr.charCodeAt(0) - 0xfee0);
	//          });
	//          //不要な文字を除去
	//          let val = halfVal.replace(/[^0-9]/g, "");
	//          //空文字だったら0を入れる
	//          e.target.value = val ? val : 0;
	//       });
	//    },
	// },
};
