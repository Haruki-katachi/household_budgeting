<?php
session_start();
session_regenerate_id(true);

require_once(__DIR__ . '/../class/util/Security.php');

if (isset($_SESSION['token'])) {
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
    <title>ログイン</title>
</head>

<body>
    <div class="container">
        <nav class="navbar bg-body-tertiary">
            <div class="container-fluid">
                <span class="navbar-brand mb-0 h1">家計簿アプリ</span>
            </div>
        </nav>
        <div class="row justify-content-center">
            <div class="col-6 my-2">
                <div class="card">
                    <div class="card-header">ログイン</div>
                    <div class="card-body">
                        <?php if (isset($_SESSION['msg'])) : ?>
                            <div class="alert alert-success" role="alert"><?= Security::sanitize($_SESSION['msg']) ?></div>
                            <?php unset($_SESSION['msg']); ?>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['err_msg'])) : ?>
                            <div class="alert alert-danger" role="alert"><?= Security::sanitize($_SESSION['err_msg']) ?></div>
                            <?php unset($_SESSION['err_msg']); ?>
                        <?php endif; ?>
                        <form action="./login.php" method="post">
                            <input type="hidden" name="token" value="<?= $token ?>">
                            <div class="mb-3">
                                <label for="email" class="form-label">メールアドレス</label>
                                <input type="text" id="email" name="email" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">パスワード</label>
                                <input type="password" id="password" name="password" class="form-control">
                            </div>
                            <input type="submit" value="ログイン" class="btn btn-primary">
                        </form>
                        <div class="mt-2">
                            <a href="./register.php">アカウント登録へ</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>