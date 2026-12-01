<?php $sys = get_settings('system_settings', true); ?>
<!-- USP strip -->
<div class="pfh-usp d-flex justify-content-center gap-4 py-2 px-3">
    <span><i class="fas fa-rotate-left"></i> Easy Returns</span>
    <span><i class="fas fa-hand-holding-dollar"></i> Cash On Delivery</span>
    <span><i class="fas fa-tags"></i> Best Prices</span>
</div>

<!-- Categories -->
<?php if (isset($categories) && !empty($categories)): ?>
<div class="d-flex justify-content-between align-items-center px-2">
    <h3 class="pfh-section-title mb-0">Shop by Category</h3>
    <a href="<?= base_url('categories') ?>" class="pfh-seeall">See All</a>
</div>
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

<!-- Hero slider -->
<?php if (isset($sliders) && !empty($sliders)): ?>
<div class="pfh-hero swiper my-3" style="border-radius:14px;overflow:hidden;">
    <div class="swiper-wrapper">
        <?php foreach ($sliders as $s): ?>
        <div class="swiper-slide">
            <?php $lnk = (isset($s['link']) && !empty($s['link'])) ? $s['link'] : '#'; ?>
            <a href="<?= $lnk ?>"><img src="<?= $s['image'] ?>" alt="<?= isset($s['title']) ? $s['title'] : 'Offer Slider' ?>"></a>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="swiper-pagination"></div>
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
</div>
<?php endif; ?>

<!-- Sections -->
<?php if (isset($sections) && !empty($sections)): foreach ($sections as $section): ?>
<?php if (isset($section['product_details']) && !empty($section['product_details'])): ?>
<div class="d-flex justify-content-between align-items-center flex-wrap">
    <div>
        <h3 class="pfh-section-title mb-0"><?= $section['title'] ?></h3>
        <small class="text-muted"><?= $section['short_description'] ?></small>
    </div>
    <a href="<?= base_url('products') ?>" class="pfh-seeall">View More</a>
</div>
<div class="row g-3 mb-4">
    <?php foreach ($section['product_details'] as $p):
        $variant = (isset($p['variants'][0])) ? $p['variants'][0] : array();
        $price = isset($variant['price']) ? $variant['price'] : (isset($p['price']) ? $p['price'] : 0);
        $special = isset($variant['special_price']) && $variant['special_price'] ? $variant['special_price'] : ($price ?: 0);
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

<!-- Quick sort + category chips -->
<div class="pfh-chips my-3">
    <?php
    $chips = [['Popular', 'top-rated'], ['New Arrivals', 'date-desc'], ['Price - Low To High', 'price-asc'], ['Price - High To Low', 'price-desc']];
    foreach ($chips as $c): ?>
        <a class="pfh-chip" href="<?= base_url('products?sort=' . $c[1]) ?>"><?= $c[0] ?></a>
    <?php endforeach; ?>
    <?php if (isset($all_categories) && !empty($all_categories)): foreach ($all_categories as $c): ?>
        <a class="pfh-chip" href="<?= base_url('products/category/' . $c['slug']) ?>"><?= $c['name'] ?></a>
    <?php endforeach; endif; ?>
</div>

<!-- View all products -->
<div class="text-center my-4">
    <a href="<?= base_url('products') ?>" class="btn btn-dark px-4">View All Products</a>
</div>

<!-- App promo -->
<div class="pfh-page text-center my-4">
    <h4>Get the <?= isset($sys['app_name']) ? $sys['app_name'] : 'Pragati Fashion Hub' ?> Mobile App</h4>
    <p class="text-muted mb-1">Affordable Ecommerce Platform</p>
    <p class="text-muted">Shop with us at affordable prices and get exciting cashback &amp; offers.</p>
    <div class="d-flex justify-content-center gap-2 align-items-center">
        <a href="https://play.google.com/"><img src="<?= base_url('assets/front_end/modern/img/pragati/google-play-badge.png') ?>" alt="Get it on Google Play" class="pfh-store-badge"></a>
        <a href="https://www.apple.com/in/app-store/"><img src="<?= base_url('assets/front_end/modern/img/pragati/app-store-badge.svg') ?>" alt="Download on the App Store" class="pfh-store-badge"></a>
    </div>
</div>
