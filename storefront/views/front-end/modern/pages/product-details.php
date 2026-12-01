<?php
$p = $product ?? [];
$variant = (isset($p['variants'][0])) ? $p['variants'][0] : array();
$price = isset($variant['price']) ? $variant['price'] : (isset($p['price']) ? $p['price'] : 0);
$special = isset($variant['special_price']) && $variant['special_price'] ? $variant['special_price'] : ($price ?: 0);
$discount = isset($variant['discount_in_percentage']) ? round($variant['discount_in_percentage']) : 0;
$images = (isset($variant['images']) && !empty($variant['images'])) ? $variant['images'] : [$p['image'] ?? ''];
$rating = isset($p['rating']) ? round((float)$p['rating']) : 0;
$tags = (isset($p['tags']) && !empty($p['tags'])) ? json_decode((string)$p['tags'], true) : [];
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
        <div class="pfh-usp d-inline-flex gap-3 py-1 px-3 mb-3">
            <span><i class="fas fa-tags"></i> Best Prices</span>
            <span><i class="fas fa-hand-holding-dollar"></i> Cash on Delivery</span>
            <?php if (isset($p['is_returnable']) && $p['is_returnable'] == 1): ?><span><i class="fas fa-rotate-left"></i> 1-day Returns</span><?php endif; ?>
        </div>
        <div class="pfh-pincode input-group input-group-sm mb-3" style="max-width:300px">
            <input class="form-control" id="pfh-pin" placeholder="Pincode" inputmode="numeric" maxlength="6">
            <button class="btn btn-outline-dark" type="button" id="pfh-pincheck">Check</button>
        </div>
        <div id="pfh-pinresult" class="small mb-2" hidden></div>
        <h6 class="mt-2">Product Details</h6>
        <table class="table table-sm small pfh-details-table">
            <?php if (!empty($p['warranty_period'])): ?><tr><th>Warranty</th><td><?= $p['warranty_period'] ?></td></tr><?php endif; ?>
            <?php if (!empty($p['guarantee_period'])): ?><tr><th>Guarantee</th><td><?= $p['guarantee_period'] ?></td></tr><?php endif; ?>
            <?php if (!empty($p['made_in'])): ?><tr><th>Made in</th><td><?= $p['made_in'] ?></td></tr><?php endif; ?>
            <tr><th>Returns</th><td><?= (isset($p['is_returnable']) && $p['is_returnable'] == 1) ? '1-day returns' : 'Not returnable' ?></td></tr>
            <tr><th>Cancellation</th><td><?= (isset($p['is_cancelable']) && $p['is_cancelable'] == 1) ? 'Cancelable till ' . ($p['cancelable_till'] ?? 'received') : 'Not cancelable' ?></td></tr>
            <tr><th>Cash on Delivery</th><td><?= (isset($p['cod_allowed']) && $p['cod_allowed'] == 0) ? 'Not available' : 'Available' ?></td></tr>
        </table>
        <div class="d-flex gap-2 mt-3">
            <button class="btn btn-dark btn-lg add-to-cart-btn" data-variant-id="<?= $variant['id'] ?? '' ?>"><i class="fas fa-cart-plus"></i> Add to Cart</button>
            <a href="<?= base_url('cart') ?>" class="btn btn-outline-dark btn-lg">Go to Cart</a>
        </div>
        <div class="pfh-seller-box mt-4 d-flex align-items-center gap-3">
            <?php $slogo = isset($p['seller_profile']) ? $p['seller_profile'] : ''; ?>
            <?php if (!empty($slogo)): ?><img src="<?= $slogo ?>" alt="<?= $p['store_name'] ?? 'Seller' ?>" class="pfh-seller-logo"><?php endif; ?>
            <div>
                <div class="fw-semibold"><?= $p['store_name'] ?? 'Seller' ?></div>
                <small class="text-muted"><?= isset($p['store_description']) ? $p['store_description'] : '' ?></small>
            </div>
            <a href="<?= base_url('sellers/details/' . ($p['seller_id'] ?? '')) ?>" class="btn btn-sm btn-outline-dark ms-auto">View Shop</a>
        </div>
    </div>
</div>
<div class="mt-4">
    <h5>Description</h5>
    <?= $p['description'] ?? '' ?>
</div>
<?php if (!empty($tags)): ?>
<div class="mt-3 pfh-tags">
    <?php foreach ($tags as $t): ?>
        <a class="pfh-chip" href="<?= base_url('products?search=' . urlencode((string)$t)) ?>"><?= $t ?></a>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?php if (isset($p['extra_description']) && !empty($p['extra_description'])): ?>
<div class="mt-3"><h5>More details</h5><?= $p['extra_description'] ?></div>
<?php endif; ?>
<?php if (isset($related) && !empty($related)): ?>
<h5 class="mt-4 mb-3">You may also like</h5>
<div class="row g-3 mb-4">
    <?php foreach ($related as $p2):
        $v2 = (isset($p2['variants'][0])) ? $p2['variants'][0] : array();
        $pr2 = isset($v2['price']) ? $v2['price'] : (isset($p2['price']) ? $p2['price'] : 0);
        $sp2 = isset($v2['special_price']) && $v2['special_price'] ? $v2['special_price'] : ($pr2 ?: 0);
        $d2 = isset($v2['discount_in_percentage']) ? round($v2['discount_in_percentage']) : 0;
        $im2 = (isset($v2['images'][0]) && !empty($v2['images'][0])) ? $v2['images'][0] : ($p2['image'] ?? '');
        $nm2 = $p2['name'] ?? '';
    ?>
    <div class="col-6 col-md-3">
        <div class="card pfh-product-card position-relative">
            <?php if ($d2 > 0): ?><span class="pfh-badge"><?= $d2 ?>% OFF</span><?php endif; ?>
            <a href="<?= base_url('products/details/' . ($p2['slug'] ?? ($p2['id'] ?? ''))) ?>">
                <img src="<?= $im2 ?>" alt="<?= $nm2 ?>">
            </a>
            <div class="card-body">
                <h6 class="card-title text-truncate"><a class="text-decoration-none text-dark" href="<?= base_url('products/details/' . ($p2['slug'] ?? ($p2['id'] ?? ''))) ?>"><?= $nm2 ?></a></h6>
                <p class="mb-1">
                    <span class="pfh-price">&#8377;<?= number_format((float)$sp2, 2) ?></span>
                    <?php if ((float)$pr2 > (float)$sp2): ?><span class="pfh-old-price">&#8377;<?= number_format((float)$pr2, 2) ?></span><?php endif; ?>
                </p>
                <button class="btn btn-sm btn-dark w-100 add-to-cart-btn" data-variant-id="<?= $v2['id'] ?? '' ?>"><i class="fas fa-cart-plus"></i> Add to Cart</button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
</div>
<script>
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.pd-thumb').forEach(function(t){
        t.addEventListener('click', function(){
            document.getElementById('pd-main').src = t.src;
        });
    });
    var btn = document.getElementById('pfh-pincheck');
    if (btn) {
        btn.addEventListener('click', function(){
            var pin = (document.getElementById('pfh-pin').value || '').trim();
            var out = document.getElementById('pfh-pinresult');
            out.hidden = false;
            if (/^\d{6}$/.test(pin)) {
                out.className = 'small mb-2 text-success';
                out.textContent = 'Delivery available at ' + pin + ' — Cash on Delivery accepted.';
            } else {
                out.className = 'small mb-2 text-danger';
                out.textContent = 'Please enter a valid 6-digit pincode.';
            }
        });
    }
});
</script>
