<h1 class="h4 mb-3">Keuangan</h1>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-koskita">
            <div class="card-body">
                <p class="text-muted mb-1">Total Pemasukan (Verified)</p>
                <h3 class="h5 mb-0 text-success"><?= e(format_rupiah((float) $incomeTotal)) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-koskita">
            <div class="card-body">
                <p class="text-muted mb-1">Total Pengeluaran</p>
                <h3 class="h5 mb-0 text-danger"><?= e(format_rupiah((float) $expenseTotal)) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-koskita">
            <div class="card-body">
                <p class="text-muted mb-1">Saldo</p>
                <h3 class="h5 mb-0"><?= e(format_rupiah((float) $balance)) ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="card card-koskita mb-4">
    <div class="card-header bg-white fw-semibold">Catat Pengeluaran Baru</div>
    <div class="card-body">
        <form class="row g-3" method="post" action="<?= e(url('/expenses/store')) ?>" enctype="multipart/form-data">
            <div class="col-md-5">
                <label class="form-label">Deskripsi</label>
                <input name="description" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Nominal</label>
                <input type="number" min="1" name="amount" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Foto Bukti</label>
                <input type="file" name="proof_image" accept=".jpg,.jpeg,.png,.webp" class="form-control" required>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button class="btn btn-primary w-100">Simpan</button>
            </div>
        </form>
    </div>
</div>

<ul class="nav nav-tabs" id="financeTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#income-pane" type="button">Pemasukan</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#expense-pane" type="button">Pengeluaran</button>
    </li>
</ul>
<div class="tab-content border border-top-0 bg-white p-3 rounded-bottom">
    <div class="tab-pane fade show active" id="income-pane">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Tanggal</th><th>Nama</th><th>Periode</th><th>Nominal</th><th>Bukti</th></tr></thead>
                <tbody>
                <?php foreach ($incomes as $row): ?>
                    <tr>
                        <td><?= e(date('d M Y H:i', strtotime($row['created_at']))) ?></td>
                        <td><?= e($row['user_name']) ?></td>
                        <td><?= e($row['month'] . '/' . $row['year']) ?></td>
                        <td class="text-success"><?= e(format_rupiah((float) $row['amount'])) ?></td>
                        <td><a class="btn btn-sm btn-outline-secondary" target="_blank" href="<?= e($row['proof_image']) ?>">Lihat</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="tab-pane fade" id="expense-pane">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Tanggal</th><th>Deskripsi</th><th>Nominal</th><th>Dicatat Oleh</th><th>Bukti</th></tr></thead>
                <tbody>
                <?php foreach ($expenses as $row): ?>
                    <tr>
                        <td><?= e(date('d M Y H:i', strtotime($row['created_at']))) ?></td>
                        <td><?= e($row['description']) ?></td>
                        <td class="text-danger"><?= e(format_rupiah((float) $row['amount'])) ?></td>
                        <td><?= e($row['recorder_name']) ?></td>
                        <td><a class="btn btn-sm btn-outline-secondary" target="_blank" href="<?= e($row['proof_image']) ?>">Lihat</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

