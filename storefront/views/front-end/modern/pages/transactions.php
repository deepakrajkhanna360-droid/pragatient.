<h2 class="pfh-section-title">Transactions</h2>
<?php if (empty($transactions)): ?><div class="pfh-page text-center text-muted">No transactions.</div>
<?php else: ?>
<div class="pfh-page table-responsive"><table class="table"><thead><tr><th>ID</th><th>Type</th><th>Method</th><th>Status</th><th>Amount</th><th>Date</th></tr></thead><tbody>
<?php foreach ($transactions as $t): ?>
<tr><td>#<?= $t['id'] ?></td><td><?= $t['transaction_type'] ?> / <?= $t['type'] ?></td><td><?= $t['payment_method'] ?? '-' ?></td><td><?= $t['status'] ?></td><td>&#8377;<?= number_format((float)$t['amount'], 2) ?></td><td class="small text-muted"><?= date('d M Y', strtotime($t['date_created'])) ?></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
