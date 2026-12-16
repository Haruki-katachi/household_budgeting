<?php
session_start();
session_regenerate_id(true);

require_once(__DIR__ . '/../class/util/Security.php');
require_once(__DIR__ . '/../class/validation/RecordValidation.php');
require_once(__DIR__ . '/../class/db/BalanceRecords.php');

if (!isset($_SESSION['user'])) {
    header('Location: ../user/index.php');
    exit();
}

if (!Security::validToken($_POST['token'])) {
    $_SESSION['err_msg'] = '不正な操作です';
    header('Location: ./register.php');
    exit();
}

$_SESSION['post'] = $_POST;

$validation = new RecordValidation();
$validation->valid();
$errors = $validation->getErrors();

if (!empty($errors)) {
    $_SESSION['valid_err'] = $errors;
    header('Location: ./register.php');
    exit();
}

try {
    $db = new BalanceRecords;

    $db->insert($_SESSION['user']['id'], $_POST['date'], $_POST['balance_flag'], $_POST['category_id'], $_POST['amount'], $_POST['description']);

    unset($_SESSION['post']);
    unset($_SESSION['valid_err']);

    header('Location: ../index.php');
    exit();
} catch (Exception $e) {
    $_SESSION['err_msg'] = 'エラーが発生しました';
    header('Location: ../error.php');
    exit();
}
