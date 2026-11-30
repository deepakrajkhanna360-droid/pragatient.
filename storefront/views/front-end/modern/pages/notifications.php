<h2 class="pfh-section-title">Notifications</h2>
<?php if (empty($notifications)): ?><div class="pfh-page text-center text-muted">No notifications yet.</div>
<?php else: foreach ($notifications as $n): ?>
<div class="card mb-2 p-3"><strong><?= $n['title'] ?? '' ?></strong><p class="mb-0 small text-muted"><?= strip_tags($n['message'] ?? '') ?></p></div>
<?php endforeach; endif; ?>
