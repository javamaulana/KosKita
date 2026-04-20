<h1 class="h4 mb-3">Tagihan Saya</h1>

<div class="card card-koskita">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Periode</th><th>Nominal</th><th>Jatuh Tempo</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($periods as $period): ?>
                    <?php $trx = $transactionByPeriod[(int) $period['id']] ?? null; ?>
                    <tr>
                        <td><?= e($period['month'] . '/' . $period['year']) ?></td>
                        <td><?= e(format_rupiah((float) $period['total_amount'])) ?></td>
                        <td><?= e($period['due_date']) ?></td>
                        <td>
                            <span class="badge text-bg-<?= !$trx ? 'secondary' : ($trx['status'] === 'VERIFIED' ? 'success' : ($trx['status'] === 'PENDING' ? 'warning' : 'danger')) ?>">
                                <?= e($trx['status'] ?? 'BELUM BAYAR') ?>
                            </span>
                        </td>
                        <td>
                            <a class="btn btn-sm btn-primary" href="<?= e(url('/periods/pay?id=' . $period['id'])) ?>">Upload Bukti</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

