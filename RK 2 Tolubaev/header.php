<?php
$page = basename($_SERVER['SCRIPT_NAME']);
$user = $_SESSION['user'] ?? null;
$count = 0;
if ($user) {
    $q = $db->prepare('SELECT COALESCE(SUM(quantity), 0) FROM cart WHERE user_id = ?');
    $q->execute([$user['id']]);
    $count = $q->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?> | VoltPC</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<header class="header" id="top">
    <div class="wrap nav-wrap">
        <a class="logo" href="index.php"><span class="logo-icon" aria-hidden="true">V</span>Volt<span>PC</span></a>
        <nav class="nav" aria-label="Основная навигация">
            <a class="<?= $page === 'index.php' ? 'active' : '' ?>" href="index.php">Главная</a>
            <a class="<?= in_array($page, ['shop.php', 'product.php']) ? 'active' : '' ?>" href="shop.php">Магазин</a>
            <a class="<?= $page === 'about.php' ? 'active' : '' ?>" href="about.php">О магазине</a>
            <a href="index.php#categories">Категории</a>
            <a href="#contacts">Контакты</a>
        </nav>
        <div class="account">
            <?php if ($user): ?>
                <a class="btn secondary cart-link" href="cart.php">Список <span class="count"><?= (int)$count ?></span></a>
                <details class="account-menu">
                    <summary class="btn secondary"><?= h($user['name']) ?></summary>
                    <div class="login-box">
                        <p><?= h($user['email']) ?></p>
                        <a class="btn secondary" href="feedback.php">Обратная связь</a>
                        <form action="action.php" method="post">
                            <?= token() ?>
                            <input type="hidden" name="action" value="logout">
                            <button class="btn" type="submit">Выйти</button>
                        </form>
                    </div>
                </details>
            <?php else: ?>
                <details class="account-menu" id="login">
                    <summary class="btn">Войти</summary>
                    <div class="login-box">
                        <h3>Вход в аккаунт</h3>
                        <form action="action.php" method="post" class="stack">
                            <?= token() ?>
                            <input type="hidden" name="action" value="login">
                            <label>Электронная почта<input type="email" name="email" required maxlength="190" autocomplete="email"></label>
                            <label>Пароль<input type="password" name="password" required autocomplete="current-password"></label>
                            <button type="submit" class="btn">Войти</button>
                        </form>
                        <a href="register.php" class="text-link">Создать аккаунт →</a>
                    </div>
                </details>
                <a href="register.php" class="btn secondary">Регистрация</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<main class="wrap main">
    <?php if (isset($_SESSION['flash'])): ?>
        <div role="status" class="notice <?= h($_SESSION['flash']['type']) ?>"><?= h($_SESSION['flash']['text']) ?></div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
