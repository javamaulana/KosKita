<?php $user = \App\Core\Auth::user(); ?>

<div class="row">
    <div class="col-md-8 col-lg-6">
        <div class="card card-koskita">
            <div class="card-header bg-white fw-semibold">Profil Saya</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input class="form-control" value="<?= e($user['name']) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input class="form-control" value="<?= e($user['email']) ?>" disabled>
                </div>
                <form method="post" action="<?= e(url('/profile/phone')) ?>">
                    <div class="mb-3">
                        <label class="form-label">Nomor HP</label>
                        <input class="form-control" name="phone_number" value="<?= e($user['phone_number']) ?>" required>
                    </div>
                    <button class="btn btn-primary">Update Nomor HP</button>
                </form>
            </div>
        </div>
    </div>
</div>

