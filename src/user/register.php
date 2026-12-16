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
    <title>アカウント登録</title>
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
                    <div class="card-header">アカウント登録</div>
                    <div class="card-body">
                        <?php if (isset($_SESSION['err_msg'])) : ?>
                            <div class="alert alert-danger" role="alert"><?= Security::sanitize($_SESSION['err_msg']) ?></div>
                            <?php unset($_SESSION['err_msg']); ?>
                        <?php endif; ?>
                        <form action="./register_done.php" method="post">
                            <input type="hidden" name="token" value="<?= $token ?>">
                            <div class="mb-3">
                                <label for="email" class="form-label">メールアドレス</label>
                                <input type="text" name="email" id="email" class="form-control <?= isset($_SESSION['valid_err']['email']) ? 'is-invalid' : '' ?>" value="<?= isset($_SESSION['post']['email']) ? Security::sanitize($_SESSION['post']['email']) : '' ?>">
                                <?php if (isset($_SESSION['valid_err']['email'])) : ?>
                                    <div class="invalid-feedback">
                                        <?= Security::sanitize($_SESSION['valid_err']['email']) ?>
                                        <?php unset($_SESSION['valid_err']['email']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">パスワード</label>
                                <input type="password" name="password" id="password" class="form-control <?= isset($_SESSION['valid_err']['password']) ? 'is-invalid' : '' ?>">
                                <?php if (isset($_SESSION['valid_err']['password'])) : ?>
                                    <div class="invalid-feedback">
                                        <?= Security::sanitize($_SESSION['valid_err']['password']) ?>
                                        <?php unset($_SESSION['valid_err']['password']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">ニックネーム</label>
                                <input type="text" name="name" id="name" class="form-control <?= isset($_SESSION['valid_err']['name']) ? 'is-invalid' : '' ?>" value="<?= isset($_SESSION['post']['name']) ? Security::sanitize($_SESSION['post']['name']) : '' ?>">
                                <?php if (isset($_SESSION['valid_err']['name'])) : ?>
                                    <div class="invalid-feedback">
                                        <?= Security::sanitize($_SESSION['valid_err']['name']) ?>
                                        <?php unset($_SESSION['valid_err']['name']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <input type="submit" class="btn btn-primary" value="登録する">
                        </form>
                        <div class="mt-2">
                            <a href="./">ログインへ</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>