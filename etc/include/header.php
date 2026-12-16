<?php
require_once(__DIR__ . '/../../class/util/Security.php');

if (isset($_SESSION['token'])) {
    $token = $_SESSION['token'];
} else {
    $token = Security::generateToken();
}
?>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand h1" href="/household_budgeting/index.php">家計簿アプリ</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="/household_budgeting/index.php">ホーム</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/household_budgeting/month.php">月別データ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/household_budgeting/record/register.php">記録登録</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        その他
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/household_budgeting/setting/category.php">カテゴリ設定</a></li>
                        <li><a class="dropdown-item" href="/household_budgeting/user/edit.php">アカウント修正</a></li>
                    </ul>
                </li>
            </ul>
            <div class="d-flex align-items-center">
                <p class="mb-0 me-3"><?= Security::sanitize($_SESSION['user']['name']) ?>さん</p>
                <form action="/household_budgeting/user/logout.php" method="post">
                    <input type="hidden" name="token" value="<?= $token ?>">
                    <input type="submit" value="ログアウト" class="btn btn-outline-primary">
                </form>
            </div>
        </div>
    </div>
</nav>