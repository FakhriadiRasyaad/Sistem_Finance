<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\InvoicePayment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with('client')->whereHas('client')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('invoice_number', 'like', "%{$request->search}%")
                  ->orWhereHas('client', fn($q) => $q->where('name', 'like', "%{$request->search}%"));
            });
        }

        $invoices = $query->paginate(10)->withQueryString();
        $clients  = Client::active()->get();

        return view('invoices.index', compact('invoices', 'clients'));
    }

    public function create()
    {
        $clients          = Client::active()->get();
        $invoiceNumber    = Invoice::generateInvoiceNumber();
        return view('invoices.create', compact('clients', 'invoiceNumber'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id'    => 'required|exists:clients,id',
            'invoice_number' => 'required|unique:invoices',
            'issue_date'   => 'required|date',
            'due_date'     => 'required|date|after_or_equal:issue_date',
            'status'       => 'required|in:draft,sent,paid,overdue,cancelled',
            'tax_rate'     => 'nullable|numeric|min:0|max:100',
            'discount'     => 'nullable|numeric|min:0',
            'notes'        => 'nullable|string',
            'terms'        => 'nullable|string',
            'items'        => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity'    => 'required|numeric|min:0.01',
            'items.*.unit_price'  => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $subtotal   = 0;
            $items      = [];
            foreach ($request->items as $i => $item) {
                $total     = $item['quantity'] * $item['unit_price'];
                $subtotal += $total;
                $items[]   = new InvoiceItem([
                    'description' => $item['description'],
                    'quantity'    => $item['quantity'],
                    'unit'        => $item['unit'] ?? null,
                    'unit_price'  => $item['unit_price'],
                    'total'       => $total,
                    'sort_order'  => $i,
                ]);
            }

            $taxRate   = (float) ($request->tax_rate ?? 0);
            $discount  = (float) ($request->discount ?? 0);
            $taxAmount = $subtotal * ($taxRate / 100);
            $total     = $subtotal + $taxAmount - $discount;

            $invoice = Invoice::create([
                'invoice_number' => $validated['invoice_number'],
                'client_id'      => $validated['client_id'],
                'user_id'        => auth()->id(),
                'issue_date'     => $validated['issue_date'],
                'due_date'       => $validated['due_date'],
                'status'         => $validated['status'],
                'subtotal'       => $subtotal,
                'tax_rate'       => $taxRate,
                'tax_amount'     => $taxAmount,
                'discount'       => $discount,
                'total'          => $total,
                'notes'          => $request->notes,
                'terms'          => $request->terms,
            ]);

            $invoice->items()->saveMany($items);
        });

        return redirect()->route('invoices.index')->with('success', 'Invoice berhasil dibuat!');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['client', 'items', 'payments.user', 'user']);
        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $invoice->load(['client', 'items']);
        $clients = Client::active()->get();
        return view('invoices.edit', compact('invoice', 'clients'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'client_id'    => 'required|exists:clients,id',
            'issue_date'   => 'required|date',
            'due_date'     => 'required|date|after_or_equal:issue_date',
            'status'       => 'required|in:draft,sent,paid,overdue,cancelled',
            'tax_rate'     => 'nullable|numeric|min:0|max:100',
            'discount'     => 'nullable|numeric|min:0',
            'items'        => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity'    => 'required|numeric|min:0.01',
            'items.*.unit_price'  => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $validated, $invoice) {
            $subtotal = 0;
            $invoice->items()->delete();
            $items = [];
            foreach ($request->items as $i => $item) {
                $total     = $item['quantity'] * $item['unit_price'];
                $subtotal += $total;
                $items[]   = new InvoiceItem([
                    'description' => $item['description'],
                    'quantity'    => $item['quantity'],
                    'unit'        => $item['unit'] ?? null,
                    'unit_price'  => $item['unit_price'],
                    'total'       => $total,
                    'sort_order'  => $i,
                ]);
            }

            $taxRate   = (float) ($request->tax_rate ?? 0);
            $discount  = (float) ($request->discount ?? 0);
            $taxAmount = $subtotal * ($taxRate / 100);
            $total     = $subtotal + $taxAmount - $discount;

            $invoice->update([
                'client_id'  => $validated['client_id'],
                'issue_date' => $validated['issue_date'],
                'due_date'   => $validated['due_date'],
                'status'     => $validated['status'],
                'subtotal'   => $subtotal,
                'tax_rate'   => $taxRate,
                'tax_amount' => $taxAmount,
                'discount'   => $discount,
                'total'      => $total,
                'notes'      => $request->notes,
                'terms'      => $request->terms,
            ]);

            $invoice->items()->saveMany($items);
        });

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice berhasil diperbarui!');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'Invoice berhasil dihapus!');
    }

    public function print(Invoice $invoice)
    {
        $invoice->load(['client', 'items', 'user']);
        return view('invoices.print', compact('invoice'));
    }

    public function downloadPdf(Invoice $invoice)
    {
        $invoice->load(['client', 'items', 'user']);
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'))
                  ->setPaper('A4', 'portrait');
        return $pdf->download("Invoice-{$invoice->invoice_number}.pdf");
    }

    public function uploadPayment(Request $request, Invoice $invoice)
    {
        $request->validate([
            'amount'         => 'required|numeric|min:1',
            'payment_date'   => 'required|date',
            'payment_method' => 'required|string',
            'proof_file'     => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'bank_name'      => 'nullable|string',
            'account_number' => 'nullable|string',
            'notes'          => 'nullable|string',
        ]);

        $proofPath = null;
        if ($request->hasFile('proof_file')) {
            $proofPath = $request->file('proof_file')->store('payment-proofs', 'public');
        }

        InvoicePayment::create([
            'invoice_id'     => $invoice->id,
            'user_id'        => auth()->id(),
            'amount'         => $request->amount,
            'payment_date'   => $request->payment_date,
            'payment_method' => $request->payment_method,
            'proof_file'     => $proofPath,
            'bank_name'      => $request->bank_name,
            'account_number' => $request->account_number,
            'notes'          => $request->notes,
        ]);

        // Update status if fully paid
        $totalPaid = $invoice->payments()->sum('amount');
        if ($totalPaid >= $invoice->total) {
            $invoice->update(['status' => 'paid']);
        }

        return redirect()->route('invoices.show', $invoice)->with('success', 'Bukti pembayaran berhasil diupload!');
    }
}