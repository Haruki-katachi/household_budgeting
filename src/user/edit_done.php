<?php
session_start();
session_regenerate_id(true);

require_once(__DIR__ . '/../class/util/Security.php');
require_once(__DIR__ . '/../class/db/Users.php');
require_once(__DIR__ . '/../class/validation/UserEditValidation.php');

if (!isset($_SESSION['user'])) {
    header('Location: ./index.php');
    exit();
}

if (!Security::validToken($_POST['token'])) {
    $_SESSION['err_msg'] = '不正な操作です';
    header('Location: ./edit.php');
    exit();
}

if (isset($_SESSION['token'])) {
    $token = $_SESSION['token'];
} else {
    $token = Security::generateToken();
}

$_SESSION['post'] = $_POST;

try {
    $user_db = new Users();

    $validation = new UserEditValidation();
    $validation->valid();
    $errors = $validation->getErrors();

    if (!empty($errors)) {
        $_SESSION['valid_err'] = $errors;
        header('Location: ./edit.php');
        exit;
    }

    if (!$user_db->updateUser($_POST['email'], $_POST['new_password'], $_POST['name'], $_SESSION['user']['id'])) {
        $_SESSION['err_msg'] = 'すでにメールアドレスが登録されています';
        header('Location: ./edit.php');
        exit();
    }

    $_SESSION['user']['email'] = $_POST['email'];
    $_SESSION['user']['name'] = $_POST['name'];

    unset($_SESSION['post']);
    unset($_SESSION['valid_err']);

    header('Location: ./edit_success.php');
    exit();
} catch (Exception $e) {
    $_SESSION['err_msg'] = 'エラーが発生しました';
    header('Location: ../error.php');
    exit();
}
