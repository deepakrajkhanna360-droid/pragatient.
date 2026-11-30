<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="pfh-page">
            <h2 class="mb-4">Login</h2>
            <div id="loginMsg"></div>
            <form id="loginForm">
                <input type="hidden" name="<?= $csrfName ?>" value="<?= $csrfHash ?>">
                <div class="mb-3"><label class="form-label">Mobile / Email</label><input class="form-control" name="identity" required></div>
                <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
                <button class="btn btn-dark w-100" type="submit"><i class="fas fa-sign-in-alt"></i> Login</button>
            </form>
            <p class="mt-3 mb-0 text-center">New here? <a href="<?= base_url('login/register_page') ?>">Create an account</a></p>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function(){
    var f = document.getElementById('loginForm');
    f.addEventListener('submit', function(e){
        e.preventDefault();
        var data = new URLSearchParams(new FormData(f));
        fetch('<?= base_url("login/login_check") ?>', {method:'POST', body: data, headers:{'X-Requested-With':'XMLHttpRequest'}})
        .then(r => r.json()).then(function(res){
            var el = document.getElementById('loginMsg');
            el.innerHTML = res.error ? '<div class="alert alert-danger py-2">'+res.message+'</div>' : '<div class="alert alert-success py-2">'+res.message+'</div>';
            if (!res.error) { setTimeout(function(){ window.location = res.redirect; }, 600); }
        });
    });
});
</script>
