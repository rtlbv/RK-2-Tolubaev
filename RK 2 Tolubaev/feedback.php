<?php
require 'db.php';
needLogin();
$title = 'Обратная связь';
$q = $db->prepare('SELECT subject, message, created_at FROM messages WHERE user_id = ? ORDER BY id DESC');
$q->execute([$_SESSION['user']['id']]);
$messages = $q->fetchAll();
require 'header.php';
?>
<section class="page-head"><span class="eyebrow">ПОДДЕРЖКА</span><h1>Обратная связь</h1><p>Задайте вопрос о комплектующих или оставьте предложение.</p></section>
<div class="detail-more">
    <section class="panel"><h2>Новое сообщение</h2><form action="action.php" method="post" class="stack"><?= token() ?><input type="hidden" name="action" value="message"><label>Ваше имя<input value="<?= h($user['name']) ?>" readonly></label><label>Электронная почта<input value="<?= h($user['email']) ?>" readonly></label><label>Тема<input name="subject" required maxlength="150"></label><label>Сообщение<textarea name="message" rows="6" required maxlength="3000" placeholder="Напишите ваш вопрос"></textarea></label><button class="btn" type="submit">Отправить</button></form></section>
    <section class="panel"><h2>Мои обращения</h2><?php if (!$messages): ?><p>Вы ещё не отправляли сообщений.</p><?php endif; ?><?php foreach ($messages as $m): ?><article class="message"><span class="muted"><?= h(date('d.m.Y H:i', strtotime($m['created_at']))) ?></span><h3><?= h($m['subject']) ?></h3><p><?= nl2br(h($m['message'])) ?></p><span class="badge">Сохранено</span></article><?php endforeach; ?></section>
</div>
<?php require 'footer.php'; ?>
