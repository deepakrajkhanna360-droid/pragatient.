<div class="pfh-page">
    <h2>Contact Us</h2>
    <?= isset($contact_us) ? $contact_us : '' ?>
    <?php $ws = (isset($web_settings) && is_array($web_settings)) ? $web_settings : array(); ?>
    <p class="mt-3"><i class="fas fa-envelope"></i> <?= isset($ws['support_email']) ? $ws['support_email'] : '' ?> &nbsp; <i class="fas fa-phone"></i> <?= isset($ws['support_phone']) ? $ws['support_phone'] : '' ?></p>
</div>
