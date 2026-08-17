# 株式会社JSD テーマ（WordPress）

白ベース × レッドアクセントの派遣会社向けテーマです。

## インストール

1. WordPress 管理画面 →「外観」→「テーマ」→「新規追加」→「テーマのアップロード」
   （URL: `/wp-admin/theme-install.php`）
2. `jsd-theme.zip` を選択して「今すぐインストール」→「有効化」

## 初期設定

以下はすべて WordPress 管理画面から設定します。URL 欄は、サイトのアドレスの後ろに
そのまま続けてアクセスしてください（例: `https://あなたのサイト/` + `admin.php?page=jsd-settings`）。

管理画面の表示が英語になっている場合は、先に「管理画面を日本語にする」を行うと
このあとの作業で迷いません。

| 設定内容 | 管理画面の場所 | URL（サイトアドレスの後に続ける） |
|---|---|---|
| トップページの表示 | 設定 → 表示設定 | `options-reading.php` |
| グローバルナビ（メニュー） | 外観 → メニュー | `nav-menus.php` |
| サイトタイトル・キャッチフレーズ・サイトアイコン（favicon） | 外観 → カスタマイズ → サイト基本情報 | `customize.php?autofocus[section]=title_tagline` |
| ロゴ画像 | 外観 → カスタマイズ → サイト基本情報（上記と同じ画面） | `customize.php?autofocus[section]=title_tagline` |
| ロゴ横テキスト・ヒーロー見出し（3行）・電話番号/受付時間・メール/受付時間・ヒーロー画像・会社概要の画像 | 外観 → カスタマイズ → JSD サイト設定 | `customize.php?autofocus[section]=jsd_site` |
| 職種の一覧・追加・編集・削除・並び替え | 職種 | `edit.php?post_type=jsd_job` |
| 職種を新規追加 | 職種 → 新規追加 | `post-new.php?post_type=jsd_job` |
| 実績・強み・会社概要・採用情報の文言 | JSD設定 | `admin.php?page=jsd-settings` |
| 管理画面の表示言語 | 設定 → 一般設定 | `options-general.php` |

### 管理画面を日本語にする

「設定」→「一般設定」（`options-general.php`）→「Site Language」で「日本語」を選択して
保存すると、「職種」「JSD設定」などこのテーマ専用のメニューも含めて管理画面全体が
日本語表示になります。

### 公開前に必ず確認：サイトタイトルとアイコン

納品時点では、サイトタイトルは仮の値、サイトアイコン（favicon）は未設定です。
上記「サイト基本情報」の画面から必ず設定してください。ブラウザのタブ名や
Google の検索結果にそのまま表示されます。

## トップページ内の文言について

「職種」「JSD設定」から編集できるのは、職種一覧・実績・強み・会社概要・採用情報です。
見出し文や会社紹介文などの本文は、現在テーマファイル（`front-page.php`）内に直接
書かれており、管理画面からは編集できません。変更が必要な場合は開発者にご連絡ください。

## お問い合わせフォーム

フォームは同梱していません。Contact Form 7 等のプラグインを入れ、`front-page.php` の CONTACT セクションに `[contact-form-7 id="..."]` のショートコードを追加してください。

## ファイル構成

```
jsd-theme/
├─ style.css        テーマ情報 + 全スタイル
├─ functions.php     テーマ設定・カスタマイザー
├─ inc/
│  ├─ cpt-jobs.php    職種（Custom Post Type）
│  └─ settings.php    JSD設定 管理画面
├─ header.php        ヘッダー
├─ footer.php        フッター
├─ front-page.php    トップページ（全セクション）
├─ index.php         ブログ一覧
├─ single.php        記事詳細
├─ page.php          固定ページ
├─ 404.php           404
└─ assets/images/    ヒーロー画像・チーム画像（初期値。カスタマイズ画面で差し替え可能）
```
