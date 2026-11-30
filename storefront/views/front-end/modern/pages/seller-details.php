<div class="pfh-page mb-3">
    <h2><?= $seller['store_name'] ?></h2>
    <p class="text-muted"><?= strip_tags($seller['store_description'] ?? '') ?></p>
</div>
<div class="row g-3">
<?php if (!empty($products)): foreach ($products as $p):
    $variant = (isset($p['variants'][0])) ? $p['variants'][0] : array();
    $special = isset($variant['special_price']) && $variant['special_price'] ? $variant['special_price'] : (isset($variant['price']) ? $variant['price'] : ($p['special_price'] ?? 0));
    $img = (isset($variant['images'][0]) && !empty($variant['images'][0])) ? $variant['images'][0] : ($p['image'] ?? '');
?>
<div class="col-6 col-md-3">
    <div class="card pfh-product-card">
        <a href="<?= base_url('products/details/' . ($p['slug'] ?? $p['id'])) ?>"><img src="<?= $img ?>" alt=""></a>
        <div class="card-body"><h6 class="text-truncate"><?= character_limiter($p['name'] ?? '', 30) ?></h6>
        <span class="pfh-price">&#8377;<?= number_format((float)$special, 2) ?></span></div>
    </div>
</div>
<?php endforeach; else: ?>
<div class="col-12 text-center text-muted">This seller has no products yet.</div>
<?php endif; ?>
</div>
