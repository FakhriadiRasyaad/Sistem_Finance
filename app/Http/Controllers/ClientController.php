<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::latest();
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('company', 'like', "%{$request->search}%");
            });
        }
        $clients = $query->paginate(10)->withQueryString();
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'city'    => 'nullable|string|max:100',
            'npwp'    => 'nullable|string|max:30',
        ]);

        Client::create($validated);
        return redirect()->route('clients.index')->with('success', 'Klien berhasil ditambahkan!');
    }

    public function show(Client $client)
    {
        $client->load('invoices');
        $totalInvoices = $client->invoices->count();
        $totalRevenue  = $client->invoices->sum('total');
        $paidInvoices  = $client->invoices->where('status', 'paid')->count();
        return view('clients.show', compact('client', 'totalInvoices', 'totalRevenue', 'paidInvoices'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'nullable|email|max:255',
            'phone'     => 'nullable|string|max:20',
            'company'   => 'nullable|string|max:255',
            'address'   => 'nullable|string',
            'city'      => 'nullable|string|max:100',
            'npwp'      => 'nullable|string|max:30',
            'is_active' => 'boolean',
        ]);

        $client->update($validated);
        return redirect()->route('clients.index')->with('success', 'Data klien berhasil diperbarui!');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Klien berhasil dihapus!');
    }
}
