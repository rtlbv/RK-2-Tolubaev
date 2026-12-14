<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('index.php');
checkToken();
$action = $_POST['action'] ?? '';

if ($action === 'register') {
    if (!empty($_SESSION['user'])) go('index.php');
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    if ($name === '' || strlen($name) > 320 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || strlen($pass) < 6 || strlen($pass) > 72 || $pass !== ($_POST['repeat'] ?? '')) {
        flash('Проверьте имя, почту и совпадение паролей (от 6 до 72 байт).', 'error');
        go('register.php');
    }
    $q = $db->prepare('SELECT id FROM users WHERE email = ?');
    $q->execute([$email]);
    if ($q->fetch()) {
        flash('Такой адрес уже зарегистрирован.', 'error');
        go('register.php');
    }
    try {
        $q = $db->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
        $q->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
    } catch (PDOException $e) {
        flash('Не удалось создать аккаунт. Проверьте введённые данные.', 'error');
        go('register.php');
    }
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => (int)$db->lastInsertId(), 'name' => $name, 'email' => $email];
    flash('Аккаунт создан. Добро пожаловать!');
    go('shop.php');
}

if ($action === 'login') {
    $q = $db->prepare('SELECT * FROM users WHERE email = ?');
    $q->execute([strtolower(trim($_POST['email'] ?? ''))]);
    $user = $q->fetch();
    if (!$user || !password_verify($_POST['password'] ?? '', $user['password'])) {
        flash('Неверная почта или пароль.', 'error');
        go('index.php#login');
    }
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']];
    flash('Вы вошли в аккаунт.');
    go('shop.php');
}

if ($action === 'logout') {
    unset($_SESSION['user']);
    session_regenerate_id(true);
    flash('Вы вышли из аккаунта.');
    go('index.php');
}

needLogin();
$user = $_SESSION['user']['id'];
$id = (int)($_POST['id'] ?? 0);

if ($action === 'add' || $action === 'quantity') {
    $back = 'cart.php';
    if ($action === 'add') {
        $back = ($_POST['back'] ?? '') === 'product.php?id=' . $id ? 'product.php?id=' . $id : 'shop.php';
    }
    $q = $db->prepare('SELECT stock FROM products WHERE id = ?');
    $q->execute([$id]);
    $stock = (int)$q->fetchColumn();
    $q = $db->prepare('SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?');
    $q->execute([$user, $id]);
    $old = (int)$q->fetchColumn();
    $num = $action === 'add' ? $old + 1 : (int)($_POST['quantity'] ?? 0);
    if ($num < 1 || $num > $stock) {
        flash('Недостаточно товара в наличии или указано неверное количество.', 'error');
        go($back);
    }
    if ($old) {
        $q = $db->prepare('UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?');
        $q->execute([$num, $user, $id]);
    } elseif ($action === 'add') {
        $q = $db->prepare('INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)');
        $q->execute([$user, $id, $num]);
    }
    flash($action === 'add' ? 'Товар добавлен в список покупок.' : 'Количество обновлено.');
    go($back);
}

if ($action === 'remove') {
    $q = $db->prepare('DELETE FROM cart WHERE user_id = ? AND product_id = ?');
    $q->execute([$user, $id]);
    flash('Товар удалён из списка.');
    go('cart.php');
}

if ($action === 'message') {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($subject === '' || $message === '' || strlen($subject) > 600 || strlen($message) > 12000) {
        flash('Заполните тему и сообщение.', 'error');
        go('feedback.php');
    }
    try {
        $q = $db->prepare('INSERT INTO messages (user_id, subject, message) VALUES (?, ?, ?)');
        $q->execute([$user, $subject, $message]);
        flash('Сообщение сохранено. Спасибо за обращение!');
    } catch (PDOException $e) {
        flash('Не удалось сохранить сообщение. Проверьте длину темы.', 'error');
    }
    go('feedback.php');
}

go('index.php');
