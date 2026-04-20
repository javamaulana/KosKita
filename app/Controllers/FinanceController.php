<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Expense;
use App\Models\Transaction;

class FinanceController extends Controller
{
    public function index(): void
    {
        Auth::requireRole('ADMIN');
        $transactionModel = new Transaction();
        $expenseModel = new Expense();

        $incomes = $transactionModel->verifiedList();
        $expenses = $expenseModel->all();
        $incomeTotal = $transactionModel->verifiedTotal();
        $expenseTotal = $expenseModel->total();

        $this->view('finance/index', [
            'title' => 'Keuangan',
            'incomes' => $incomes,
            'expenses' => $expenses,
            'incomeTotal' => $incomeTotal,
            'expenseTotal' => $expenseTotal,
            'balance' => $incomeTotal - $expenseTotal,
        ]);
    }

    public function storeExpense(): void
    {
        Auth::requireRole('ADMIN');
        $description = trim($_POST['description'] ?? '');
        $amount = (float) ($_POST['amount'] ?? 0);

        if ($description === '' || $amount <= 0) {
            set_flash('error', 'Deskripsi dan nominal pengeluaran wajib diisi.');
            redirect('/finance');
        }

        $proof = $this->handleUpload('proof_image');
        if ($proof === null) {
            set_flash('error', 'Bukti pengeluaran wajib berupa gambar.');
            redirect('/finance');
        }

        $user = Auth::user();
        $expenseModel = new Expense();
        $expenseModel->create($description, $amount, $proof, (int) $user['id']);

        set_flash('success', 'Pengeluaran baru berhasil dicatat.');
        redirect('/finance');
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

        $filename = uniqid('expense_', true) . '.' . $allowed[$mime];
        $target = rtrim(UPLOAD_DIR, '/\\') . DIRECTORY_SEPARATOR . $filename;
        if (!move_uploaded_file($tmp, $target)) {
            return null;
        }

        return UPLOAD_URL . '/' . $filename;
    }
}

