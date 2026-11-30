<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="pfh-page">
            <h2 class="mb-4">Create Account</h2>
            <div id="regMsg"></div>
            <form id="regForm">
                <input type="hidden" name="<?= $csrfName ?>" value="<?= $csrfHash ?>">
                <div class="mb-3"><label class="form-label">Full name</label><input class="form-control" name="name" required></div>
                <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
                <div class="mb-3"><label class="form-label">Mobile</label><input class="form-control" name="mobile" required></div>
                <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
                <button class="btn btn-dark w-100" type="submit">Create Account</button>
            </form>
            <p class="mt-3 mb-0 text-center">Already have an account? <a href="<?= base_url('login') ?>">Login</a></p>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function(){
    var f = document.getElementById('regForm');
    f.addEventListener('submit', function(e){
        e.preventDefault();
        var data = new URLSearchParams(new FormData(f));
        fetch('<?= base_url("login/register") ?>', {method:'POST', body: data, headers:{'X-Requested-With':'XMLHttpRequest'}})
        .then(r => r.json()).then(function(res){
            var el = document.getElementById('regMsg');
            el.innerHTML = res.error ? '<div class="alert alert-danger py-2">'+res.message+'</div>' : '<div class="alert alert-success py-2">'+res.message+'</div>';
            if (!res.error) { setTimeout(function(){ window.location = res.redirect; }, 800); }
        });
    });
});
</script>
