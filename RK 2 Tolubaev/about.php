<?php
require 'db.php';
$title = 'О магазине';
require 'header.php';
?>
<section class="page-head"><span class="eyebrow">О НАС</span><h1>VoltPC — магазин для тех, кто собирает ПК</h1><p>Комплектующие для игр, разработки и профессиональной работы.</p></section>
<section class="panel about-intro"><h2>Что можно найти у нас</h2><p>Мы собрали каталог из восьми категорий: видеокарты, процессоры, материнские платы, оперативная память, SSD, блоки питания, охлаждение и корпуса. В каждой категории представлены две производительные модели. На страницах товаров можно сравнить характеристики, проверить наличие и сохранить подходящие компоненты в список покупок.</p><a class="btn" href="shop.php">Перейти в каталог →</a></section>
<section class="section" id="delivery"><div class="section-head"><h2>Покупателям</h2></div><div class="product-grid"><article class="panel"><span class="eyebrow">01</span><h3>Подбор компонентов</h3><p>Проверяйте сокет процессора, форм-фактор платы, размеры корпуса и мощность блока питания перед сборкой.</p></article><article class="panel"><span class="eyebrow">02</span><h3>Доставка</h3><p>В учебном магазине заказ не оформляется. Список покупок помогает сохранить выбранные позиции и посчитать стоимость сборки.</p></article><article class="panel"><span class="eyebrow">03</span><h3>Гарантия</h3><p>Для реальной покупки условия гарантии и доставки необходимо уточнять у продавца. Цены и остатки в каталоге демонстрационные.</p></article></div></section>
<section class="panel" id="help"><h2>Есть вопросы?</h2><p>Войдите в аккаунт, чтобы отправить сообщение через форму обратной связи.</p><?php if ($user): ?><a href="feedback.php" class="btn">Написать нам</a><?php else: ?><a href="#login" class="btn open-login">Войти</a><?php endif; ?></section>
<?php require 'footer.php'; ?>
