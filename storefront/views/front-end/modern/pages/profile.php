<div class="pfh-page">
    <h2>My Profile</h2>
    <?php if ($m = $this->session->flashdata('message')): ?><div class="alert alert-success py-2"><?= $m ?></div><?php endif; ?>
    <form method="post" action="<?= base_url('my-account/update_profile') ?>">
        <input type="hidden" name="<?= $csrfName ?>" value="<?= $csrfHash ?>">
        <div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="username" value="<?= htmlspecialchars($user->username ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="<?= htmlspecialchars($user->email ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Mobile</label><input class="form-control" value="<?= htmlspecialchars($user->mobile ?? '') ?>" disabled></div>
        <button class="btn btn-dark">Save</button>
    </form>
</div>
