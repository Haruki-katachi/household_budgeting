<?php
session_start();
session_regenerate_id(true);

require_once(__DIR__ . '/../class/util/Security.php');
require_once(__DIR__ . '/../class/db/Categories.php');
require_once(__DIR__ . '/../class/validation/CategoryAddValidation.php');

if (!isset($_SESSION['user'])) {
    header('Location: ../user/index.php');
    exit();
}

if (!Security::validToken($_POST['token'])) {
    $_SESSION['err_msg'] = '不正な操作です';
    header('Location: ./category.php');
    exit();
}

$validation = new CategoryAddValidation();
$validation->valid();
$errors = $validation->getErrors();

if (!empty($errors)) {
    $_SESSION['valid_err'] = $errors;
    header('Location: ./category.php');
    exit();
}

try {
    $db = new Categories();

    $db->insert($_SESSION['user']['id'], $_POST['flag'], $_POST['name']);
    $_SESSION['msg'] = '追加しました';

    header('Location: ./category.php');
    exit();
} catch (Exception $e) {
    $_SESSION['err_msg'] = 'エラーが発生しました';
    header('Location: ../error.php');
    exit();
}
