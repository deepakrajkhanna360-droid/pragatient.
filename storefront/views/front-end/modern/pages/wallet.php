<div class="pfh-page">
    <h2>My Wallet</h2>
    <div class="p-4 rounded text-white mb-3" style="background:#e91e63;">
        <small>Available balance</small>
        <h1 class="mb-0">&#8377;<?= number_format((float)$balance, 2) ?></h1>
    </div>
    <h5 class="mt-3">Wallet Transactions</h5>
    <?php if (empty($transactions)): ?><p class="text-muted small">No wallet transactions.</p>
    <?php else: foreach ($transactions as $t): ?>
    <p class="d-flex justify-content-between border-bottom py-2 mb-0"><span><?= $t['type'] ?> · <?= $t['status'] ?> <small class="text-muted"><?= date('d M Y', strtotime($t['date_created'])) ?></small></span>
    <strong class="<?= $t['type'] == 'credit' ? 'text-success' : 'text-danger' ?>"><?= $t['type'] == 'credit' ? '+' : '-' ?>&#8377;<?= number_format((float)$t['amount'], 2) ?></strong></p>
    <?php endforeach; endif; ?>
</div>
