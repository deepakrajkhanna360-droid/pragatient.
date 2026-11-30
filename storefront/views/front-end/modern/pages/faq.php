<h2 class="pfh-section-title">Frequently Asked Questions</h2>
<?php
$faqs = isset($faq) ? $faq : array();
if (is_string($faqs)) { $dec = json_decode($faqs, true); $faqs = is_array($dec) ? $dec : array(); }
?>
<?php if (!empty($faqs)): ?>
<div class="accordion" id="faqAcc">
<?php $i = 0; foreach ($faqs as $f):
    if (is_string($f)) { $dec = json_decode($f, true); $f = is_array($dec) ? $dec : array('question' => '', 'answer' => ''); }
    $q = isset($f['question']) ? $f['question'] : ''; $a = isset($f['answer']) ? $f['answer'] : '';
    if ($q === '') continue; $i++; ?>
    <div class="accordion-item">
        <h2 class="accordion-header"><button class="accordion-button <?= $i > 1 ? 'collapsed' : '' ?>" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>"><?= $q ?></button></h2>
        <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i == 1 ? 'show' : '' ?>" data-bs-parent="#faqAcc"><div class="accordion-body"><?= $a ?></div></div>
    </div>
<?php endforeach; ?>
</div>
<?php if ($i === 0): ?><p class="text-muted">No FAQs yet.</p><?php endif; ?>
<?php else: ?><p class="text-muted">No FAQs yet.</p><?php endif; ?>
