<?php
require 'db.php';
$title = 'Магазин';
$cats = $db->query('SELECT * FROM categories ORDER BY id')->fetchAll();
$cat = (int)($_GET['category'] ?? 0);
$search = trim((string)($_GET['search'] ?? ''));
$sort = $_GET['sort'] ?? 'default';
$orders = ['default' => 'products.id', 'low' => 'price ASC, products.id', 'high' => 'price DESC, products.id', 'name' => 'products.name'];
$sql = 'SELECT products.*, categories.name AS category FROM products JOIN categories ON products.category_id = categories.id WHERE 1=1';
$args = [];
if ($cat > 0) {
    $sql .= ' AND category_id = ?';
    $args[] = $cat;
}
if ($search !== '') {
    $sql .= ' AND (products.name LIKE ? OR categories.name LIKE ?)';
    $args[] = '%' . $search . '%';
    $args[] = '%' . $search . '%';
}
$sql .= ' ORDER BY ' . ($orders[$sort] ?? $orders['default']);
$q = $db->prepare($sql);
$q->execute($args);
$items = $q->fetchAll();
require 'header.php';
?>
<section class="page-head"><span class="eyebrow">КАТАЛОГ VOLTPC</span><h1>Магазин комплектующих</h1><p>Флагманские модели для каждой части вашего компьютера.</p></section>
<form action="shop.php" method="get" class="filters panel">
    <label>Поиск<input type="search" name="search" placeholder="Например, RTX 5090" value="<?= h($search) ?>"></label>
    <label>Категория<select name="category"><option value="0">Все категории</option><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $cat == $c['id'] ? 'selected' : '' ?>><?= h($c['name']) ?></option><?php endforeach; ?></select></label>
    <label>Сортировка<select name="sort"><option value="default">По умолчанию</option><option value="low" <?= $sort === 'low' ? 'selected' : '' ?>>Сначала дешевле</option><option value="high" <?= $sort === 'high' ? 'selected' : '' ?>>Сначала дороже</option><option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>По названию</option></select></label>
    <button class="btn" type="submit">Найти</button><a class="btn secondary" href="shop.php">Сбросить</a>
</form>
<p class="muted results">Найдено товаров: <?= count($items) ?></p>
<?php if (!$items): ?>
    <div class="panel empty"><h2>Ничего не найдено</h2><p>Измените запрос или выберите другую категорию.</p><a class="btn" href="shop.php">Все товары</a></div>
<?php else: ?>
    <div class="table-wrap"><table class="catalog"><thead><tr><th>Товар</th><th>Краткое описание</th><th>Цена</th><th>Действие</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?>
        <tr><td data-label="Товар"><a class="table-product" href="product.php?id=<?= $item['id'] ?>"><?php photo($item, 'thumb'); ?><span><small><?= h($item['category']) ?></small><strong><?= h($item['name']) ?></strong></span></a></td><td data-label="Описание"><?= h($item['short_text']) ?></td><td data-label="Цена" class="table-price"><?= price($item['price']) ?></td><td data-label="Действие"><div class="row-actions"><a class="btn secondary" href="product.php?id=<?= $item['id'] ?>">Подробнее</a><?php addButton($item); ?></div></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
<?php endif; ?>
<?php require 'footer.php'; ?>
