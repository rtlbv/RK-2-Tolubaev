<?php
session_start();

try {
    $db = new PDO('mysql:host=localhost;dbname=database;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    http_response_code(503);
    exit('Не удалось подключиться к базе данных. Проверьте MySQL и импорт файла database.sql.');
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function price($value) {
    return number_format($value, 0, ',', ' ') . ' ₽';
}

function go($page) {
    header('Location: ' . $page);
    exit;
}

function flash($text, $type = 'success') {
    $_SESSION['flash'] = ['text' => $text, 'type' => $type];
}

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

function token() {
    return '<input type="hidden" name="token" value="' . h($_SESSION['token']) . '">';
}

function checkToken() {
    if (!hash_equals($_SESSION['token'], (string)($_POST['token'] ?? ''))) {
        http_response_code(403);
        exit('Обновите страницу и повторите действие.');
    }
}

function needLogin() {
    if (empty($_SESSION['user'])) {
        flash('Войдите в аккаунт, чтобы продолжить.', 'error');
        go('index.php');
    }
}

function photo($item, $class = '') {
    $file = 'image/' . basename($item['image']);
    ?>
    <div class="photo <?= h($class) ?>">
        <?php if (is_file(__DIR__ . '/' . $file)): ?>
            <img src="<?= h($file) ?>" alt="<?= h($item['name']) ?>">
        <?php else: ?>
            <span class="photo-empty"><span class="chip-icon"></span><span><?= h($item['name']) ?></span><small>Фото товара</small></span>
        <?php endif; ?>
    </div>
    <?php
}

function addButton($item, $back = 'shop.php') {
    if ($item['stock'] == 0) {
        echo '<span class="muted">Нет в наличии</span>';
    } elseif (!empty($_SESSION['user'])) { ?>
        <form action="action.php" method="post" class="inline">
            <?= token() ?>
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
            <input type="hidden" name="back" value="<?= h($back) ?>">
            <button type="submit" class="btn">В список +</button>
        </form>
    <?php } else { ?>
        <a href="#login" class="btn open-login">Войти для покупки</a>
    <?php }
}
