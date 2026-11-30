<a href="<?= base_url('my-account/orders') ?>" class="text-decoration-none">&larr; Back to orders</a>
<div class="pfh-page mt-2">
    <div class="d-flex justify-content-between">
        <h2>Order #<?= $order['id'] ?></h2>
        <span class="badge bg-warning align-self-center"><?= ucfirst($order['active_status'] ?? 'received') ?></span>
    </div>
    <p class="text-muted small">Placed <?= date('d M Y h:i A', strtotime($order['date_added'])) ?> · <?= $order['payment_method'] ?> · Delivery <?= date('d M Y', strtotime($order['delivery_date'])) ?> (<?= $order['delivery_time'] ?>)</p>
    <?php foreach ($items as $it): ?>
    <div class="d-flex gap-3 border-top py-3">
        <img src="<?= $it['product_image'] ?>" style="width:70px;height:70px;object-fit:cover;border-radius:8px;">
        <div class="flex-grow-1">
            <a class="text-decoration-none text-dark fw-semibold" href="<?= base_url('products/details/' . $it['product_slug']) ?>"><?= $it['product_name'] ?></a><br>
            <small class="text-muted">Qty: <?= $it['quantity'] ?></small>
        </div>
        <div class="fw-bold">&#8377;<?= number_format((float)$it['sub_total'], 2) ?></div>
    </div>
    <?php endforeach; ?>
    <div class="border-top pt-3 mt-2 d-flex justify-content-between fw-bold fs-5"><span>Total</span><span>&#8377;<?= number_format((float)$order['final_total'], 2) ?></span></div>
    <?php if (!empty($order['order_note'])): ?><p class="small text-muted mt-2">Note: <?= $order['order_note'] ?></p><?php endif; ?>
</div>
