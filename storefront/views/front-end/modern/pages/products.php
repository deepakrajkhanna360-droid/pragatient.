<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="pfh-section-title mb-0"><?= isset($category) ? $category['name'] : 'All Products' ?> <small class="text-muted">(<?= $total ?? count($products ?? []) ?>)</small></h2>
    <div class="d-flex gap-2">
        <div class="dropdown">
            <button class="btn btn-outline-dark btn-sm dropdown-toggle" data-bs-toggle="dropdown">Sort</button>
            <div class="dropdown-menu">
                <?php $base = current_url() . '?' . (isset($search) && $search ? 'search=' . urlencode($search) . '&' : ''); ?>
                <a class="dropdown-item" href="<?= $base ?>sort=p.id&order=desc">Newest</a>
                <a class="dropdown-item" href="<?= $base ?>sort=pv.price&order=asc">Price: Low to High</a>
                <a class="dropdown-item" href="<?= $base ?>sort=pv.price&order=desc">Price: High to Low</a>
                <a class="dropdown-item" href="<?= $base ?>sort=p.id&order=asc">Oldest</a>
            </div>
        </div>
    </div>
</div>
<form method="get" class="row g-2 mb-4">
    <div class="col-md-6"><input class="form-control" name="search" placeholder="Search products..." value="<?= isset($search) ? htmlspecialchars($search) : '' ?>"></div>
    <div class="col-md-3"><input class="form-control" name="min_price" placeholder="Min price" type="number"></div>
    <div class="col-md-2"><input class="form-control" name="max_price" placeholder="Max price" type="number"></div>
    <div class="col-md-1"><button class="btn btn-dark w-100"><i class="fas fa-search"></i></button></div>
</form>
<div class="row g-3">
<?php if (isset($products) && !empty($products)): foreach ($products as $p):
    $variant = (isset($p['variants'][0])) ? $p['variants'][0] : array();
    $price = isset($variant['price']) ? $variant['price'] : (isset($p['price']) ? $p['price'] : 0);
    $special = isset($variant['special_price']) && $variant['special_price'] ? $variant['special_price'] : ($price ?: 0);
    $discount = isset($variant['discount_in_percentage']) ? round($variant['discount_in_percentage']) : 0;
    $img = (isset($variant['images'][0]) && !empty($variant['images'][0])) ? $variant['images'][0] : (isset($p['image']) ? $p['image'] : '');
    $name = isset($p['name']) ? $p['name'] : '';
    $rating = isset($p['rating']) ? round((float)$p['rating']) : 0;
?>
    <div class="col-6 col-md-3">
        <div class="card pfh-product-card position-relative">
            <?php if ($discount > 0): ?><span class="pfh-badge"><?= $discount ?>% OFF</span><?php endif; ?>
            <a href="<?= base_url('products/details/' . (isset($p['slug']) ? $p['slug'] : $p['id'])) ?>"><img src="<?= $img ?>" alt="<?= $name ?>"></a>
            <div class="card-body">
                <h6 class="card-title"><a class="text-decoration-none text-dark" href="<?= base_url('products/details/' . (isset($p['slug']) ? $p['slug'] : $p['id'])) ?>"><?= character_limiter($name, 40) ?></a></h6>
                <div class="mb-1">
                    <?php for ($i = 1; $i <= 5; $i++): ?><i class="fas fa-star" style="color:<?= $i <= $rating ? '#f5a623' : '#ddd' ?>;font-size:.8rem"></i><?php endfor; ?>
                </div>
                <p class="mb-1"><span class="pfh-price">&#8377;<?= number_format((float)$special, 2) ?></span>
                <?php if ((float)$price > (float)$special): ?><span class="pfh-old-price">&#8377;<?= number_format((float)$price, 2) ?></span><?php endif; ?></p>
                <?php if (isset($csrfName)): ?>
                <button class="btn btn-sm btn-dark w-100 add-to-cart-btn" data-variant-id="<?= isset($variant['id']) ? $variant['id'] : '' ?>"><i class="fas fa-cart-plus"></i> Add to Cart</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; else: ?>
    <div class="col-12 text-center py-5"><img src="<?= THEME_ASSETS_URL ?>img/404_image.gif" style="max-width:200px"><p class="text-muted mt-3">No products found.</p></div>
<?php endif; ?>
</div>
