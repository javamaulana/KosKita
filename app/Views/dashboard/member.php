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
            <div class="card-header bg-white fw-semibold">Tagihan Saya</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Periode</th><th>Nominal</th><th>Jatuh Tempo</th><th>Status Bayar</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($periods as $period): ?>
                            <?php $trx = $transactionByPeriod[(int) $period['id']] ?? null; ?>
                            <tr>
                                <td><?= e($period['month'] . '/' . $period['year']) ?></td>
                                <td><?= e(format_rupiah((float) $period['total_amount'])) ?></td>
                                <td><?= e($period['due_date']) ?></td>
                                <td><span class="badge text-bg-<?= !$trx ? 'secondary' : ($trx['status'] === 'VERIFIED' ? 'success' : ($trx['status'] === 'PENDING' ? 'warning' : 'danger')) ?>">
                                    <?= e($trx['status'] ?? 'BELUM BAYAR') ?>
                                </span></td>
                                <td><a class="btn btn-sm btn-primary" href="<?= e(url('/periods/pay?id=' . $period['id'])) ?>">Bayar</a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card card-koskita">
            <div class="card-header bg-white fw-semibold">Aktivitas Keuangan Terbaru</div>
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
</div>

