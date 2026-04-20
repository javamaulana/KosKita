<h1 class="h4 mb-3">Daftar Penghuni (Member)</h1>

<div class="card card-koskita">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Nama</th><th>Email</th><th>No HP</th><th>WhatsApp</th></tr></thead>
                <tbody>
                <?php foreach ($members as $member): ?>
                    <?php
                    $phone = preg_replace('/\D+/', '', (string) $member['phone_number']);
                    if (str_starts_with($phone, '0')) {
                        $phone = '62' . substr($phone, 1);
                    }
                    $text = rawurlencode('Halo ' . $member['name'] . ', ini pengingat pembayaran tagihan kos dari admin KosKita.');
                    $waLink = $phone ? "https://wa.me/{$phone}?text={$text}" : '';
                    ?>
                    <tr>
                        <td><?= e($member['name']) ?></td>
                        <td><?= e($member['email']) ?></td>
                        <td><?= e($member['phone_number']) ?></td>
                        <td>
                            <?php if ($waLink): ?>
                                <a target="_blank" class="btn btn-sm btn-success" href="<?= e($waLink) ?>">Tagih via WA</a>
                            <?php else: ?>
                                <span class="text-muted">No HP belum valid</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

