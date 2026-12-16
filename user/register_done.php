<?php
session_start();
session_regenerate_id(true);

require_once(__DIR__ . '/../class/util/Security.php');
require_once(__DIR__ . '/../class/validation/UserRegisterValidation.php');
require_once(__DIR__ . '/../class/db/Users.php');

if (!Security::validToken($_POST['token'])) {
    $_SESSION['err_msg'] = '不正な操作です';
    header('Location: ./register.php');
    exit();
}

$_SESSION['post'] = $_POST;

$validation = new UserRegisterValidation();
$validation->valid();
$errors = $validation->getErrors();

if (!empty($errors)) {
    $_SESSION['valid_err'] = $errors;
    header('Location: ./register.php');
    exit();
}

$db = new Users();
try {
    if ($db->insertUser($_POST['email'], $_POST['password'], $_POST['name'])) {
        $_SESSION['msg'] = 'ユーザー登録が完了しました';
        unset($_SESSION['post']);
        header('Location: ./index.php');
        exit();
    } else {
        $_SESSION['err_msg'] = 'すでにメールアドレスが登録されています';
        header('Location: ./register.php');
        exit();
    }
} catch (Exception $e) {
    $_SESSION['err_msg'] = 'エラーが発生しました';
    header('Location: ./register.php');
    exit();
}
