</main>
<footer class="footer" id="contacts">
    <div class="wrap">
        <div class="footer-grid">
            <div>
                <a class="logo" href="index.php"><span class="logo-icon" aria-hidden="true">V</span>Volt<span>PC</span></a>
                <p>Комплектующие для мощных компьютеров.</p>
            </div>
            <div><h3>Магазин</h3><a href="shop.php">Каталог</a><a href="about.php#delivery">Доставка и гарантия</a><a href="about.php">О нас</a></div>
            <div><h3>Контакты</h3><p>Москва · 10:00–20:00</p><p>info@voltpc.example</p><?php if ($user): ?><a href="feedback.php">Написать нам</a><?php else: ?><a href="#login" class="open-login">Войти для обратной связи</a><?php endif; ?></div>
        </div>
        <div class="footer-bottom"><span>© <?= date('Y') ?> VoltPC. Учебный проект.</span><a href="#top">Наверх ↑</a></div>
    </div>
</footer>
</body>
</html>
