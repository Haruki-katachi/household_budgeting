<?php

session_start();
session_regenerate_id(true);

require_once(__DIR__ . '/../class/util/Security.php');
require_once(__DIR__ . '/../class/db/BalanceRecords.php');

if (!isset($_SESSION['user'])) {
    header('Location: ./../user/index.php');
    exit();
}

if (isset($_SESSION['token'])) {
    $token = $_SESSION['token'];
} else {
    $token = Security::generateToken();
}

try {
    $db = new BalanceRecords();

    if (!$db->checkUserIdById($_GET['id'], $_SESSION['user']['id'])) {
        $_SESSION['err_msg'] = '不正な操作です';
        header('Location: ./../error.php');
        exit();
    }

    $record = $db->selectRecordById($_GET['id']);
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
    <title>記録詳細</title>
</head>

<body>
    <div class="container">
        <?php include(__DIR__ . '/../etc/include/header.php'); ?>

        <div class="d-flex justify-content-end my-2">
            <form action="./edit.php" method="get">
                <input type="hidden" name="id" value="<?= Security::sanitize($record['id']) ?>">
                <input type="submit" value="修正" class="btn btn-outline-primary">
            </form>
            <button type="button" class="btn btn-outline-danger ms-2" data-bs-toggle="modal" data-bs-target="#deleteModal">削除</button>

            <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="deleteModalLabel">削除確認</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">記録を削除しますか？</div>
                        <div class="modal-footer">
                            <form action="./delete.php" method="post">
                                <input type="hidden" name="token" value="<?= $token ?>">
                                <input type="hidden" name="id" value="<?= Security::sanitize($record['id']) ?>">
                                <input type="button" value="キャンセル" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                <input type="submit" value="削除" class="btn btn-outline-danger">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card my-2">
                    <div class="card-header"><?= date('Y年m月d日', strtotime($record['date'])) ?>の<?= Security::sanitize($record['balance_flag'] == 1 ? '収入' : '支出') ?>記録</div>
                    <div class="card-body">
                        <?php if (isset($_SESSION['err_msg'])) : ?>
                            <div class="alert alert-danger" role="alert"><?= Security::sanitize($_SESSION['err_msg']) ?></div>
                            <?php unset($_SESSION['err_msg']); ?>
                        <?php endif; ?>
                        <table class="table">
                            <tr>
                                <th>日付</th>
                                <td><?= Security::sanitize($record['date']) ?></td>
                            </tr>
                            <tr>
                                <th>収入/支出</th>
                                <td><?= Security::sanitize($record['balance_flag'] == 1 ? '収入' : '支出') ?></td>
                            </tr>
                            <tr>
                                <th>カテゴリ</th>
                                <td><?= Security::sanitize($record['category_name'] ?? 'その他') ?></td>
                            </tr>
                            <tr>
                                <th>金額</th>
                                <td><?= Security::sanitize($record['amount']) ?>円</td>
                            </tr>
                        </table>
                        <h6>説明</h6>
                        <hr>
                        <p><?= nl2br(Security::sanitize($record['description'])) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>