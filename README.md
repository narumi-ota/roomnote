# ROOMNOTE

**インテリアを探す、組み合わせる、理想の部屋を見つける。**

ROOMNOTEは、家具・インテリア商品を検索し、自分好みのアイテムやコーディネートを見つけるためのインテリアECサイトを想定したWebアプリケーションです。

商品単体だけでなく、複数の商品を組み合わせた「Room」を通して、理想の暮らしや部屋づくりのイメージを探せるサービスを目指しています。

現在は商品検索画面・管理画面を中心に開発を進めており、今後はRoomの投稿・閲覧機能やお気に入り機能などを実装予定です。

---

## コンセプト

- 好みのテイストや素材からインテリアを探せる
- 商品単体だけでなく、部屋全体のコーディネートを参考にできる
- 気になる商品やテイストを保存し、自分好みのインテリアを見つけられる

## 主な機能

### 実装済み

- 商品検索画面；絞り込み機能
- 管理画面（開発中）

### 今後実装予定

- 商品詳細画面
- 商品のお気に入り登録
- タグ・カテゴリのお気に入り登録
- Room一覧・詳細画面
- Roomへの商品紐付け
- Roomの投稿・編集・削除
- Roomのお気に入り登録
- ユーザー登録・ログイン機能
- 管理画面からの商品・タグ管理

※ 開発の進捗に応じて随時更新します。

---

## 画面イメージ

### 商品検索画面

<!-- 画面キャプチャを追加予定 -->

### 管理画面

<!-- 画面キャプチャを追加予定 -->

---

## DB設計

### ER図

[ROOMNOTE ER図（dbdiagram.io）](https://dbdiagram.io/d/6a95fee5aed2f4f6be77a1c9)

### DB・画面設計資料


## データベース設計

```mermaid
erDiagram
    users ||--o{ user_products : favorites
    products ||--o{ user_products : favorited_by

    users ||--o{ user_tags : favorites
    tags ||--o{ user_tags : favorited_by

    users ||--o{ user_product_categories : favorites
    product_categories ||--o{ user_product_categories : favorited_by

    product_categories ||--o{ products : classifies
    tag_categories ||--o{ tags : classifies

    products ||--o{ product_tags : has
    tags ||--o{ product_tags : assigned_to

    users {
        integer id PK
        varchar name
        varchar email
        timestamp email_verified_at
        integer is_admin
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }

    products {
        integer id PK
        integer product_category_id FK
        varchar name
        timestamp created_at
        timestamp updated_at
    }

    product_categories {
        integer id PK
        varchar name
    }

    tags {
        integer id PK
        integer tag_category_id FK
        varchar name
    }

    tag_categories {
        integer id PK
        varchar name
    }

    product_tags {
        integer product_id PK, FK
        integer tag_id PK, FK
    }

    user_products {
        integer user_id PK, FK
        integer product_id PK, FK
    }

    user_tags {
        integer user_id PK, FK
        integer tag_id PK, FK
    }

    user_product_categories {
        integer user_id PK, FK
        integer product_category_id PK, FK
    }
```

[ER図をdbdiagram.ioで確認する](https://dbdiagram.io/d/6a95fee5aed2f4f6be77a1c9)

※ 設計資料は開発に合わせて随時更新しています。

### データ設計の概要

| テーブル | 役割 |
|---|---|
| users | ユーザー情報 |
| products | 商品情報 |
| product_categories | 商品カテゴリ |
| tags | 商品・Roomに付与するタグ |
| tag_categories | タグカテゴリ |
| product_tags | 商品とタグの中間テーブル |
| user_products | ユーザーとお気に入り商品の中間テーブル |
| user_tags | ユーザーとお気に入りタグの中間テーブル |
| user_product_categories | ユーザーとお気に入り商品カテゴリの中間テーブル |
| rooms | Room情報 |
| room_product | Roomと商品の中間テーブル |
| room_tag | Roomとタグの中間テーブル |

---

## 使用技術

| 分類 | 技術 |
|---|---|
| Backend | PHP / Laravel |
| Frontend | JavaScript / Vue.js / Sass |
| Database | MySQL |
| Development Environment | macOS / Local Development Environment |
| Version Control | Git / GitHub |

※ バージョン情報は実際の開発環境に合わせて追記予定。

---

## 環境構築

### 必要な環境

- PHP
- Composer
- Node.js / npm
- MySQL

### セットアップ

リポジトリをクローンします。

```bash
git clone [リポジトリURL]
cd roomnote
```

Composerの依存パッケージをインストールします。

```bash
composer install
```

環境設定ファイルを作成します。

```bash
cp .env.example .env
```

`.env` のデータベース接続情報を設定してください。

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=roomnote
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

アプリケーションキーを生成します。

```bash
php artisan key:generate
```

データベースのマイグレーションと初期データ登録を実行します。

```bash
php artisan migrate --seed
```

フロントエンドの依存パッケージをインストールします。

```bash
npm install
```

### アプリケーションの起動

Laravelを起動します。

```bash
php artisan serve
```

フロントエンドの開発サーバーを起動します。

```bash
npm run dev
```

ブラウザから以下にアクセスします。

```text
http://127.0.0.1:8000
```

※ 実際の起動方法はプロジェクトの構成に合わせて調整してください。

---

## テストデータ・確認方法

初期データはSeederを利用して登録します。

```bash
php artisan db:seed
```

データベースを初期化して、マイグレーションとSeederをまとめて実行する場合は以下を使用します。

```bash
php artisan migrate:fresh --seed
```

※ `migrate:fresh` は既存テーブルを削除するため、保存済みデータが必要な環境では実行しないでください。

---

## 今後の開発予定

| 項目 | 内容 | 状況 |
|---|---|---|
| 商品検索 | 商品の検索・絞り込み | 開発中 |
| 管理画面 | 商品・カテゴリ・タグの管理 | 開発中 |
| 商品詳細 | 商品情報・関連タグの表示 | 未着手 |
| お気に入り | 商品・タグ・カテゴリの保存 | 未着手 |
| Room機能 | 商品を組み合わせたRoomの作成・投稿 | 未着手 |
| Room閲覧 | Room一覧・詳細・関連商品の表示 | 未着手 |
| ユーザー機能 | 登録・ログイン・マイページ | 未着手 |

---

## License

This project is for personal portfolio and learning purposes.