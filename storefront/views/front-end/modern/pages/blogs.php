<h2 class="pfh-section-title">Blogs</h2>
<?php if (isset($blogs) && !empty($blogs)): foreach ($blogs as $b): ?>
<div class="card mb-3 p-3"><h5><?= isset($b['title']) ? $b['title'] : '' ?></h5><p class="text-muted"><?= isset($b['short_description']) ? strip_tags($b['short_description']) : '' ?></p></div>
<?php endforeach; else: ?><p class="text-muted">No blogs yet.</p><?php endif; ?>
