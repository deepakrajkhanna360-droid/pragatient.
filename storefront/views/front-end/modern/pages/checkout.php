<h2 class="pfh-section-title">Checkout</h2>
<?php if (!empty($order_error = $this->session->flashdata('order_error'))): ?><div class="alert alert-danger"><?= $order_error ?></div><?php endif; ?>
<div class="row g-4">
    <div class="col-md-7">
        <form method="post" action="<?= base_url('cart/place_order') ?>">
            <input type="hidden" name="<?= $csrfName ?>" value="<?= $csrfHash ?>">
            <div class="pfh-page mb-3">
                <h5>Shipping Address</h5>
                <?php if (empty($addresses)): ?>
                    <p class="text-muted">No address saved yet.</p>
                <?php else: ?>
                    <?php foreach ($addresses as $i => $a): ?>
                    <div class="form-check p-3 border rounded mb-2">
                        <input class="form-check-input" type="radio" name="address_id" value="<?= $a['id'] ?>" id="addr<?= $a['id'] ?>" <?= ($a['is_default'] == 1 || $i == 0) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="addr<?= $a['id'] ?>">
                            <strong><?= $a['name'] ?></strong> (<?= $a['type'] ?>) — <?= $a['mobile'] ?><br>
                            <small class="text-muted"><?= $a['address'] ?>, <?= $a['city_name'] ?? '' ?> <?= $a['pincode'] ?? '' ?></small>
                        </label>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <a href="<?= base_url('my-account/addresses') ?>" class="btn btn-sm btn-outline-dark">Manage addresses</a>
            </div>
            <div class="pfh-page mb-3">
                <h5>Delivery</h5>
                <div class="row g-2">
                    <div class="col-6"><label class="form-label small">Date</label><input class="form-control" type="date" name="delivery_date" value="<?= date('Y-m-d') ?>"></div>
                    <div class="col-6"><label class="form-label small">Time</label>
                        <select class="form-select" name="delivery_time">
                            <option>Any Time</option><option>Morning (9am - 12pm)</option><option>Afternoon (12pm - 4pm)</option><option>Evening (4pm - 7pm)</option>
                        </select>
                    </div>
                    <div class="col-12"><label class="form-label small">Order note (optional)</label><input class="form-control" name="order_note" placeholder="e.g. leave at door"></div>
                </div>
            </div>
            <div class="pfh-page mb-3">
                <h5>Payment Method</h5>
                <div class="form-check"><input class="form-check-input" type="radio" name="payment_method" value="COD" id="pmCOD" checked><label class="form-check-label" for="pmCOD">Cash on Delivery</label></div>
                <div class="form-check"><input class="form-check-input" type="radio" name="payment_method" value="bank_transfer" id="pmBank"><label class="form-check-label" for="pmBank">Direct Bank Transfer</label></div>
                <?php if (isset($payment_settings['stripe_payment_method']) && $payment_settings['stripe_payment_method'] == '1'): ?>
                <div class="form-check"><input class="form-check-input" type="radio" name="payment_method" value="stripe" id="pmStripe"><label class="form-check-label" for="pmStripe">Card (Stripe)</label></div>
                <?php endif; ?>
            </div>
            <div class="pfh-page">
                <h5>Review</h5>
                <?php foreach ($cart as $c): ?>
                <p class="d-flex justify-content-between small mb-1"><span><?= character_limiter($c['name'], 34) ?> x <?= $c['qty'] ?></span><span>&#8377;<?= number_format((float)$c['sub_total'], 2) ?></span></p>
                <?php endforeach; ?>
                <p class="d-flex justify-content-between small mb-1"><span>Delivery charge</span><span>&#8377;<?= number_format((float)(isset($settings['shipping_default_delivery_charge']) ? $settings['shipping_default_delivery_charge'] : 0), 2) ?></span></p>
                <hr>
                <p class="d-flex justify-content-between fw-bold"><span>Total</span><span>&#8377;<?= number_format((float)$cart_total, 2) ?></span></p>
                <button class="btn btn-dark btn-lg w-100 mt-2"><i class="fas fa-lock"></i> Place Order</button>
            </div>
        </form>
    </div>
    <div class="col-md-5">
        <div class="pfh-page">
            <h6 class="text-muted">Tip</h6>
            <p class="small text-muted">COD and Bank Transfer are processed immediately. Online gateways (Razorpay/Stripe/Paytm) activate from Admin → Settings → Payment.</p>
        </div>
    </div>
</div>
