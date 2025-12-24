##プロジェクト名　mogitate

📘 アプリ概要
本アプリ「mogitate」は、商品（果物など）の一覧表示・検索・並び替え・詳細閲覧・登録・更新・削除を行うための Laravel 製 Web アプリケーションです。
ユーザーは以下の操作を行うことができます。
- 商品一覧ページを閲覧
- 商品一覧ページでキーワード検索
- 商品一覧ページで価格による並べ替え
- 商品一覧ページで検索と並べ替えを同時に行える
- 個々の商品詳細ページへアクセスして閲覧
- ページ下部のページネーションを使用
- 商品登録ページにアクセス
- 新しい商品情報を登録
- 商品登録時に、必須項目（商品名、価格、画像、季節、商品説明）が不足していないか確認
- 登録時に商品画像をアップロード
- 登録時に季節を複数選択
- 商品詳細ページから、登録済みの商品情報を変更・更新


■ 商品機能
- 商品一覧取得
- 商品検索機能
- 並び替え機能
- 商品検索＋並び替え同時実行
- 商品詳細情報取得
- ページネーション
■ 商品登録機能
- 商品情報登録画面表示
- 商品情報登録機能
- バリデーション
- エラーメッセージ表示
- 商品画像アップロード機能
- 複数選択機能（カテゴリなどを想定）
■ 商品更新機能
- 商品情報変更機能
- バリデーション
- エラーメッセージ表示
- 複数選択機能
- 商品画像アップロード機能
■ 商品削除機能
- 商品情報削除機能

■ 使用技術
- PHP 8.x
- Laravel 10
- MySQL 8
- Blade / Tailwind CSS
- Laravel Breeze（認証機能）

## 機能一覧
■ 商品一覧機能
- 商品一覧取得
- キーワード検索
- 価格による並び替え
- 検索＋並び替えの同時実行
- ページネーション
■ 商品詳細機能
- 商品詳細情報取得
- 詳細ページから更新ページへ遷移
■ 商品登録機能
- 商品登録ページ表示
- 商品情報登録
- バリデーション
- エラーメッセージ表示
- 商品画像アップロード
- 季節の複数選択
■ 商品更新機能
- 商品情報変更・更新
- バリデーション
- エラーメッセージ表示
- 商品画像アップロード
- 季節の複数選択
■ 商品削除機能
- 商品情報削除

🖥 画面一覧（Screen List）
画面ID	画面名称	パス
PG01	商品一覧	/products
PG02	商品詳細	/products/detail/{:productId}
PG03	商品更新	/products/{:productId}/update
PG04	商品登録	/products/register
PG05	検索	/products/search
PG06	削除	/products/{:productId}/delete


🗂 データベース設計（テーブル定義）
No.	テーブル名	カラム名	型	        PRIMARY KEY	    NOT NULL FOREIGN KEY	補足
1	productsテーブル						
		        id	    bigint unsigned	○			
		        name	varchar(255)		            ○		            商品名
		        price	int		                        ○		            商品料金
		        image	varchar(255)		            ○		            商品画像
		    description	text		                    ○		            商品説明
		    created_at	timestamp				
		    updated_at	timestamp				
2	seasonsテーブル						
		        id	    bigint unsigned	○			
		        name	varchar(255)                    ○		            季節名
		    created_at	timestamp				
		    updated_at	timestamp				
3	product_seasonテーブル(中間テーブル)						
		    id	        bigint unsigned	○			
		    product_id	bigint unsigned		            ○	           products(id)	
		    season_id	bigint unsigned		            ○	            seasons(id)	
		    created_at	timestamp				
		    updated_at	timestamp				


🗺 ER 図

![ER図](docs/er-diagram.png)



🚀 セットアップ手順
git clone <リポジトリURL>
cd mogitate

composer install
npm install

cp .env.example .env
php artisan key:generate

# .env に DB 設定を記入

php artisan migrate --seed
php artisan serve



📁 ディレクトリ構成
mogitate/
├── app/
│   ├── Models/
│   └── Http/Controllers/
├── resources/views/
├── routes/web.php
├── docs/
│   ├── er-diagram.drawio
│   └── er-diagram.png
└── README.md




