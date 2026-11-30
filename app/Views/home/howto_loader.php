<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

?>

<article id="home-index">

	<h2 class="block-title">ローダーの使い方</h2>
	<p>詳しくはソースを見てください。</p>

	<div class="mb-3">
		<button
			class="btn btn-sm btn-dark"
			id="btn-loader-open">
			全画面ローダー起動
		</button>
	</div>

	<div class="d-flex align-items-center gap-2 mb-3">
		ブロックローダー起動　ここらへんをおして→ <div class="loader"></div>
	</div>

	<div class="mb-3">
		<button
			class="btn btn-sm btn-dark btn-loader"
			id="btn-in-loader">
			ボタン内ローダー
		</button>

	</div>

	<div>
		<button
			class="btn btn-sm btn-primary"
			id="btn-custom-modal-open">カスタムモーダル起動</button>
	</div>

</article>

<?= $this->include('loader/cube_grid'); ?>

<?= $this->include('modal/normal'); ?>

<script>
	/**
	 * ローダーの使い方
	 * 
	 * 設置方法
	 * 
	 * ■全画面ローダーの場合
	 * 	下記のように画面内にローダー本体を呼び出します。
	 * 	echo $this->include('loader/cube_grid');
	 * 	※実体はViews/loader/の中にあります。
	 * 
	 * ■ブロックローダーの場合
	 * 	<div class="loader"></div>を記述します。
	 * 
	 * ■ボタン内ローダーの場合
	 * 	ボタン等のタグに下記のクラス名を記述します。
	 * 	btn-loader
	 * 
	 * 起動方法
	 * 	形に関係なく、class名「open」を付与します。
	 * 
	 */

	//全画面ローダー
	const loader = document.getElementById('loader');
	const btnLoaderOpen = document.getElementById('btn-loader-open');

	//ローダー開く（クラス名「open」を付与）
	btnLoaderOpen.addEventListener('click', () => {
		loader.classList.add('open');
	});

	//ローダー閉じる（クラス名「open」を除去）
	loader.addEventListener('click', () => {
		loader.classList.remove('open');
	});

	//ブロックローダー
	const blockLoader = document.querySelector('.loader');

	blockLoader.addEventListener('click', (e) => {
		e.target.classList.toggle('open');
	});

	//ボタン内ローダー
	const btnInLoader = document.getElementById('btn-in-loader');
	btnInLoader.addEventListener('click', (e) => {
		e.target.classList.toggle('open');
	});


	//モーダル起動
	const btnModalOpen = document.getElementById('btn-custom-modal-open');
	const customModal = document.querySelector('.custom-modal');
	btnModalOpen.addEventListener('click', (e) => {
		customModal.classList.add('open');
	});
</script>

<?php
$this->endSection();
