<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $year  = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);

        // Ringkasan bulan ini
        $incomeThisMonth = Transaction::income()
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->sum('amount');

        $expenseThisMonth = Transaction::expense()
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->sum('amount');

        $netIncome = $incomeThisMonth - $expenseThisMonth;

        // Invoice stats
        $invoiceStats = [
            'total'   => Invoice::whereYear('issue_date', $year)->count(),
            'paid'    => Invoice::where('status', 'paid')->whereYear('issue_date', $year)->count(),
            'pending' => Invoice::whereIn('status', ['sent', 'draft'])->whereYear('issue_date', $year)->count(),
            'overdue' => Invoice::where('status', 'overdue')->count(),
        ];

        // Grafik 6 bulan terakhir
        $chartData = $this->getChartData($year);

        // Transaksi terbaru
        $recentTransactions = Transaction::with('category')
            ->latest('transaction_date')
            ->take(8)
            ->get();

        // Invoice terbaru
       $recentInvoices = Invoice::with('client')
    ->whereHas('client')
    ->latest()
    ->take(5)
    ->get();

        return view('dashboard.index', compact(
            'incomeThisMonth', 'expenseThisMonth', 'netIncome',
            'invoiceStats', 'chartData', 'recentTransactions', 'recentInvoices',
            'year', 'month'
        ));
    }

    private function getChartData(int $year): array
    {
        $labels  = [];
        $income  = [];
        $expense = [];

        for ($m = 1; $m <= 12; $m++) {
            $labels[]  = Carbon::create($year, $m)->translatedFormat('M');
            $income[]  = (float) Transaction::income()
                ->whereMonth('transaction_date', $m)
                ->whereYear('transaction_date', $year)
                ->sum('amount');
            $expense[] = (float) Transaction::expense()
                ->whereMonth('transaction_date', $m)
                ->whereYear('transaction_date', $year)
                ->sum('amount');
        }

        return compact('labels', 'income', 'expense');
    }
}
