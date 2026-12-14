<?php
require 'db.php';
if (!empty($_SESSION['user'])) go('index.php');
$title = 'Регистрация';
require 'header.php';
?>
<section class="panel form-panel"><span class="eyebrow">ЛИЧНЫЙ АККАУНТ</span><h1>Регистрация</h1><p>Создайте аккаунт, чтобы сохранять список покупок и писать в магазин.</p>
    <form class="stack" action="action.php" method="post">
        <?= token() ?><input type="hidden" name="action" value="register">
        <label>Имя<input name="name" required maxlength="80" autocomplete="name"></label>
        <label>Электронная почта<input type="email" name="email" required maxlength="190" autocomplete="email"></label>
        <label>Пароль<input type="password" name="password" minlength="6" maxlength="72" required autocomplete="new-password" placeholder="Не менее 6 символов"></label>
        <label>Повторите пароль<input type="password" name="repeat" required minlength="6" maxlength="72" autocomplete="new-password"></label>
        <button type="submit" class="btn">Зарегистрироваться</button>
    </form>
    <p>Уже есть аккаунт? <a href="#login" class="text-link open-login">Войти</a></p>
</section>
<?php require 'footer.php'; ?>
