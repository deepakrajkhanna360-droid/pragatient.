<h2 class="pfh-section-title">My Addresses</h2>
<div class="row g-3">
<div class="col-md-7">
<?php if (empty($addresses)): ?><div class="pfh-page text-center text-muted">No addresses saved.</div>
<?php else: foreach ($addresses as $a): ?>
<div class="card mb-2 p-3">
    <div class="d-flex justify-content-between">
        <div>
            <strong><?= $a['name'] ?></strong> <span class="badge bg-secondary"><?= $a['type'] ?></span> <?php if ($a['is_default'] == 1): ?><span class="badge bg-dark">Default</span><?php endif; ?><br>
            <?= $a['address'] ?>, <?= $a['city_name'] ?? '' ?> <?= $a['pincode'] ?? '' ?>, <?= $a['state'] ?? '' ?><br>
            <small class="text-muted">Mobile: <?= $a['mobile'] ?></small>
        </div>
        <div class="d-flex flex-column gap-1">
            <?php if ($a['is_default'] != 1): ?><a class="btn btn-sm btn-outline-dark" href="<?= base_url('my-account/set_default_address/' . $a['id']) ?>">Set default</a><?php endif; ?>
            <a class="btn btn-sm btn-outline-danger" href="<?= base_url('my-account/delete_address/' . $a['id']) ?>">Delete</a>
        </div>
    </div>
</div>
<?php endforeach; endif; ?>
</div>
<div class="col-md-5">
    <div class="pfh-page">
        <h5>Add New Address</h5>
        <form method="post" action="<?= base_url('my-account/add_address') ?>">
            <input type="hidden" name="<?= $csrfName ?>" value="<?= $csrfHash ?>">
            <div class="mb-2"><label class="form-label small">Name</label><input class="form-control" name="name" required></div>
            <div class="mb-2"><label class="form-label small">Mobile</label><input class="form-control" name="mobile" required></div>
            <div class="mb-2"><label class="form-label small">Address</label><textarea class="form-control" name="address" rows="2" required></textarea></div>
            <div class="row g-2 mb-2">
                <div class="col-6"><label class="form-label small">City</label><input class="form-control" name="city"></div>
                <div class="col-6"><label class="form-label small">Pincode</label><input class="form-control" name="pincode"></div>
            </div>
            <div class="row g-2 mb-3">
                <div class="col-6"><label class="form-label small">State</label><input class="form-control" name="state"></div>
                <div class="col-6"><label class="form-label small">Type</label><select class="form-select" name="type"><option>Home</option><option>Office</option><option>Others</option></select></div>
            </div>
            <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_default" value="1"><label class="form-check-label small">Set as default</label></div>
            <button class="btn btn-dark w-100">Save Address</button>
        </form>
    </div>
</div>
</div>
