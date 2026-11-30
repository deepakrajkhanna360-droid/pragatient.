<h2 class="pfh-section-title">My Favorites</h2>
<?php
$favs = $favorites ?? [];
if (is_string($favs)) { $d = json_decode($favs, true); $favs = is_array($d) ? $d : []; }
if (isset($favs['data'])) $favs = $favs['data'];
?>
<?php if (empty($favs)): ?><div class="pfh-page text-center text-muted">No favorites yet.</div>
<?php else: ?>
<div class="row g-3">
<?php foreach ($favs as $f): $p = (isset($f['product'])) ? $f['product'] : $f; ?>
    <div class="col-6 col-md-3">
        <div class="card pfh-product-card">
            <a href="<?= base_url('products/details/' . ($p['slug'] ?? '')) ?>"><img src="<?= $p['image'] ?? '' ?>" alt=""></a>
            <div class="card-body"><h6 class="text-truncate"><?= character_limiter($p['name'] ?? '', 30) ?></h6></div>
        </div>
    </div>
<?php endforeach; endif; ?>
</div>
