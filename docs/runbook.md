# 起動・検証手順（未検証）

このrepoはFIXIE（FEAT-001〜004）の実行環境・手順を管理する。Personal側の手順は結合テストの参照のみ。相手repoの実行環境を推測で転記しない。

## 準備

両repoのmain基点と承認済みdocs版を確認。PHP/Composer/CI4/DBの実バージョンと必要拡張、既存README、composer.json、phpunit設定、CSSコンパイル方法を調査。実DBの資格情報をGitに置かず、隔離DBを用意する。php spark serve等は既存環境で成立するか確認後採用。ポート・起動方法は未確定。

## 手動確認

1. FIXIEログイン→スタッフ一覧、初期ON・明示OFF・ページングを確認。全取得・件数でdisabled_flg=0のみ。
2. 月別勤務時間一覧を30行程度で開き、スクロール・多月・幅変更で2段ヘッダ確認。
3. 隔離DBで対象スタッフ付きシフトを公開し、公開revの有効対象人数と未読行数を照合（無効・マスタ不在は除外）。
4. Personalで本人・別スタッフをログインし、お知らせ確認、再読込、再ログイン。別スタッフに影響なし。指定文言（月2桁・半角空白・タイプ名に「」・句点なし、初回/再公開共通）を確認し、確認ボタン押下のみ非同期POST、DB更新成功後に上方フェード・詰め表示・最後の欄非表示、失敗時は残る。別rev公開と二重送信・通知途中失敗のrollbackも確認。

## 自動テスト

既存composer/phpunitコマンドを確認し、lint、PHP単体/CI4結合、隔離DB、ブラウザ（Chromium等）で必要ケースを実行。CI定義がなければ承認済み範囲で追加を検討。外部連携はモックと実接続を区別。具体的コマンドは実環境調査後に追記。全テストNOT_RUN。

### FEAT-002 のブラウザ検証環境

PHP 8.3.6、Node.js 24、Chromium 156で確認した。月別一覧のスタイルは `public/assets/scss/pages/worktime/_monthly.scss` を編集し、配布時は既存の `style.scss` からCSSを生成する。ブラウザテストでは一時ディレクトリにコンパイルする。リポジトリに含まれないBootstrapとFlatpickrはブラウザフィクスチャで指定バージョンを供給する。

```sh
composer install --no-interaction --prefer-dist
composer test -- --no-coverage
npm install --prefix /tmp/fixie-browser playwright-core@1.61.1 bootstrap@5.3.3 flatpickr@4.6.13 sass@1.109.0
/tmp/fixie-browser/node_modules/.bin/sass --style=compressed --no-source-map public/assets/scss/style.scss /tmp/fixie-browser/style.min.css
php -S 127.0.0.1:8312 -t public tests/browser/worktime-fixture.php
```

別ターミナルで `FIXIE_BROWSER_CSS=/tmp/fixie-browser/style.min.css CHROMIUM_BIN=/usr/bin/chromium NODE_PATH=/tmp/fixie-browser/node_modules node tests/browser/worktime-sticky.cjs` を実行する。フィクスチャは通常の月別ビューを架空データで描画し、DB・外部勤怠APIを利用しない。

利用者確認では、ログイン済み検証環境の月別勤務時間一覧で30人以上を表示する。中間と末尾で2段のラベルがナビまたは本文に覆われず、狭幅で左右に動かしても月列と本文が揃うことを確認する。0/1人、拡大表示、日別リンクを開く操作、警告色も確認する。

## 展開

本番DDLは人間承認、バックアップ、DB契約先行、両アプリの整合するPRをレビューして反映。ロールバックは通知履歴保護を前提に別計画。

### FEAT-001 再実装の検証

PHP 8.3 と intl・mbstring・sqlite3 を用意し、`composer install --no-interaction --prefer-dist` と `composer test -- --no-coverage` を実行する。PHP 8.3.6 の隔離SQLiteで6テスト・35アサーションを確認した。

ログイン後、スタッフ一覧で名前・チェック・ソートを指定して2ページ目から詳細を開く。ブラウザの「戻る」で同じ条件とページに戻ることを確認する。詳細画面内の一覧ボタンは初期状態から表示する。次は詳細から別画面へ進み、メニューから一覧を開いて初期ON・名前未指定・既定ソート・1ページ目を確認する。クリアも同じ初期状態になる。担当なしと無効スタッフを含む架空データで件数も照合する。

### 通知テーブルの隔離検証

隔離 MariaDB の `fixie_notifications_test` に検証専用の `fixie_test` ユーザーを用意する。CIのサービス定義と同じ設定で起動し、`FIXIE_NOTIFICATION_TEST_PORT=<ループバックの隔離DBポート> composer test -- --no-coverage tests/mysql` で検証する。テストは架空テーブルを作成し、後処理で削除するため、検証専用DBで実行する。

- テーブルがない環境は `app/Database/Schema/t_staff_notifications.sql` を使用する。
- 添付SQLの定義で作成済みで、未確認索引がない環境は `app/Database/Schema/upgrade_t_staff_notifications_v06.sql` を使用する。適用前にカラム・主キー・索引を照合する。
- 共通スキーマに一度適用し、両アプリから同じテーブルが見えることを確認する。適用後は既存行と確認日時を比較し、ソースコードが指定した新規IDで登録できることを隔離DBで確認する。

### 公開と通知の隔離検証

FEAT-003を先に適用する。FIXIEの公開接続は同じ書き込みDBサーバーを利用する。採番ロックは接続とサーバーに紐づくため、複数の独立した書き込みサーバーへ分散する構成では展開前に直列化方式を再確認する。

隔離DBの月別シフトで、有効3人（業務重複あり・割当なしを含む）と無効・不在スタッフを用意して公開する。有効3人に指定文言の未読通知が1行ずつ作成され、IDが既存の最大値の次から増えることを確認する。同じリビジョンをもう一度公開して件数を比較し、別リビジョンへ切り替えて元に戻すと旧通知が残り、新しい通知が追加されることを確認する。障害注入と並行公開は上記の `tests/mysql` を使用する。Personalの実画面での選択・確認は同一隔離スキーマを接続し、実装側PRと合わせて行う。
