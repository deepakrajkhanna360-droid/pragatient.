<h2 class="pfh-section-title">My Orders</h2>
<?php if (empty($orders)): ?>
<div class="pfh-page text-center"><img src="<?= THEME_ASSETS_URL ?>img/empty-orders.webp" style="max-width:180px"><p class="text-muted mt-2">No orders yet.</p><a href="<?= base_url('products') ?>" class="btn btn-dark btn-sm">Start Shopping</a></div>
<?php else: ?>
<?php foreach ($orders as $o): ?>
<a class="text-decoration-none" href="<?= base_url('my-account/order_details/' . $o['id']) ?>">
<div class="card mb-2 p-3">
    <div class="d-flex justify-content-between">
        <div><strong>Order #<?= $o['id'] ?></strong> <small class="text-muted"><?= $o['item_count'] ?> item(s)</small><br>
        <small class="text-muted"><?= date('d M Y', strtotime($o['date_added'])) ?> · <?= $o['payment_method'] ?></small></div>
        <div class="text-end">
            <span class="badge bg-<?= in_array($o['active_status'], ['delivered']) ? 'success' : (in_array($o['active_status'], ['cancelled']) ? 'danger' : 'warning') ?>"><?= ucfirst($o['active_status'] ?? 'received') ?></span><br>
            <strong>&#8377;<?= number_format((float)$o['final_total'], 2) ?></strong>
        </div>
    </div>
</div>
</a>
<?php endforeach; endif; ?>
