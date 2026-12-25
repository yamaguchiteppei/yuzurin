# ゆずりん（yuzurin）
 
愛媛大学の学生向けに、使い終わった教科書を譲り合うためのWebアプリです。教科書の出品・一覧表示・出品者とのメッセージといった画面で構成されています。
 
> **開発状況：プロトタイプ（開発中）**
> 画面の作成が中心の段階です。データベースは未接続で、ログイン認証、出品内容の保存、メッセージの送受信は実装されていません。一覧やメッセージの内容はサンプルデータです。
 
## 画面一覧
 
| 画面 | ファイル | 現在の動作 |
| --- | --- | --- |
| ログイン | `login.html` | パスワードの表示切り替えのみ。認証は未実装 |
| 新規登録 | `register.html` | パスワードの一致と文字数（8文字以上）を確認 |
| 登録完了 | `register_success.html` | 完了メッセージを表示 |
| 教科書一覧 | `book_list.html` | サンプル3件を表示。選択すると詳細欄が切り替わる |
| 教科書出品 | `book_upload.html` / `book_upload.php` | 入力フォーム（教科書名・画像・譲渡形式・学部学科） |
| 出品内容の確認 | `book_confirm.html` | 固定のサンプル内容を表示し、出品完了を疑似的に再現 |
| メッセージ | `message_list.html` | 出品者を選んで入力した文章を画面上に追加（保存されない） |
| メッセージ（PHP版） | `message_list.php` | 作成途中 |
 
## 使用技術
 
- HTML / CSS
- JavaScript（ライブラリ不使用）
- PHP（確認メールの送信とトークン認証）
 
## ディレクトリ構成
 
```
yuzurin/
├── *.html                    # 各画面
├── book_upload.php           # 出品フォーム（PHP版）
├── message_list.php          # メッセージ画面（PHP版・作成途中）
├── php/
│   ├── register_process.php  # 確認メールの送信
│   └── verify.php            # トークンの確認
├── script/                   # ログイン・新規登録用のJavaScript
└── style/                    # 画面ごとのCSS
```
 
## 起動方法
 
PHPがインストールされた環境で、次のコマンドを実行します。
 
```bash
git clone https://github.com/yamaguchiteppei/yuzurin.git
cd yuzurin
php -S localhost:8000
```
 
ブラウザで <http://localhost:8000/login.html> を開いてください。
 
画面の見た目を確認するだけであれば、HTMLファイルを直接ブラウザで開くこともできます。
 
教科書の画像（`images/` フォルダ）はリポジトリに含まれていないため、一覧などの画像は表示されません。
 
## メール認証について
 
想定している流れは次のとおりです。
 
1. 大学のユーザー名とパスワードを入力して登録する
2. `ユーザー名@mails.cc.ehime-u.ac.jp` に確認メールが届く
3. メール内のリンクを開くと登録が完了する
 
現状ではこの流れは最後まで動作しません。動かすには以下の対応が必要です。
 
- `register.html` の送信先を `php/register_process.php` に修正する
- トークン保存用の `php/tokens/` フォルダを作成する（Gitの管理対象外にする）
- 確認URLの `https://example.com/verify.php` を実際のURLに置き換える
- `verify.php` の移動先を `../register_success.html` に修正する
- PHPの `mail()` が使えるようにメールサーバーを設定する
- 送信元アドレス（`no-reply@ehime-u.ac.jp`）を、使用する権限のあるアドレスに変更する
