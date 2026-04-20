<h1 class="h4 mb-3">Riwayat Pembayaran Saya</h1>

<div class="card card-koskita">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Tanggal</th><th>Periode</th><th>Nominal</th><th>Status</th><th>Bukti</th></tr></thead>
                <tbody>
                <?php foreach ($transactions as $trx): ?>
                    <tr>
                        <td><?= e(date('d M Y H:i', strtotime($trx['created_at']))) ?></td>
                        <td><?= e($trx['month'] . '/' . $trx['year']) ?></td>
                        <td><?= e(format_rupiah((float) $trx['amount'])) ?></td>
                        <td>
                            <span class="badge text-bg-<?= $trx['status'] === 'VERIFIED' ? 'success' : ($trx['status'] === 'PENDING' ? 'warning' : 'danger') ?>">
                                <?= e($trx['status']) ?>
                            </span>
                        </td>
                        <td><a target="_blank" class="btn btn-sm btn-outline-secondary" href="<?= e($trx['proof_image']) ?>">Lihat</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

