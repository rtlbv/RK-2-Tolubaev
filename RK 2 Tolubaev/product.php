<?php
require 'db.php';
$id = (int)($_GET['id'] ?? 0);
$q = $db->prepare('SELECT products.*, categories.name AS category FROM products JOIN categories ON products.category_id = categories.id WHERE products.id = ?');
$q->execute([$id]);
$item = $q->fetch();
if (!$item) {
    http_response_code(404);
    $title = 'Товар не найден';
    require 'header.php';
    echo '<div class="panel empty"><h1>Товар не найден</h1><a class="btn" href="shop.php">В каталог</a></div>';
    require 'footer.php';
    exit;
}
$q = $db->prepare('SELECT name, value FROM specs WHERE product_id = ? ORDER BY id');
$q->execute([$id]);
$specs = $q->fetchAll();
$title = $item['name'];
require 'header.php';
?>
<div class="crumb"><a href="index.php">Главная</a> / <a href="shop.php">Магазин</a> / <a href="shop.php?category=<?= $item['category_id'] ?>"><?= h($item['category']) ?></a></div>
<section class="detail">
    <?php photo($item, 'detail-photo'); ?>
    <div class="panel detail-info"><span class="eyebrow"><?= h($item['category']) ?></span><h1><?= h($item['name']) ?></h1><p><?= h($item['short_text']) ?></p><strong class="hero-price"><?= price($item['price']) ?></strong><p class="stock <?= $item['stock'] ? '' : 'out' ?>"><?= $item['stock'] ? 'В наличии: ' . (int)$item['stock'] . ' шт.' : 'Нет в наличии' ?></p><?php addButton($item, 'product.php?id=' . $id); ?><p class="muted">Добавьте товар в личный список покупок.</p></div>
</section>
<div class="detail-more section">
    <section class="panel" id="specs"><h2>Характеристики</h2><table class="specs"><tbody><?php foreach ($specs as $spec): ?><tr><th scope="row"><?= h($spec['name']) ?></th><td><?= h($spec['value']) ?></td></tr><?php endforeach; ?></tbody></table></section>
    <section class="panel" id="description"><h2>Описание</h2><p><?= h($item['description']) ?></p><a class="text-link" href="shop.php?category=<?= $item['category_id'] ?>">Другие товары категории →</a></section>
</div>
<?php require 'footer.php'; ?>
