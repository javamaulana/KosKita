<div class="row">
    <div class="col-md-8 col-lg-6">
        <div class="card card-koskita">
            <div class="card-header bg-white fw-semibold">Tambah Tagihan Baru</div>
            <div class="card-body">
                <form method="post" action="<?= e(url('/periods/store')) ?>">
                    <div class="mb-3">
                        <label class="form-label">Bulan</label>
                        <input type="number" name="month" min="1" max="12" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun</label>
                        <input type="number" name="year" min="2000" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nominal Tagihan</label>
                        <input type="number" name="total_amount" min="1" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Jatuh Tempo</label>
                        <input type="date" name="due_date" class="form-control" required>
                    </div>
                    <button class="btn btn-primary">Simpan & Buka WhatsApp</button>
                </form>
            </div>
        </div>
    </div>
</div>

