<?php
$p = $product ?? [];
$variant = (isset($p['variants'][0])) ? $p['variants'][0] : array();
$price = isset($variant['price']) ? $variant['price'] : (isset($p['price']) ? $p['price'] : 0);
$special = isset($variant['special_price']) && $variant['special_price'] ? $variant['special_price'] : ($price ?: 0);
$discount = isset($variant['discount_in_percentage']) ? round($variant['discount_in_percentage']) : 0;
$images = (isset($variant['images']) && !empty($variant['images'])) ? $variant['images'] : [$p['image'] ?? ''];
$rating = isset($p['rating']) ? round((float)$p['rating']) : 0;
?>
<div class="pfh-page">
<div class="row g-4">
    <div class="col-md-6">
        <img src="<?= $images[0] ?? '' ?>" id="pd-main" class="w-100 rounded" style="height:380px;object-fit:cover;background:#f8f8f8;">
        <div class="d-flex gap-2 mt-2 flex-wrap">
            <?php foreach ($images as $i => $im): if (empty($im)) continue; ?>
            <img src="<?= $im ?>" class="rounded pd-thumb" style="width:64px;height:64px;object-fit:cover;cursor:pointer;border:<?= $i == 0 ? '2px solid #e91e63' : '1px solid #ddd' ?>;">
            <?php endforeach; ?>
        </div>
    </div>
    <div class="col-md-6">
        <h2><?= $p['name'] ?? '' ?></h2>
        <div class="mb-2">
            <?php for ($i = 1; $i <= 5; $i++): ?><i class="fas fa-star" style="color:<?= $i <= $rating ? '#f5a623' : '#ddd' ?>"></i><?php endfor; ?>
            <small class="text-muted">(<?= $p['no_of_ratings'] ?? 0 ?> ratings)</small>
        </div>
        <?php if ($discount > 0): ?><span class="pfh-badge" style="position:static;display:inline-block"><?= $discount ?>% OFF</span><?php endif; ?>
        <h3 class="pfh-price mt-2">&#8377;<?= number_format((float)$special, 2) ?>
            <?php if ((float)$price > (float)$special): ?><span class="pfh-old-price fs-5">&#8377;<?= number_format((float)$price, 2) ?></span><?php endif; ?>
        </h3>
        <p class="text-muted"><?= strip_tags($p['short_description'] ?? '') ?></p>
        <table class="table table-sm small">
            <?php if (!empty($p['warranty_period'])): ?><tr><th>Warranty</th><td><?= $p['warranty_period'] ?></td></tr><?php endif; ?>
            <?php if (!empty($p['guarantee_period'])): ?><tr><th>Guarantee</th><td><?= $p['guarantee_period'] ?></td></tr><?php endif; ?>
            <?php if (!empty($p['made_in'])): ?><tr><th>Made in</th><td><?= $p['made_in'] ?></td></tr><?php endif; ?>
            <?php if (isset($p['is_returnable']) && $p['is_returnable'] == 1): ?><tr><th>Returnable</th><td>Yes</td></tr><?php endif; ?>
            <?php if (isset($p['cod_allowed']) && $p['cod_allowed'] == 1): ?><tr><th>COD</th><td>Available</td></tr><?php endif; ?>
        </table>
        <div class="d-flex gap-2 mt-3">
            <button class="btn btn-dark btn-lg add-to-cart-btn" data-variant-id="<?= $variant['id'] ?? '' ?>"><i class="fas fa-cart-plus"></i> Add to Cart</button>
            <a href="<?= base_url('cart') ?>" class="btn btn-outline-dark btn-lg">Go to Cart</a>
        </div>
        <div class="mt-4 text-muted small">
            Sold by: <a href="<?= base_url('sellers/details/' . ($p['seller_id'] ?? '')) ?>"><?= $p['store_name'] ?? 'Seller' ?></a>
        </div>
    </div>
</div>
<div class="mt-4">
    <h5>Description</h5>
    <?= $p['description'] ?? '' ?>
</div>
<?php if (isset($p['extra_description']) && !empty($p['extra_description'])): ?>
<div class="mt-3"><h5>More details</h5><?= $p['extra_description'] ?></div>
<?php endif; ?>
</div>
<script>
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.pd-thumb').forEach(function(t){
        t.addEventListener('click', function(){
            document.getElementById('pd-main').src = t.src;
        });
    });
});
</script>
