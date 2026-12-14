<?php
require 'db.php';
$title = 'Главная';
$slides = $db->query('SELECT * FROM products WHERE id IN (1, 3, 5) ORDER BY id')->fetchAll();
$cats = $db->query('SELECT categories.id, categories.name, COUNT(products.id) AS total FROM categories LEFT JOIN products ON products.category_id = categories.id GROUP BY categories.id, categories.name ORDER BY categories.id')->fetchAll();
$items = $db->query('SELECT * FROM products WHERE id IN (1, 3, 9) ORDER BY id')->fetchAll();
require 'header.php';
?>
<section class="slider" aria-label="Рекомендуемые товары">
    <?php foreach ($slides as $i => $item): ?>
        <article class="slide <?= $i === 0 ? 'shown' : '' ?>" <?= $i !== 0 ? 'hidden' : '' ?>>
            <div class="slide-text">
                <span class="eyebrow">VOLTPC / ВЫБОР МАГАЗИНА</span>
                <h1><?= h($item['name']) ?></h1>
                <p><?= h($item['short_text']) ?></p>
                <strong class="hero-price"><?= price($item['price']) ?></strong>
                <div class="actions"><a class="btn" href="product.php?id=<?= $item['id'] ?>">Подробнее →</a><a class="btn secondary" href="shop.php">Весь каталог</a></div>
            </div>
            <?php photo($item, 'hero-photo'); ?>
        </article>
    <?php endforeach; ?>
    <?php if ($slides): ?>
        <div class="slider-controls">
            <div class="dots"><?php foreach ($slides as $i => $item): ?><button type="button" class="dot <?= $i === 0 ? 'active' : '' ?>" aria-label="Слайд <?= $i + 1 ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"></button><?php endforeach; ?></div>
            <div class="arrows"><button class="arrow" id="prev" type="button" aria-label="Предыдущий слайд">‹</button><button class="arrow" id="pause" type="button" aria-label="Приостановить слайд-шоу">Ⅱ</button><button class="arrow" id="next" type="button" aria-label="Следующий слайд">›</button></div>
        </div>
    <?php endif; ?>
</section>
<section class="section" id="categories">
    <div class="section-head"><div><span class="eyebrow">КАТАЛОГ</span><h2>Всё для сборки ПК</h2></div><a class="text-link" href="shop.php">Все товары →</a></div>
    <div class="category-grid">
        <?php foreach ($cats as $i => $cat): ?>
            <a class="category" href="shop.php?category=<?= $cat['id'] ?>"><span class="category-num"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span><h3><?= h($cat['name']) ?></h3><span class="muted"><?= (int)$cat['total'] ?> модели</span><span class="category-arrow">↗</span></a>
        <?php endforeach; ?>
    </div>
</section>
<section class="section" id="popular">
    <div class="section-head"><div><span class="eyebrow">НАШ ВЫБОР</span><h2>Популярные комплектующие</h2></div></div>
    <div class="product-grid">
        <?php foreach ($items as $item): ?>
            <article class="card product-card">
                <a href="product.php?id=<?= $item['id'] ?>"><?php photo($item); ?></a>
                <div class="card-body"><span class="badge">В каталоге</span><h3><a href="product.php?id=<?= $item['id'] ?>"><?= h($item['name']) ?></a></h3><p><?= h($item['short_text']) ?></p><div class="product-bottom"><strong><?= price($item['price']) ?></strong><a class="text-link" href="product.php?id=<?= $item['id'] ?>">Подробнее →</a></div></div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<section class="section about-strip" id="about">
    <div><span class="eyebrow">О VOLTPC</span><h2>Мощность без компромиссов</h2><p>VoltPC — магазин компьютерных компонентов для геймеров, разработчиков и тех, кто собирает производительные рабочие станции. В каталоге собраны флагманские модели для всех основных частей компьютера.</p><a class="btn secondary" href="about.php">О магазине →</a></div>
    <div class="stats"><div><strong><?= count($cats) ?></strong><span>категорий</span></div><div><strong><?= array_sum(array_column($cats, 'total')) ?></strong><span>комплектующих</span></div></div>
</section>
<?php require 'footer.php'; ?>
