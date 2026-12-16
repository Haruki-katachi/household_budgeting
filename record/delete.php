<?php
session_start();
session_regenerate_id(true);

require_once(__DIR__ . '/../class/util/Security.php');
require_once(__DIR__ . '/../class/db/BalanceRecords.php');

if(!isset($_SESSION['user'])) {
    header('Location: ./../user/index.php');
    exit();
}

if(!Security::validToken($_POST['token'])) {
    $_SESSION['err_msg'] = '不正な操作です';
    header('Location: ./../error.php');
    exit();
}

try {
    $db = new BalanceRecords();

    if(!$db->checkUserIdById($_POST['id'], $_SESSION['user']['id'])) {
        $_SESSION['err_msg'] = '不正な操作です';
        header('Location: ./../error.php');
        exit();
    }

    $db->updateIsDeletedById($_POST['id']);

    $_SESSION['msg'] = '削除しました';
    header('Location: ./../index.php');
    exit();
} catch (Exception $e) {
    $_SESSION['err_msg'] = 'エラーが発生しました';
    header('Location: ../error.php');
    exit();
}