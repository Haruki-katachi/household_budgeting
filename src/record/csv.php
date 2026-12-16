<?php
session_start();

require_once(__DIR__ . '/../class/db/BalanceRecords.php');
require_once(__DIR__ . '/../class/util/Security.php');

if(!isset($_SESSION['user'])) {
    header('Location: ../user/index.php');
    exit();
}

$year = $_POST['year'];
$month = $_POST['month'];

if(!Security::validToken($_POST['token'])) {
    $_SESSION['err_msg'] = '不正な操作です';
    header("Location: ../month.php?year=$year&month=$month");
    exit();
}

try {
    $db = new BalanceRecords();
    $records = $db->selectRecordListCSVByMonth($_SESSION['user']['id'], $year, $month);

    if(empty($records)) {
        $_SESSION['err_msg'] = 'データがありません';
        header("Location: ../month.php?year=$year&month=$month");
        exit();
    }

    $date = DateTime::createFromFormat('Y-m-d', $year . '-' . $month . '-01');
    $filename = 'record_' . $date->format('Y-m') . '.csv';
    header('Content-type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename .'"');

    $stream = fopen('php://output', 'w');

    fwrite($stream, "\xEF\xBB\xBF");

    $headers = ['日付', '収入/支出', 'カテゴリ', '金額'];
    fputcsv($stream, $headers);

    foreach($records as $row) {
        fputcsv($stream, $row);
    }

    fclose($stream);
    exit();
} catch(Exception $e) {
    $_SESSION['err_msg'] = 'エラーが発生しました';
    header('Location: ../error.php');
    exit();
}