<?php $sys = get_settings('system_settings', true); ?>
<!-- Hero slider -->
<?php if (isset($sliders) && !empty($sliders)): ?>
<div class="pfh-hero swiper my-3" style="border-radius:14px;overflow:hidden;">
    <div class="swiper-wrapper">
        <?php foreach ($sliders as $s): ?>
        <div class="swiper-slide">
            <?php $lnk = (isset($s['link']) && !empty($s['link'])) ? $s['link'] : '#'; ?>
            <a href="<?= $lnk ?>"><img src="<?= $s['image'] ?>" alt="<?= isset($s['title']) ? $s['title'] : 'offer' ?>"></a>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="swiper-pagination"></div>
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
</div>
<?php endif; ?>

<!-- Categories -->
<?php if (isset($categories) && !empty($categories)): ?>
<h3 class="pfh-section-title">Shop by Category</h3>
<div class="d-flex flex-wrap justify-content-center gap-4 my-3">
    <?php foreach ($categories as $c): ?>
    <div class="text-center">
        <a href="<?= base_url('products/category/' . $c['slug']) ?>">
            <img src="<?= $c['image'] ?>" class="pfh-cat-circle" alt="<?= $c['name'] ?>">
            <p class="mt-2 mb-0 fw-semibold"><?= $c['name'] ?></p>
        </a>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Sections -->
<?php if (isset($sections) && !empty($sections)): foreach ($sections as $section): ?>
<?php if (isset($section['product_details']) && !empty($section['product_details'])): ?>
<div class="d-flex justify-content-between align-items-center">
    <h3 class="pfh-section-title"><?= $section['title'] ?></h3>
    <span class="text-muted"><?= $section['short_description'] ?></span>
</div>
<div class="row g-3 mb-4">
    <?php foreach ($section['product_details'] as $p):
        $variant = (isset($p['variants'][0])) ? $p['variants'][0] : array();
        $price = isset($variant['price']) ? $variant['price'] : (isset($p['special_price']) ? $p['special_price'] : 0);
        $special = isset($variant['special_price']) ? $variant['special_price'] : (isset($p['special_price']) ? $p['special_price'] : 0);
        $discount = isset($variant['discount_in_percentage']) ? round($variant['discount_in_percentage']) : 0;
        $img = (isset($variant['images'][0]) && !empty($variant['images'][0])) ? $variant['images'][0] : (isset($p['image']) ? $p['image'] : '');
        $name = isset($p['name']) ? $p['name'] : '';
        $pid = isset($p['id']) ? $p['id'] : '';
        $rating = isset($p['rating']) ? round((float)$p['rating']) : 0;
    ?>
    <div class="col-6 col-md-3">
        <div class="card pfh-product-card position-relative">
            <?php if ($discount > 0): ?><span class="pfh-badge"><?= $discount ?>% OFF</span><?php endif; ?>
            <a href="<?= base_url('products/details/' . (isset($p['slug']) ? $p['slug'] : $pid)) ?>">
                <img src="<?= $img ?>" alt="<?= $name ?>">
            </a>
            <div class="card-body">
                <h6 class="card-title text-truncate"><a class="text-decoration-none text-dark" href="<?= base_url('products/details/' . (isset($p['slug']) ? $p['slug'] : $pid)) ?>"><?= $name ?></a></h6>
                <div class="mb-1">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fas fa-star" style="color:<?= $i <= $rating ? '#f5a623' : '#ddd' ?>;font-size:.8rem"></i>
                    <?php endfor; ?>
                </div>
                <p class="mb-1">
                    <span class="pfh-price">&#8377;<?= number_format((float)$special, 2) ?></span>
                    <?php if ((float)$price > (float)$special): ?>
                        <span class="pfh-old-price">&#8377;<?= number_format((float)$price, 2) ?></span>
                    <?php endif; ?>
                </p>
                <button class="btn btn-sm btn-dark w-100 add-to-cart-btn" data-variant-id="<?= isset($variant['id']) ? $variant['id'] : '' ?>"><i class="fas fa-cart-plus"></i> Add to Cart</button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?php endforeach; endif; ?>

<!-- App promo -->
<div class="pfh-page text-center my-4">
    <h4>Get the <?= isset($sys['app_name']) ? $sys['app_name'] : 'App' ?> Mobile App</h4>
    <p class="text-muted">Shop with us at affordable prices and get exciting cashback &amp; offers.</p>
    <div class="d-flex justify-content-center gap-2">
        <?php if (!empty($sys['android_app_store_link'])): ?>
            <a class="btn btn-dark" href="<?= $sys['android_app_store_link'] ?>"><i class="fab fa-google-play"></i> Google Play</a>
        <?php endif; ?>
        <?php if (!empty($sys['ios_app_store_link'])): ?>
            <a class="btn btn-dark" href="<?= $sys['ios_app_store_link'] ?>"><i class="fab fa-apple"></i> App Store</a>
        <?php endif; ?>
    </div>
</div>

