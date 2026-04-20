<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\DuePeriod;
use App\Models\Transaction;
use App\Models\User;

class PeriodController extends Controller
{
    public function index(): void
    {
        Auth::requireRole('ADMIN');
        $periodModel = new DuePeriod();
        $this->view('periods/index', [
            'title' => 'Kelola Tagihan',
            'periods' => $periodModel->all(),
        ]);
    }

    public function createForm(): void
    {
        Auth::requireRole('ADMIN');
        $this->view('periods/create', ['title' => 'Tambah Tagihan']);
    }

    public function store(): void
    {
        Auth::requireRole('ADMIN');

        $month = (int) ($_POST['month'] ?? 0);
        $year = (int) ($_POST['year'] ?? 0);
        $total = (float) ($_POST['total_amount'] ?? 0);
        $dueDate = $_POST['due_date'] ?? '';

        if ($month < 1 || $month > 12 || $year < 2000 || $total <= 0 || $dueDate === '') {
            set_flash('error', 'Data tagihan tidak valid.');
            redirect('/periods/create');
        }

        $periodModel = new DuePeriod();
        $periodModel->create($month, $year, $total, $dueDate);

        $text = rawurlencode("Pengumuman Tagihan KosKita\nPeriode: {$month}/{$year}\nNominal: " . format_rupiah($total) . "\nJatuh Tempo: {$dueDate}\nMohon segera melakukan pembayaran.");
        $waUrl = "https://wa.me/?text={$text}";

        echo '<!doctype html><html><head><meta charset="utf-8"><title>Redirect</title></head><body>';
        echo '<script>window.open("' . e($waUrl) . '","_blank");window.location.href="' . e(url('/periods')) . '";</script>';
        echo '</body></html>';
        exit;
    }

    public function residents(): void
    {
        Auth::requireRole('ADMIN');
        $userModel = new User();
        $this->view('periods/residents', [
            'title' => 'Daftar Penghuni',
            'members' => $userModel->allMembers(),
        ]);
    }

    public function myBills(): void
    {
        Auth::requireLogin();
        $user = Auth::user();

        $periodModel = new DuePeriod();
        $transactionModel = new Transaction();
        $transactions = $transactionModel->forUser((int) $user['id']);

        $byPeriod = [];
        foreach ($transactions as $trx) {
            $byPeriod[(int) $trx['period_id']] = $trx;
        }

        $this->view('periods/my_bills', [
            'title' => 'Tagihan Saya',
            'periods' => $periodModel->all(),
            'transactionByPeriod' => $byPeriod,
        ]);
    }

    public function history(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $transactionModel = new Transaction();
        $this->view('periods/history', [
            'title' => 'Riwayat Saya',
            'transactions' => $transactionModel->forUser((int) $user['id']),
        ]);
    }

    public function payForm(): void
    {
        Auth::requireLogin();
        $periodId = (int) ($_GET['id'] ?? 0);
        $periodModel = new DuePeriod();
        $period = $periodModel->find($periodId);
        if (!$period) {
            http_response_code(404);
            exit('Tagihan tidak ditemukan.');
        }

        $this->view('periods/pay', [
            'title' => 'Bayar Tagihan',
            'period' => $period,
        ]);
    }

    public function paySubmit(): void
    {
        Auth::requireLogin();
        $user = Auth::user();

        $periodId = (int) ($_POST['period_id'] ?? 0);
        $amount = (float) ($_POST['amount'] ?? 0);
        if ($periodId <= 0 || $amount <= 0) {
            set_flash('error', 'Nominal pembayaran tidak valid.');
            redirect('/my-bills');
        }

        $proof = $this->handleUpload('proof_image');
        if ($proof === null) {
            set_flash('error', 'Upload bukti transfer wajib berupa gambar (jpg/jpeg/png/webp).');
            redirect('/periods/pay?id=' . $periodId);
        }

        $transactionModel = new Transaction();
        $transactionModel->create((int) $user['id'], $periodId, $amount, $proof);

        set_flash('success', 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi admin.');
        redirect('/my-bills');
    }

    public function verify(): void
    {
        Auth::requireRole('ADMIN');
        $id = (int) ($_POST['id'] ?? 0);
        $action = $_POST['action'] ?? '';
        $status = $action === 'accept' ? 'VERIFIED' : 'REJECTED';

        if ($id <= 0 || !in_array($action, ['accept', 'reject'], true)) {
            set_flash('error', 'Permintaan verifikasi tidak valid.');
            redirect('/dashboard');
        }

        $transactionModel = new Transaction();
        $transactionModel->updateStatus($id, $status);

        set_flash('success', 'Status pembayaran berhasil diperbarui ke ' . $status . '.');
        redirect('/dashboard');
    }

    private function handleUpload(string $field): ?string
    {
        if (!isset($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }

        $tmp = $_FILES[$field]['tmp_name'];
        $mime = mime_content_type($tmp);
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($allowed[$mime])) {
            return null;
        }

        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0777, true);
        }

        $filename = uniqid('proof_', true) . '.' . $allowed[$mime];
        $target = rtrim(UPLOAD_DIR, '/\\') . DIRECTORY_SEPARATOR . $filename;
        if (!move_uploaded_file($tmp, $target)) {
            return null;
        }

        return UPLOAD_URL . '/' . $filename;
    }
}
