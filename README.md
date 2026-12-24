# 家計簿アプリ

収入・支出を記録するアプリです。

- スクリーンショット：  
   トップ画面  
   ![img1](./doc/screenshot/img1.png)  
   月別記録画面  
   ![img2](./doc/screenshot/img2.png)

## 開発背景・目的

講師に勧められた題材で自分としても面白そうだと思い作成しました。日々の収支を項目ごとに登録してその情報をグラフで示すことで収支の内訳を把握しやすいようにすることを目的としました。

## 主な機能

- **表示**：登録された収支をわかりやすくまとめて表示する。
- **登録**：記録を登録する
  - 日付
  - 収入or支出
  - 金額
  - カテゴリ（事前に登録したカテゴリ名で分類する）
  - 説明（自由に内容を記入できる項目）
- **CSV出力**：記録をCSV形式にしてダウンロード可能

## 使用技術

- フロントエンド：HTML/CSS、Bootstrap、chart.js
- バックエンド：PHP、MySQL

## 工夫した点

- カテゴリの仕様：カテゴリは物理削除にしてカテゴリが削除されたときは削除されたカテゴリID列を持つ記録はnullになる仕様にしてnullをその他のカテゴリとして表示するようにしました。

- CSVでの記録のダウンロード：記録をExcelに互換性があるようにCSVでダウンロード出来るようにしました。

## ローカルでの起動方法

1. xamppをインストール

2. リポジトリをクローン

3. htdocsディレクトリ配下(windowsではC:\xampp\htdocs\)にsrcディレクトリをコピーしてからディレクトリ名をhousehold_budgetingに変更（この名前がURLになる）

4. xamppからapacheとMySQLを起動

5. http://localhost/phpmyadmin/ にブラウザで接続後データベースhousehold_budgetingを作成して[household_budgeting.sql](./doc/household_budgeting.sql)をインポートする

6. http://localhost/household_budgeting/ にブラウザで接続
