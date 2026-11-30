<script>
    (function () {
        document.querySelectorAll('[data-eye]').forEach(function (b) {
            b.addEventListener('click', function () {
                var i = document.getElementById(b.dataset.eye);
                var show = i.type === 'password';
                i.type = show ? 'text' : 'password';
                b.innerHTML = show ? '<i class="far fa-eye-slash"></i>' : '<i class="far fa-eye"></i>';
            });
        });
        document.querySelectorAll('.au-js-form').forEach(function (f) {
            f.addEventListener('submit', function () {
                var b = f.querySelector('.au-submit');
                b.disabled = true;
                b.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memproses...';
            });
        });
    })();
</script>
