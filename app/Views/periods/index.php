<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Kelola Tagihan</h1>
    <a class="btn btn-primary" href="<?= e(url('/periods/create')) ?>">Tambah Tagihan</a>
</div>

<div class="card card-koskita">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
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

