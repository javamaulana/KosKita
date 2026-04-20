<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\DuePeriod;
use App\Models\Expense;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $user = Auth::user();

        $transactionModel = new Transaction();
        $expenseModel = new Expense();
        $periodModel = new DuePeriod();

        $verified = $transactionModel->verifiedTotal();
        $expenses = $expenseModel->total();
        $balance = $verified - $expenses;

        $activities = array_merge(
            $transactionModel->latestVerified(10),
            $expenseModel->latest(10)
        );

        usort($activities, static fn ($a, $b) => strtotime($b['created_at']) <=> strtotime($a['created_at']));
        $activities = array_slice($activities, 0, 5);

        if ($user['role'] === 'ADMIN') {
            $this->view('dashboard/admin', [
                'title' => 'Dashboard Admin',
                'balance' => $balance,
                'pendingTransactions' => $transactionModel->pending(),
                'periods' => $periodModel->all(),
                'activities' => $activities,
            ]);
            return;
        }

        $userBills = $periodModel->all();
        $myTransactions = $transactionModel->forUser((int) $user['id']);
        $transactionByPeriod = [];
        foreach ($myTransactions as $trx) {
            $transactionByPeriod[(int) $trx['period_id']] = $trx;
        }

        $this->view('dashboard/member', [
            'title' => 'Dashboard Member',
            'balance' => $balance,
            'periods' => $userBills,
            'activities' => $activities,
            'transactionByPeriod' => $transactionByPeriod,
        ]);
    }
}

