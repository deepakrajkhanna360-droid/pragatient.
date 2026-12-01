<?php
$sys_settings = get_settings('system_settings', true);
$web_settings = (isset($web_settings) && !empty($web_settings)) ? $web_settings : get_settings('web_settings', true);
$site_title = (isset($web_settings['site_title']) && $web_settings['site_title'] != '') ? $web_settings['site_title'] : (isset($sys_settings['app_name']) ? $sys_settings['app_name'] : 'Pragati Fashion Hub');
$logo = (isset($web_settings['logo']) && !empty($web_settings['logo'])) ? $web_settings['logo'] : base_url('assets/front_end/modern/img/logo-lg.png');
$is_logged_in = function_exists('ion_auth') ? '' : '';
$main_page = isset($main_page) ? $main_page : 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? $title : $site_title ?></title>
    <meta name="keywords" content="<?= isset($keywords) ? $keywords : '' ?>">
    <meta name="description" content="<?= isset($description) ? $description : '' ?>">
    <link rel="icon" href="<?= $logo ?>">
    <link rel="stylesheet" href="<?= THEME_ASSETS_URL ?>css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= THEME_ASSETS_URL ?>css/all.min.css">
    <link rel="stylesheet" href="<?= THEME_ASSETS_URL ?>css/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?= THEME_ASSETS_URL ?>css/custom.css">
    <link rel="stylesheet" href="<?= THEME_ASSETS_URL ?>css/theme.css">
    <style>
        .pfh-navbar{background:#fff;box-shadow:0 2px 12px rgba(0,0,0,.08);}
        .pfh-navbar .nav-link{color:#333;font-weight:500;}
        .pfh-navbar .nav-link:hover{color:#e91e63;}
        .pfh-brand{font-weight:700;color:#e91e63;font-size:1.3rem;}
        .pfh-cat-circle{border-radius:50%;object-fit:cover;width:110px;height:110px;border:3px solid #f8f9fa;box-shadow:0 3px 10px rgba(0,0,0,.1);background:#fff;}
        .pfh-section-title{font-weight:700;margin:2rem 0 1rem;}
        .pfh-product-card{border:1px solid #eee;border-radius:10px;overflow:hidden;transition:.2s;background:#fff;height:100%;}
        .pfh-product-card:hover{transform:translateY(-4px);box-shadow:0 8px 20px rgba(0,0,0,.12);}
        .pfh-product-card img{width:100%;height:210px;object-fit:cover;background:#f8f8f8;}
        .pfh-badge{position:absolute;top:10px;left:10px;background:#e91e63;color:#fff;border-radius:6px;padding:2px 8px;font-size:.75rem;}
        .pfh-price{color:#e91e63;font-weight:700;}
        .pfh-old-price{text-decoration:line-through;color:#999;font-size:.85rem;}
        .pfh-hero img{width:100%;height:380px;object-fit:cover;border-radius:14px;}
        .pfh-footer{background:#212529;color:#adb5bd;padding:2.5rem 0;margin-top:3rem;}
        .pfh-footer a{color:#adb5bd;text-decoration:none;}
        .pfh-footer a:hover{color:#fff;}
        .pfh-page{background:#fff;border-radius:12px;padding:2rem;box-shadow:0 2px 10px rgba(0,0,0,.05);}
        .pfh-usp{background:#fff7f9;border:1px solid #ffe3ec;border-radius:10px;font-weight:600;color:#ad1457;font-size:.9rem;}
        .pfh-usp i{margin-right:.35rem;}
        .pfh-seeall{font-weight:600;color:#e91e63;text-decoration:none;font-size:.95rem;}
        .pfh-seeall:hover{color:#880e4f;}
        .pfh-chips{display:flex;flex-wrap:wrap;gap:.5rem;justify-content:center;}
        .pfh-chip{display:inline-block;background:#f8f9fa;border:1px solid #e9ecef;border-radius:20px;padding:.25rem .85rem;font-size:.85rem;color:#333;text-decoration:none;}
        .pfh-chip:hover{background:#fce4ec;border-color:#f8bbd0;color:#880e4f;}
        .pfh-store-badge{height:52px;width:auto;}
        .pfh-seller-box{background:#fafafa;border:1px solid #eee;border-radius:10px;padding:.9rem 1rem;}
        .pfh-seller-logo{width:52px;height:52px;border-radius:50%;object-fit:cover;background:#fff;border:1px solid #eee;}
        .pfh-details-table th{width:38%;color:#555;font-weight:600;}
        .pfh-tags{display:flex;flex-wrap:wrap;gap:.5rem;}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg pfh-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url() ?>">
            <?php if (!empty($logo)): ?><img src="<?= $logo ?>" alt="<?= $site_title ?>" height="38"><?php endif; ?>
            <span class="pfh-brand ms-1"><?= $site_title ?></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#pfhNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="pfhNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('products') ?>">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('home/categories') ?>">Categories</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('sellers') ?>">Sellers</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('home/about-us') ?>">About</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('home/contact-us') ?>">Contact</a></li>
            </ul>
            <form class="d-flex me-3" action="<?= base_url('products/search') ?>" method="get" style="max-width:260px;">
                <input class="form-control form-control-sm" type="search" name="q" placeholder="Search products..." value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
                <button class="btn btn-sm btn-outline-dark ms-1"><i class="fas fa-search"></i></button>
            </form>
            <div class="d-flex align-items-center gap-3">
                <?php $username = isset($username) ? $username : ''; ?>
                <?php if (!empty($username)): ?>
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="fas fa-user"></i> <?= $username ?></a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="<?= base_url('my-account') ?>">My Profile</a>
                            <a class="dropdown-item" href="<?= base_url('my-account/orders') ?>">My Orders</a>
                            <a class="dropdown-item" href="<?= base_url('my-account/addresses') ?>">Addresses</a>
                            <a class="dropdown-item" href="<?= base_url('my-account/favorites') ?>">Favorites</a>
                            <a class="dropdown-item" href="<?= base_url('my-account/wallet') ?>">Wallet</a>
                            <a class="dropdown-item" href="<?= base_url('my-account/transactions') ?>">Transactions</a>
                            <hr class="dropdown-divider">
                            <a class="dropdown-item" href="<?= base_url('login/logout') ?>">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a class="nav-link" href="<?= base_url('login') ?>"><i class="fas fa-user"></i> Login</a>
                <?php endif; ?>
                <a class="nav-link" href="<?= base_url('cart') ?>"><i class="fas fa-shopping-cart"></i> Cart</a>
            </div>
        </div>
    </div>
</nav>

<div class="container my-4">
<?php
$page_file = APPPATH . 'views/front-end/' . THEME . '/pages/' . $main_page . '.php';
if (file_exists($page_file)) {
    $this->load->view('front-end/' . THEME . '/pages/' . $main_page);
} else {
    $this->load->view('front-end/' . THEME . '/pages/fallback');
}
?>
</div>

<footer class="pfh-footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5 class="text-white"><?= $site_title ?></h5>
                <p><?= isset($web_settings['description']) ? strip_tags($web_settings['description']) : 'Shop with us at affordable prices and get exciting cashback & offers.' ?></p>
            </div>
            <div class="col-md-3">
                <h6 class="text-white">Quick Links</h6>
                <a href="<?= base_url('home/about-us') ?>" class="d-block">About Us</a>
                <a href="<?= base_url('home/contact-us') ?>" class="d-block">Contact Us</a>
                <a href="<?= base_url('home/terms-and-conditions') ?>" class="d-block">Terms & Conditions</a>
                <a href="<?= base_url('home/privacy-policy') ?>" class="d-block">Privacy Policy</a>
                <a href="<?= base_url('home/faq') ?>" class="d-block">FAQ</a>
            </div>
            <div class="col-md-3">
                <h6 class="text-white">Categories</h6>
                <?php if (isset($categories) && !empty($categories)): foreach (array_slice($categories, 0, 6) as $c): ?>
                    <a href="<?= base_url('home/categories') ?>" class="d-block"><?= $c['name'] ?></a>
                <?php endforeach; endif; ?>
            </div>
            <div class="col-md-2">
                <h6 class="text-white">Admin</h6>
                <a href="<?= base_url('admin/login') ?>" class="d-block">Admin Panel</a>
                <a href="<?= base_url('seller/login') ?>" class="d-block">Seller Panel</a>
                <a href="<?= base_url('delivery-boy/login') ?>" class="d-block">Delivery Panel</a>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="text-center mb-0">&copy; <?= date('Y') ?> <?= $site_title ?>. All rights reserved.</p>
    </div>
</footer>

<script src="<?= THEME_ASSETS_URL ?>js/jquery.min.js"></script>
<script src="<?= THEME_ASSETS_URL ?>js/bootstrap.bundle.min.js"></script>
<script src="<?= THEME_ASSETS_URL ?>js/swiper-bundle.min.js"></script>
<script src="<?= THEME_ASSETS_URL ?>js/custom.js"></script>
<script>
// Global add-to-cart handler
document.addEventListener('DOMContentLoaded', function () {
    var CSRF_NAME = 'ekart_security_token';
    var CSRF_HASH = '<?= $this->security->get_csrf_hash() ?>';
    document.querySelectorAll('.add-to-cart-btn').forEach(function (b) {
        b.addEventListener('click', function (e) {
            e.preventDefault();
            var vid = b.getAttribute('data-variant-id');
            if (!vid) { window.location = '<?= base_url('products') ?>'; return; }
            var body = new URLSearchParams();
            body.append('product_variant_id', vid);
            body.append('qty', '1');
            body.append(CSRF_NAME, CSRF_HASH);
            fetch('<?= base_url('cart/manage') ?>', { method: 'POST', body: body, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res && res.error === false) {
                        b.innerHTML = '<i class="fas fa-check"></i> Added!';
                        setTimeout(function () { b.innerHTML = '<i class="fas fa-cart-plus"></i> Add to Cart'; }, 1500);
                    } else {
                        alert((res && res.message) ? res.message : 'Could not add to cart');
                    }
                })
                .catch(function () { alert('Network error'); });
        });
    });
});
</script>
</body>
</html>
