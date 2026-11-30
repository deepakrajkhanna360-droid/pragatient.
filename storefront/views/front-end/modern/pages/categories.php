<h2 class="pfh-section-title">All Categories</h2>
<div class="d-flex flex-wrap gap-4">
<?php if (isset($categories) && !empty($categories)): foreach ($categories as $c): ?>
    <div class="text-center">
        <a href="<?= base_url('products/category/' . $c['slug']) ?>">
            <img src="<?= $c['image'] ?>" class="pfh-cat-circle" alt="<?= $c['name'] ?>">
            <p class="mt-2 mb-0 fw-semibold"><?= $c['name'] ?></p>
        </a>
    </div>
<?php endforeach; endif; ?>
</div>
