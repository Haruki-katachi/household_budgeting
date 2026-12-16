<?php
session_start();

require_once(__DIR__ . '/class/util/Security.php');
require_once(__DIR__ . '/class/db/BalanceRecords.php');

if (!isset($_SESSION['user'])) {
    header('Location: ./user/index.php');
    exit();
}

$today = new DateTimeImmutable('today');
$year = $today->format('Y');
$month = $today->format('m');

try {
    $db = new BalanceRecords();
    $month_income = $db->selectMonthIncome($_SESSION['user']['id'], $year, $month);
    $month_expense = $db->selectMonthExpense($_SESSION['user']['id'], $year, $month);
    $month_balance = $month_income - $month_expense;

    $year_income = $db->selectYearIncome($_SESSION['user']['id'], $year);
    $year_expense = $db->selectYearExpense($_SESSION['user']['id'], $year);
    $year_balance = $year_income - $year_expense;

    $month_category_income = $db->selectMonthIncomeGroupByCategoryName($_SESSION['user']['id'], $year, $month);
    $month_category_expense = $db->selectMonthExpenseGroupByCategoryName($_SESSION['user']['id'], $year, $month);

    $month_category_income_label = [];
    $month_category_income_amount = [];
    $month_category_expense_label = [];
    $month_category_expense_amount = [];

    foreach($month_category_income as $row) {
        $month_category_income_label[] = $row['category_name'] ?? 'その他';
        $month_category_income_amount[] = $row['total_amount'];
    }

    foreach($month_category_expense as $row) {
        $month_category_expense_label[] = $row['category_name'] ?? 'その他';
        $month_category_expense_amount[] = $row['total_amount'];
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
    <title>家計簿アプリ</title>
</head>

<body>
    <div class="container">
        <?php include(__DIR__ . '/etc/include/header.php'); ?>
        <?php if (isset($_SESSION['err_msg'])) : ?>
            <div class="alert alert-danger" role="alert"><?= Security::sanitize($_SESSION['err_msg']) ?></div>
            <?php unset($_SESSION['err_msg']); ?>
        <?php endif; ?>
        <?php if(isset($_SESSION['msg'])) : ?>
            <div class="alert alert-success" role="alert"><?= Security::sanitize($_SESSION['msg']) ?></div>
            <?php unset($_SESSION['msg']); ?>
        <?php endif; ?>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100 my-2">
                    <div class="card-header">今月の収支</div>
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <h2><?= Security::sanitize($month_balance ?? 0) ?>円</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 my-2">
                    <div class="card-header">今年の収支</div>
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <h2><?= Security::sanitize($year_balance ?? 0) ?>円</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100 my-2">
                    <div class="card-header">今月のカテゴリ別収入</div>
                    <div class="card-body">
                        <?php if(empty($month_category_income)) : ?>
                            <div class="alert alert-danger" role="alert">データなし</div>
                        <?php else : ?>
                            <canvas id="incomeChart"></canvas>
                            <h2 class="text-center">合計：<?= $month_income ?>円</h2>
                            <script>
                                const ctx1 = document.getElementById('incomeChart').getContext('2d');

                                new Chart(ctx1, {
                                    type: 'doughnut',
                                    data: {
                                        labels: <?php echo json_encode($month_category_income_label); ?>,
                                        datasets: [{
                                            data: <?php echo json_encode($month_category_income_amount); ?>
                                        }]
                                    }
                                })
                            </script>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 my-2">
                    <div class="card-header">今月のカテゴリ別支出</div>
                    <div class="card-body">
                        <?php if(empty($month_category_expense)) : ?>
                            <div class="alert alert-danger" role="alert">データなし</div>
                        <?php else : ?>
                            <canvas id="expenseChart"></canvas>
                            <h2 class="text-center">合計：<?= $month_expense ?>円</h2>
                            <script>
                                const ctx2 = document.getElementById('expenseChart').getContext('2d');
                                new Chart(ctx2, {
                                    type: 'doughnut',
                                    data: {
                                        labels: <?php echo json_encode($month_category_expense_label); ?>,
                                        datasets: [{
                                            data: <?php echo json_encode($month_category_expense_amount); ?>
                                        }]
                                    }
                                })
                            </script>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>