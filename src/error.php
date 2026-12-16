<?php
session_start();

require_once(__DIR__ . '/class/util/Security.php');

if(isset($_SESSION['token'])) {
    $token = $_SESSION['token'];
} else {
    $token = Security::generateToken();
}
?>
<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha256-2FMn2Zx6PuH5tdBQDRNwrOo60ts5wWPC9R8jK67b3t4=" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <title>エラー</title>
    </head>
    <body>
        <div class="container">
            <nav class="navbar bg-body-tertiary">
                <div class="container-fluid">
                    <div class="navbar-brand mb-0 h1">家計簿アプリ</div>
                </div>
            </nav>
            <div class="row justify-content-center">
                <div class="col-6 my-2">
                    <div class="card">
                        <div class="card-header">エラー</div>
                        <div class="card-body">
                            <div class="alert alert-danger" role="alert"><?= Security::sanitize($_SESSION['err_msg'] ?? '') ?></div>
                            <form action="./user/logout.php" method="post">
                                <input type="hidden" name="token" value="<?= $token ?>">
                                <div class="d-flex justify-content-center">
                                    <input type="submit" value="ログアウト" class="btn btn-outline-primary">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>