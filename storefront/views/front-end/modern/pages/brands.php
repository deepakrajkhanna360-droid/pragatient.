<h2 class="pfh-section-title">Brands</h2>
<div class="d-flex flex-wrap gap-3">
<?php if (isset($brands) && !empty($brands)): foreach ($brands as $b): ?>
    <div class="card p-3 text-center" style="min-width:150px;">
        <?php if (!empty($b['image'])): ?><img src="<?= $b['image'] ?>" alt="<?= $b['name'] ?>" style="height:60px;object-fit:contain;"><?php endif; ?>
        <p class="mt-2 mb-0 fw-semibold"><?= $b['name'] ?></p>
    </div>
<?php endforeach; endif; ?>
</div>
