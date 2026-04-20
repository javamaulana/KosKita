<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-koskita">
            <div class="card-body">
                <p class="text-muted mb-1">Total Saldo Kos</p>
                <h2 class="h4 mb-0"><?= e(format_rupiah((float) $balance)) ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card card-koskita mb-4">
            <div class="card-header bg-white fw-semibold">Verifikasi Masuk (Pending)</div>
            <div class="card-body">
                <?php if (!$pendingTransactions): ?>
                    <p class="text-muted mb-0">Tidak ada transaksi pending.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Nama</th><th>Periode</th><th>Nominal</th><th>Bukti</th><th>Aksi</th></tr></thead>
                            <tbody>
                            <?php foreach ($pendingTransactions as $trx): ?>
                                <tr>
                                    <td><?= e($trx['user_name']) ?></td>
                                    <td><?= e($trx['month'] . '/' . $trx['year']) ?></td>
                                    <td><?= e(format_rupiah((float) $trx['amount'])) ?></td>
                                    <td><a class="btn btn-sm btn-outline-secondary" target="_blank" href="<?= e($trx['proof_image']) ?>">Lihat</a></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <form method="post" action="<?= e(url('/transactions/verify')) ?>">
                                                <input type="hidden" name="id" value="<?= e((string) $trx['id']) ?>">
                                                <input type="hidden" name="action" value="accept">
                                                <button class="btn btn-sm btn-success">Terima</button>
                                            </form>
                                            <form method="post" action="<?= e(url('/transactions/verify')) ?>">
                                                <input type="hidden" name="id" value="<?= e((string) $trx['id']) ?>">
                                                <input type="hidden" name="action" value="reject">
                                                <button class="btn btn-sm btn-danger">Tolak</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card card-koskita">
            <div class="card-header bg-white fw-semibold">Riwayat Keuangan Terakhir</div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <?php foreach ($activities as $act): ?>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <div>
                                <strong><?= e($act['activity_type'] === 'INCOME' ? 'Pemasukan' : 'Pengeluaran') ?></strong>
                                <div class="small text-muted">
                                    <?= e($act['actor_name']) ?> - <?= e(date('d M Y H:i', strtotime($act['created_at']))) ?>
                                </div>
                            </div>
                            <span class="<?= $act['activity_type'] === 'INCOME' ? 'text-success' : 'text-danger' ?>">
                                <?= e(format_rupiah((float) $act['amount'])) ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-koskita">
            <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
                <span>Kelola Tagihan</span>
                <a class="btn btn-sm btn-primary" href="<?= e(url('/periods/create')) ?>">Tambah</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Periode</th><th>Nominal</th><th>Jatuh Tempo</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php foreach ($periods as $period): ?>
                            <?php $late = (today() > $period['due_date'] && $period['status'] === 'OPEN'); ?>
                            <tr>
                                <td><?= e($period['month'] . '/' . $period['year']) ?></td>
                                <td><?= e(format_rupiah((float) $period['total_amount'])) ?></td>
                                <td><?= e($period['due_date']) ?></td>
                                <td>
                                    <?php if ($late): ?>
                                        <span class="badge text-bg-danger">TERLAMBAT</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary"><?= e($period['status']) ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

