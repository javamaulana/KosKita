<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card card-koskita">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Login <?= e(APP_NAME) ?></h1>
                <p class="text-muted">Versi awal menggunakan login email terdaftar.</p>
                <form method="post" action="<?= e(url('/login')) ?>">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                    </div>
                    <button class="btn btn-primary w-100">Masuk</button>
                </form>
            </div>
        </div>
    </div>
</div>

