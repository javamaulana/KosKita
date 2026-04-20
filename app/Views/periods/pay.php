<div class="row">
    <div class="col-md-8 col-lg-6">
        <div class="card card-koskita">
            <div class="card-header bg-white fw-semibold">Form Pembayaran</div>
            <div class="card-body">
                <div class="mb-3">
                    <div>Periode: <strong><?= e($period['month'] . '/' . $period['year']) ?></strong></div>
                    <div>Total Tagihan: <strong><?= e(format_rupiah((float) $period['total_amount'])) ?></strong></div>
                    <div>Jatuh Tempo: <strong><?= e($period['due_date']) ?></strong></div>
                </div>
                <form method="post" action="<?= e(url('/periods/pay')) ?>" enctype="multipart/form-data">
                    <input type="hidden" name="period_id" value="<?= e((string) $period['id']) ?>">
                    <div class="mb-3">
                        <label class="form-label">Nominal Bayar</label>
                        <input type="number" name="amount" min="1" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bukti Transfer (jpg/png/webp)</label>
                        <input type="file" name="proof_image" accept=".jpg,.jpeg,.png,.webp" class="form-control" required>
                    </div>
                    <button class="btn btn-primary">Kirim untuk Verifikasi</button>
                </form>
            </div>
        </div>
    </div>
</div>

