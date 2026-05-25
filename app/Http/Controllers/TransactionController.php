<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('category')->latest('transaction_date');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('description', 'like', "%{$request->search}%")
                  ->orWhere('reference_no', 'like', "%{$request->search}%");
            });
        }

        $transactions = $query->paginate(15)->withQueryString();
        $categories   = Category::active()->get();

        $totalIncome   = Transaction::income()->thisMonth()->sum('amount');
        $totalExpense  = Transaction::expense()->thisMonth()->sum('amount');

        return view('transactions.index', compact(
            'transactions', 'categories', 'totalIncome', 'totalExpense'
        ));
    }

    public function create(Request $request)
    {
        $type       = $request->get('type', 'income');
        $categories = Category::active()->where('type', $type)->get();
        return view('transactions.create', compact('categories', 'type'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'             => 'required|in:income,expense',
            'category_id'      => 'nullable|exists:categories,id',
            'amount'           => 'required|numeric|min:1',
            'description'      => 'required|string|max:255',
            'notes'            => 'nullable|string',
            'transaction_date' => 'required|date',
            'payment_method'   => 'required|string',
            'attachment'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('transactions', 'public');
        }

        Transaction::create([
            'reference_no'     => Transaction::generateReferenceNo($validated['type']),
            'type'             => $validated['type'],
            'category_id'      => $validated['category_id'],
            'user_id'          => auth()->id(),
            'amount'           => $validated['amount'],
            'description'      => $validated['description'],
            'notes'            => $validated['notes'],
            'transaction_date' => $validated['transaction_date'],
            'payment_method'   => $validated['payment_method'],
            'attachment'       => $attachmentPath,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dicatat!');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('category', 'user');
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $categories = Category::active()->where('type', $transaction->type)->get();
        return view('transactions.edit', compact('transaction', 'categories'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'category_id'      => 'nullable|exists:categories,id',
            'amount'           => 'required|numeric|min:1',
            'description'      => 'required|string|max:255',
            'notes'            => 'nullable|string',
            'transaction_date' => 'required|date',
            'payment_method'   => 'required|string',
            'attachment'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $attachmentPath = $transaction->attachment;
        if ($request->hasFile('attachment')) {
            if ($attachmentPath) Storage::disk('public')->delete($attachmentPath);
            $attachmentPath = $request->file('attachment')->store('transactions', 'public');
        }

        $transaction->update([
            'category_id'      => $validated['category_id'],
            'amount'           => $validated['amount'],
            'description'      => $validated['description'],
            'notes'            => $validated['notes'],
            'transaction_date' => $validated['transaction_date'],
            'payment_method'   => $validated['payment_method'],
            'attachment'       => $attachmentPath,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy(Transaction $transaction)
    {
        if ($transaction->attachment) {
            Storage::disk('public')->delete($transaction->attachment);
        }
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus!');
    }
}
