<?php
require 'db.php';
needLogin();
$title = 'Список покупок';
$q = $db->prepare('SELECT products.*, cart.quantity FROM cart JOIN products ON cart.product_id = products.id WHERE cart.user_id = ? ORDER BY products.id');
$q->execute([$_SESSION['user']['id']]);
$items = $q->fetchAll();
$total = 0;
require 'header.php';
?>
<section class="page-head"><span class="eyebrow">ЛИЧНЫЙ АККАУНТ</span><h1>Список покупок</h1><p>Ваши товары сохраняются в базе данных даже после выхода из аккаунта.</p></section>
<?php if (!$items): ?>
    <div class="panel empty"><h2>Список пока пуст</h2><p>Найдите нужные комплектующие в каталоге.</p><a href="shop.php" class="btn">В магазин →</a></div>
<?php else: ?>
    <div class="table-wrap"><table class="catalog"><thead><tr><th>Товар</th><th>Количество</th><th>Сумма</th><th>Действие</th></tr></thead><tbody>
    <?php foreach ($items as $item): $sum = $item['price'] * $item['quantity']; $total += $sum; ?>
        <tr><td data-label="Товар"><a class="table-product" href="product.php?id=<?= $item['id'] ?>"><?php photo($item, 'thumb'); ?><span><strong><?= h($item['name']) ?></strong><small><?= price($item['price']) ?> за шт.</small></span></a></td>
        <td data-label="Количество"><form action="action.php" method="post" class="qty-form"><?= token() ?><input type="hidden" name="action" value="quantity"><input type="hidden" name="id" value="<?= $item['id'] ?>"><input aria-label="Количество" type="number" name="quantity" min="1" max="<?= max(1, (int)$item['stock']) ?>" value="<?= $item['quantity'] ?>" required><button type="submit" class="btn secondary">OK</button></form></td>
        <td data-label="Сумма" class="table-price"><?= price($sum) ?></td><td data-label="Действие"><form action="action.php" method="post"><?= token() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="id" value="<?= $item['id'] ?>"><button class="btn secondary" type="submit">Удалить</button></form></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
    <div class="panel cart-total"><a class="btn secondary" href="shop.php">← Продолжить выбор</a><div><span class="muted">Общая стоимость</span><strong><?= price($total) ?></strong></div></div>
<?php endif; ?>
<?php require 'footer.php'; ?>
