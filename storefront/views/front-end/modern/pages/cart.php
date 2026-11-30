<h2 class="pfh-section-title">Shopping Cart</h2>
<?php if (!isset($is_logged_in) || !$is_logged_in): ?>
<div class="pfh-page text-center">
    <p class="text-muted mb-3">Please login to view your cart.</p>
    <a href="<?= base_url('login') ?>" class="btn btn-dark">Login</a>
</div>
<?php elseif (empty($cart)): ?>
<div class="pfh-page text-center">
    <img src="<?= THEME_ASSETS_URL ?>img/empty-orders.webp" style="max-width:200px" class="my-2">
    <p class="text-muted">Your cart is empty.</p>
    <a href="<?= base_url('products') ?>" class="btn btn-dark">Start Shopping</a>
</div>
<?php else: $subtotal = 0; ?>
<div class="row g-4">
    <div class="col-md-8">
        <?php foreach ($cart as $c): $subtotal += $c['sub_total']; ?>
        <div class="card mb-2 p-3 d-flex flex-row align-items-center gap-3">
            <img src="<?= $c['image'] ?>" style="width:80px;height:80px;object-fit:cover;border-radius:8px;">
            <div class="flex-grow-1">
                <h6 class="mb-1"><a class="text-decoration-none text-dark" href="<?= base_url('products/details/' . $c['product_slug']) ?>"><?= $c['name'] ?></a></h6>
                <?php if (!empty($c['product_variants'][0]['variant_values'])): ?><small class="text-muted"><?= implode(' · ', array_column($c['product_variants'][0]['variant_values'] ?? [], 'attr_value_ids') ?: []) ?></small><?php endif; ?>
                <div class="mt-1"><span class="pfh-price">&#8377;<?= number_format((float)$c['special_price'], 2) ?></span> <small class="text-muted">x <?= $c['qty'] ?></small></div>
            </div>
            <div class="text-end">
                <form method="post" action="<?= base_url('cart/remove') ?>">
                    <input type="hidden" name="cart_id" value="<?= $c['id'] ?>">
                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="col-md-4">
        <div class="pfh-page">
            <h5>Order Summary</h5>
            <p class="d-flex justify-content-between"><span>Subtotal</span><strong>&#8377;<?= number_format($subtotal, 2) ?></strong></p>
            <a href="<?= base_url('cart/checkout') ?>" class="btn btn-dark w-100 mt-2">Proceed to Checkout</a>
        </div>
    </div>
</div>
<?php endif; ?>
