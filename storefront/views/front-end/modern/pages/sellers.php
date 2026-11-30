<h2 class="pfh-section-title">Our Sellers</h2>
<div class="row g-3">
<?php if (!empty($sellers)): foreach ($sellers as $s): ?>
<div class="col-md-4">
    <div class="card pfh-product-card p-3 h-100">
        <h5 class="mb-1"><?= $s['store_name'] ?></h5>
        <p class="small text-muted flex-grow-1"><?= character_limiter(strip_tags($s['store_description'] ?? ''), 80) ?></p>
        <a href="<?= base_url('sellers/details/' . $s['user_id']) ?>" class="btn btn-sm btn-outline-dark">Visit Store</a>
    </div>
</div>
<?php endforeach; else: ?>
<div class="col-12 text-center text-muted">No sellers yet.</div>
<?php endif; ?>
</div>
