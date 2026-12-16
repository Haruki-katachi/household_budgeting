<?php
session_start();

require_once(__DIR__ . '/../class/util/Security.php');

if (!Security::validToken($_POST['token'])) {
    $_SESSION['err_msg'] = '不正な操作です';
    header('Location: ../error.php');
    exit();
}

$_SESSION = [];

session_destroy();

header('Location: ./index.php');
exit();
