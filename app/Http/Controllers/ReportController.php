<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Invoice;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        // Income breakdown
        $incomeByCategory = Transaction::income()
            ->with('category')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->get()
            ->groupBy(fn($t) => $t->category?->name ?? 'Tidak Berkategori')
            ->map(fn($g) => $g->sum('amount'));

        // Expense breakdown
        $expenseByCategory = Transaction::expense()
            ->with('category')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->get()
            ->groupBy(fn($t) => $t->category?->name ?? 'Tidak Berkategori')
            ->map(fn($g) => $g->sum('amount'));

        $totalIncome  = $incomeByCategory->sum();
        $totalExpense = $expenseByCategory->sum();
        $netProfit    = $totalIncome - $totalExpense;

        // Recent transactions for report
        $transactions = Transaction::with('category')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->latest('transaction_date')
            ->get();

        // Invoice summary
        $invoiceSummary = Invoice::whereBetween('issue_date', [$startDate, $endDate])
            ->selectRaw('status, COUNT(*) as count, SUM(total) as total')
            ->groupBy('status')
            ->get();

        return view('reports.index', compact(
            'startDate', 'endDate',
            'incomeByCategory', 'expenseByCategory',
            'totalIncome', 'totalExpense', 'netProfit',
            'transactions', 'invoiceSummary'
        ));
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $incomeByCategory = Transaction::income()
            ->with('category')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->get()
            ->groupBy(fn($t) => $t->category?->name ?? 'Tidak Berkategori')
            ->map(fn($g) => $g->sum('amount'));

        $expenseByCategory = Transaction::expense()
            ->with('category')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->get()
            ->groupBy(fn($t) => $t->category?->name ?? 'Tidak Berkategori')
            ->map(fn($g) => $g->sum('amount'));

        $totalIncome  = $incomeByCategory->sum();
        $totalExpense = $expenseByCategory->sum();
        $netProfit    = $totalIncome - $totalExpense;

        $transactions = Transaction::with('category')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->latest('transaction_date')
            ->get();

        $pdf = Pdf::loadView('reports.pdf', compact(
            'startDate', 'endDate',
            'incomeByCategory', 'expenseByCategory',
            'totalIncome', 'totalExpense', 'netProfit', 'transactions'
        ))->setPaper('A4', 'portrait');

        return $pdf->download("Laporan-{$startDate}-sd-{$endDate}.pdf");
    }
}
