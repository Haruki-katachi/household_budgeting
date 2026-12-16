<?php
session_start();
session_regenerate_id(true);

require_once(__DIR__ . '/../class/util/Security.php');
require_once(__DIR__ . '/../class/db/Users.php');

if(!Security::validToken($_POST['token'])) {
    $_SESSION['err_msg'] = '不正な操作です';
    header('Location: ./index.php');
    exit();
}

try {
    $db = new Users();
    $user = $db->verifyUser($_POST['email'], $_POST['password']);

    if($user === false) {
        $_SESSION['err_msg'] = 'メールアドレスまたはパスワードが違います';
        header('Location: ./index.php');
        exit();
    }

    $_SESSION['user'] = $user;

    header('Location: ./../index.php');
    exit();
} catch(Exception $e) {
    $_SESSION['err_msg'] = 'エラーが発生しました';
    header('Location: ./index.php');
    exit();
}