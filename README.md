# relation-app-practice

## 概要

COACHTECH 教材 Tutorial 9-5「リレーション ハンズオン演習」で作成した成果物です。

## 使用技術

- PHP 8.x
- Laravel 10.x
- Eloquent ORM（hasMany / belongsTo / belongsToMany）
- MySQL

## 学んだこと

- 中間テーブルを作成する際に、make:model model -mを使わない（中間テーブルの名前が複数形で自動で作成されてしまい、エラーが発生する）
- EagerLoadingの理解が足りないため、追加の勉強が必要。（with()の使い方、whereHas()の使い方・・・など）
-

## 動作確認

- /postsにアクセスすると投稿一覧が表示される
- 各投稿にコメント数が表示される
- 各投稿にタグが表示される
- /posts/{id}にアクセスすると投稿詳細とコメント一覧が表示される
- /posts?tag=Laravelでタグ絞り込みができる
