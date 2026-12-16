<?php
session_start();
session_regenerate_id(true);

require_once(__DIR__ . '/../class/util/Security.php');
require_once(__DIR__ . '/../class/db/Categories.php');

if (!isset($_SESSION['user'])) {
    header('Location: ../user/index.php');
    exit();
}

if (isset($_SESSION['token'])) {
    $token = $_SESSION['token'];
} else {
    $token = Security::generateToken();
}

$flag = isset($_GET['flag']) ? (int)$_GET['flag'] : 1;
if ($flag !== 1 && $flag !== 2) {
    $flag = 1;
}

try {
    $db = new Categories();
    $categories = $db->selectAllByUserIdAndBalanceFlag($_SESSION['user']['id'], $flag);
} catch (Exception $e) {
    $_SESSION['err_msg'] = 'エラーが発生しました';
    header('Location: ../error.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha256-2FMn2Zx6PuH5tdBQDRNwrOo60ts5wWPC9R8jK67b3t4=" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>カテゴリ設定</title>
</head>

<body>
    <div class="container">
        <?php include(__DIR__ . '/../etc/include/header.php'); ?>
        <div class="row justify-content-center">
            <div class="col-6 my-3">
                <div class="card">
                    <div class="card-header">カテゴリ設定</div>
                    <?php if (isset($_SESSION['err_msg'])) : ?>
                        <div class="alert alert-danger" role="alert"><?= Security::sanitize($_SESSION['err_msg']) ?></div>
                        <?php unset($_SESSION['err_msg']); ?>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['msg'])) : ?>
                        <div class="alert alert-success" role="alert"><?= Security::sanitize($_SESSION['msg']) ?></div>
                        <?php unset($_SESSION['msg']); ?>
                    <?php endif; ?>
                    <div class="card-body">
                        <form action="./category.php" method="get">
                            <div class="row justify-content-center">
                                <div class="col-auto form-check">
                                    <input type="radio" class="form-check-input btn-check" name="flag" id="flag1" autocomplete="off" value="1" <?= $flag == 1 ? 'checked' : '' ?> onchange="this.form.submit()">
                                    <label for="flag1" class="form-check-label btn btn-outline-primary">収入</label>
                                </div>
                                <div class="col-auto form-check">
                                    <input type="radio" class="form-check-input btn-check" name="flag" id="flag2" autocomplete="off" value="2" <?= $flag == 2 ? 'checked' : '' ?> onchange="this.form.submit()">
                                    <label for="flag2" class="form-check-label btn btn-outline-primary">支出</label>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-body">
                        <form action="./category_add.php" method="post">
                            <input type="hidden" name="token" value="<?= Security::sanitize($token) ?>">
                            <input type="hidden" name="flag" value="<?= Security::sanitize($flag) ?>">
                            <div class="row g-2">
                                <div class="col">
                                    <input type="text" name="name" id="name" class="form-control <?= isset($_SESSION['valid_err']['name']) ? 'is-invalid' : '' ?>">
                                    <?php if (isset($_SESSION['valid_err']['name'])) : ?>
                                        <div class="invalid-feedback"><?= Security::sanitize($_SESSION['valid_err']['name']) ?></div>
                                        <?php unset($_SESSION['valid_err']['name']); ?>
                                    <?php endif; ?>
                                </div>
                                <input type="submit" value="追加" class="btn btn-outline-primary col-auto">
                            </div>
                        </form>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>カテゴリ名</th>
                                        <th>削除</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $category) : ?>
                                        <tr>
                                            <td><?= Security::sanitize($category['name']) ?></td>
                                            <td>
                                                <form action="./category_del.php" method="post">
                                                    <input type="hidden" name="token" value="<?= Security::sanitize($token) ?>">
                                                    <input type="hidden" name="id" value="<?= Security::sanitize($category['id']) ?>">
                                                    <input type="submit" value="削除" class="btn btn-outline-danger">
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>