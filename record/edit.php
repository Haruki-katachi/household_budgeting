<?php
session_start();
session_regenerate_id(true);

require_once(__DIR__ . '/../class/util/Security.php');
require_once(__DIR__ . '/../class/db/BalanceRecords.php');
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

$date = new DateTimeImmutable();
$today = $date->format('Y-m-d');

try {
    $record_db = new BalanceRecords();

    $id = $_GET['id'];

    if (!$record_db->checkUserIdById($id, $_SESSION['user']['id'])) {
        $_SESSION['err_msg'] = '不正な操作です';
        header('Location: ./../error.php');
        exit();
    }

    $record = $record_db->selectRecordById($id);
    if(!isset($_SESSION['post']['id']) || $_SESSION['post']['id'] != $id) {
        $_SESSION['post'] = $record;
    }

    $category_db = new Categories();
    $categories = [
        '1' => $category_db->selectAllByUserIdAndBalanceFlag($_SESSION['user']['id'], 1),
        '2' => $category_db->selectAllByUserIdAndBalanceFlag($_SESSION['user']['id'], 2)
    ];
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
    <title>記録修正</title>
</head>

<body>
    <div class="container">
        <?php include(__DIR__ . '/../etc/include/header.php'); ?>
        <div class="row justify-content-center">
            <div class="col-6">
                <div class="card my-2">
                    <div class="card-header">記録修正</div>
                    <?php if (isset($_SESSION['err_msg'])) : ?>
                        <div class="alert alert-danger" role="alert"><?= Security::sanitize($_SESSION['err_msg']) ?></div>
                        <?php unset($_SESSION['err_msg']); ?>
                    <?php endif; ?>
                    <div class="card-body">
                        <form action="./edit_done.php" method="post">
                            <input type="hidden" name="token" value="<?= Security::sanitize($token) ?>">
                            <input type="hidden" name="id" value="<?= Security::sanitize($id) ?>">
                            <div class="mb-3">
                                <label for="date" class="form-label">日付</label>
                                <input type="date" name="date" id="date" class="form-control <?= isset($_SESSION['valid_err']['date']) ? 'is-invalid' : '' ?>" value="<?= isset($_SESSION['post']['date']) ? Security::sanitize($_SESSION['post']['date']) : $today ?>">
                                <?php if (isset($_SESSION['valid_err']['date'])) : ?>
                                    <div class="invalid-feedback"><?= Security::sanitize($_SESSION['valid_err']['date']) ?></div>
                                    <?php unset($_SESSION['valid_err']['date']); ?>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input type="radio" name="balance_flag" id="income" value="1" class="form-check-input <?= isset($_SESSION['valid_err']['balance_flag']) ? 'is-invalid' : '' ?>" onchange="updateCategories(this.value)" <?= isset($_SESSION['post']['balance_flag']) && $_SESSION['post']['balance_flag'] == 1 ? 'checked' : '' ?>>
                                        <label for="income" class="form-check-label">収入</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="radio" name="balance_flag" id="expense" value="2" class="form-check-input <?= isset($_SESSION['valid_err']['balance_flag']) ? 'is-invalid' : '' ?>" onchange="updateCategories(this.value)" <?= isset($_SESSION['post']['balance_flag']) && $_SESSION['post']['balance_flag'] == 2 ? 'checked' : '' ?>>
                                        <label for="expense" class="form-check-label">支出</label>
                                    </div>
                                </div>
                                <?php if (isset($_SESSION['valid_err']['balance_flag'])) : ?>
                                    <div class="invalid-feedback d-block"><?= Security::sanitize($_SESSION['valid_err']['balance_flag']) ?></div>
                                    <?php unset($_SESSION['valid_err']['balance_flag']); ?>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label for="category_id" class="form-label">カテゴリ</label>
                                <select name="category_id" id="category_id" class="form-select <?= isset($_SESSION['valid_err']['category_id']) ? 'is-invalid' : '' ?>">
                                    <option value="" selected>未選択</option>
                                </select>

                                <script>
                                    const categories = <?php echo json_encode($categories, JSON_UNESCAPED_UNICODE); ?>;
                                    const savedCategoryId = <?php echo json_encode($_SESSION['post']['category_id'] ?? '0'); ?>;

                                    const category_select = document.getElementById('category_id');

                                    function updateCategories(balance_flag) {
                                        category_select.innerHTML = '<option value="" selected>未選択</option>';

                                        const items = categories[balance_flag] || [];

                                        items.forEach(item => {
                                            const option = document.createElement('option');
                                            option.value = item.id;
                                            option.textContent = item.name;
                                            category_select.appendChild(option);
                                        })

                                        const option = document.createElement('option');
                                        option.value = "0";
                                        option.textContent = "その他";
                                        category_select.appendChild(option);

                                        category_select.value = savedCategoryId;
                                    }

                                    window.addEventListener('DOMContentLoaded', () => {
                                        const checkRadio = document.querySelector('input[name="balance_flag"]:checked');
                                        if(checkRadio) {
                                            updateCategories(checkRadio.value);
                                        }
                                    })
                                </script>
                                <?php if (isset($_SESSION['valid_err']['category_id'])) : ?>
                                    <div class="invalid-feedback"><?= Security::sanitize($_SESSION['valid_err']['category_id']) ?></div>
                                    <?php unset($_SESSION['valid_err']['category_id']); ?>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label for="amount" class="form-label">金額</label>
                                <input type="number" name="amount" id="amount" class="form-control <?= isset($_SESSION['valid_err']['amount']) ? 'is-invalid' : '' ?>" value="<?= isset($_SESSION['post']['amount']) ? Security::sanitize($_SESSION['post']['amount']) : '' ?>">
                                <?php if (isset($_SESSION['valid_err']['amount'])) : ?>
                                    <div class="invalid-feedback"><?= Security::sanitize($_SESSION['valid_err']['amount']) ?></div>
                                    <?php unset($_SESSION['valid_err']['amount']); ?>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">説明</label>
                                <textarea name="description" id="description" rows="5" class="form-control"><?= isset($_SESSION['post']['description']) ? Security::sanitize($_SESSION['post']['description']) : '' ?></textarea>
                            </div>
                            <input type="submit" value="更新" class="btn btn-outline-primary">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>