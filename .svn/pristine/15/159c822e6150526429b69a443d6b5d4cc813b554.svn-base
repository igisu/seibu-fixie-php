<?php

/*
	カスタムモーダル
	基本形
*/

?>

<div v-bind:class="['custom-modal', resultModal.success ? 'success' : 'error', {open: resultModal.open}]" v-cloak>
	<div class="custom-modal-block">
		<div class="custom-modal-header">
			<h3>{{ resultModal.title }}</h3>
		</div>
		<div class="custom-modal-body">
			<div v-html="resultModal.message"></div>
		</div>
		<div v-if="resultModal.success" class="custom-modal-footer justify-content-between">
			<a class="btn btn-success" v-bind:href="resultModal.url1">編集へ</a>
			<a class="btn btn-dark" v-bind:href="resultModal.url2">詳細へ</a>
		</div>
		<div v-else class="custom-modal-footer justify-content-center">
			<button class="btn btn-secondary" v-on:click="closeResultModal()">閉じる</button>
		</div>
	</div>
</div>