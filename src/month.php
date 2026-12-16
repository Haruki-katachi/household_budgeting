<?php
session_start();

require_once(__DIR__ . '/class/util/Security.php');
require_once(__DIR__ . '/class/util/HTMLSet.php');
require_once(__DIR__ . '/class/db/BalanceRecords.php');

if (!isset($_SESSION['user'])) {
    header('Location: ./user/index.php');
    exit();
}

if (isset($_SESSION['token'])) {
    $token = $_SESSION['token'];
} else {
    $token = Security::generateToken();
}

$today_date = new DateTimeImmutable('today');
$end_year = $today_date->format('Y');



try {
    $db = new BalanceRecords();
    $start_date = new DateTimeImmutable((string)$db->selectOldDate($_SESSION['user']['id']));
    $start_year = $start_date->format('Y');

    if (!empty($_GET)) {
        $income = $db->selectMonthIncome($_SESSION['user']['id'], (int)$_GET['year'], (int)$_GET['month']);
        $expense = $db->selectMonthExpense($_SESSION['user']['id'], (int)$_GET['year'], (int)$_GET['month']);
        $balance = $income - $expense;

        $category_income = $db->selectMonthIncomeGroupByCategoryName($_SESSION['user']['id'], (int)$_GET['year'], (int)$_GET['month']);
        $category_expense = $db->selectMonthExpenseGroupByCategoryName($_SESSION['user']['id'], (int)$_GET['year'], (int)$_GET['month']);

        $records = $db->selectRecordListByMonth($_SESSION['user']['id'], (int)$_GET['year'], (int)$_GET['month']);
    } else {
        $income = $db->selectMonthIncome($_SESSION['user']['id'], $today_date->format('Y'), $today_date->format('m'));
        $expense = $db->selectMonthExpense($_SESSION['user']['id'], $today_date->format('Y'), $today_date->format('m'));
        $balance = $income - $expense;

        $category_income = $db->selectMonthIncomeGroupByCategoryName($_SESSION['user']['id'], $today_date->format('Y'), $today_date->format('m'));
        $category_expense = $db->selectMonthExpenseGroupByCategoryName($_SESSION['user']['id'], $today_date->format('Y'), $today_date->format('m'));

        $records = $db->selectRecordListByMonth($_SESSION['user']['id'], $today_date->format('Y'), $today_date->format('m'));
    }

    $category_income_label = [];
    $category_income_amount = [];
    foreach ($category_income as $row) {
        $category_income_label[] = $row['category_name'] ?? 'その他';
        $category_income_amount[] = $row['total_amount'];
    }

    $category_expense_label = [];
    $category_expense_amount = [];
    foreach ($category_expense as $row) {
        $category_expense_label[] = $row['category_name'] ?? 'その他';
        $category_expense_amount[] = $row['total_amount'];
    }
} catch (Exception $e) {
    $_SESSION['err_msg'] = 'エラーが発生しました';
    header('Location: ./error.php');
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js" integrity="sha256-SERKgtTty1vsDxll+qzd4Y2cF9swY9BCq62i9wXJ9Uo=" crossorigin="anonymous"></script>
    <title>月別データ</title>
</head>

<body>
    <div class="container">
        <?php include(__DIR__ . '/etc/include/header.php'); ?>
        <form action="./month.php" method="get">
            <div class="row my-2">
                <div class="col-auto">
                    <select name="year" class="form-select">
                        <?php HTMLSet::selectOptionByYear($start_year, $end_year, isset($_GET['year']) ? $_GET['year'] : $today_date->format('Y')); ?>
                    </select>
                </div>
                <div class="col-auto">
                    <select name="month" class="form-select">
                        <?php HTMLSet::selectOptionByMonth(isset($_GET['month']) ? $_GET['month'] : $today_date->format('m')); ?>
                    </select>
                </div>
                <div class="col-auto">
                    <input type="submit" value="選択" class="btn btn-outline-primary">
                </div>
            </div>
        </form>
        <div class="d-flex justify-content-end">
            <form action="./record/csv.php" method="post">
                <input type="hidden" name="token" value="<?= $token ?>">
                <input type="hidden" name="year" value="<?= Security::sanitize($_GET['year'] ?? $today_date->format('Y')) ?>">
                <input type="hidden" name="month" value="<?= Security::sanitize($_GET['month'] ?? $today_date->format('m')) ?>">
                <input type="submit" value="CSVダウンロード" class="btn btn-outline-secondary">
            </form>
        </div>
        <?php if (isset($_SESSION['msg'])) : ?>
            <div class="alert alert-success" role="alert"><?= Security::sanitize($_SESSION['msg']) ?></div>
            <?php unset($_SESSION['msg']); ?>
        <?php endif; ?>
        <?php if (isset($_SESSION['err_msg'])) : ?>
            <div class="alert alert-danger" role="alert"><?= Security::sanitize($_SESSION['err_msg']) ?></div>
            <?php unset($_SESSION['err_msg']); ?>
        <?php endif; ?>
        <div class="row my-2">
            <div class="col">
                <div class="card">
                    <div class="card-header">収支</div>
                    <div class="card-body">
                        <h2 class="text-center"><?= Security::sanitize($balance ?? 0) ?>円</h2>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <div class="card-header">収入</div>
                    <div class="card-body">
                        <h2 class="text-center"><?= Security::sanitize($income ?? 0) ?>円</h2>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <div class="card-header">支出</div>
                    <div class="card-body">
                        <h2 class="text-center"><?= Security::sanitize($expense ?? 0) ?>円</h2>
                    </div>
                </div>
            </div>
            <div class="row my-2">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">カテゴリ別収入</div>
                        <div class="card-body">
                            <canvas id="category_income" class="responsive"></canvas>

                            <script>
                                const category_income_label = <?php echo json_encode($category_income_label); ?>;
                                const category_income_amount = <?php echo json_encode($category_income_amount); ?>;

                                const ctx1 = document.getElementById('category_income').getContext('2d');
                                new Chart(ctx1, {
                                    type: 'bar',
                                    data: {
                                        labels: category_income_label,
                                        datasets: [{
                                            label: '収入',
                                            data: category_income_amount
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false
                                    }
                                })
                            </script>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">カテゴリ別支出</div>
                        <div class="card-body">
                            <canvas id="category_expense" class="responsive"></canvas>

                            <script>
                                const category_expense_label = <?php echo json_encode($category_expense_label); ?>;
                                const category_expense_amount = <?php echo json_encode($category_expense_amount); ?>;

                                const ctx2 = document.getElementById('category_expense').getContext('2d');
                                new Chart(ctx2, {
                                    type: 'bar',
                                    data: {
                                        labels: category_expense_label,
                                        datasets: [{
                                            label: '支出',
                                            data: category_expense_amount
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false
                                    }
                                })
                            </script>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">記録</div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>日付</th>
                                <th>収入/支出</th>
                                <th>カテゴリ</th>
                                <th>金額</th>
                                <th>詳細</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($records)) : ?>
                                <tr>
                                    <td class="text-center" colspan="5">記録なし</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($records as $record) : ?>
                                    <tr>
                                        <td><?= Security::sanitize($record['date']) ?></td>
                                        <td><?= $record['balance_flag'] == 1 ? '収入' : '支出' ?></td>
                                        <td><?= Security::sanitize($record['category_name'] ?? 'その他') ?></td>
                                        <td><?= Security::sanitize($record['amount']) ?>円</td>
                                        <td>
                                            <form action="./record/detail.php" method="get">
                                                <input type="hidden" name="id" value="<?= Security::sanitize($record['id']) ?>">
                                                <input type="submit" value="詳細" class="btn btn-outline-info">
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
</body>

</html>