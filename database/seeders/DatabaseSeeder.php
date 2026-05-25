<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::updateOrCreate(
            ['email' => 'admin@finance.com'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        // Kasir user
        User::updateOrCreate(
            ['email' => 'kasir@finance.com'],
            [
                'name'     => 'Kasir',
                'password' => Hash::make('password'),
                'role'     => 'kasir',
            ]
        );

        // Kategori Pemasukan
        $incomeCategories = [
            ['name' => 'Penjualan Produk',    'color' => '#10b981'],
            ['name' => 'Jasa / Service',       'color' => '#06b6d4'],
            ['name' => 'Bunga Bank',           'color' => '#8b5cf6'],
            ['name' => 'Investasi',            'color' => '#f59e0b'],
            ['name' => 'Donasi / Hibah',       'color' => '#ec4899'],
            ['name' => 'Lain-lain',            'color' => '#6b7280'],
        ];
        foreach ($incomeCategories as $cat) {
            Category::updateOrCreate(
                ['name' => $cat['name'], 'type' => 'income'],
                ['color' => $cat['color'], 'is_active' => true]
            );
        }

        // Kategori Pengeluaran
        $expenseCategories = [
            ['name' => 'Bahan Baku',          'color' => '#ef4444'],
            ['name' => 'Gaji Karyawan',        'color' => '#f97316'],
            ['name' => 'Sewa Tempat',          'color' => '#eab308'],
            ['name' => 'Listrik & Air',        'color' => '#84cc16'],
            ['name' => 'Marketing & Promosi',  'color' => '#14b8a6'],
            ['name' => 'Transportasi',         'color' => '#3b82f6'],
            ['name' => 'Peralatan & Mesin',    'color' => '#a855f7'],
            ['name' => 'Operasional Lainnya',  'color' => '#6b7280'],
        ];
        foreach ($expenseCategories as $cat) {
            Category::updateOrCreate(
                ['name' => $cat['name'], 'type' => 'expense'],
                ['color' => $cat['color'], 'is_active' => true]
            );
        }

        // Sample clients
        $clients = [
            ['name' => 'PT. Maju Bersama',    'email' => 'info@majubersama.com',   'phone' => '021-5551234', 'company' => 'PT. Maju Bersama',   'city' => 'Jakarta'],
            ['name' => 'CV. Sukses Mandiri',   'email' => 'admin@suksesmandiri.co', 'phone' => '022-5552345', 'company' => 'CV. Sukses Mandiri',  'city' => 'Bandung'],
            ['name' => 'UD. Karya Agung',      'email' => 'karyaagung@gmail.com',  'phone' => '031-5553456', 'company' => 'UD. Karya Agung',     'city' => 'Surabaya'],
            ['name' => 'Toko Sumber Rejeki',   'email' => 'sumberrejeki@gmail.com','phone' => '0274-554567', 'company' => 'Toko Sumber Rejeki',  'city' => 'Yogyakarta'],
        ];

        foreach ($clients as $client) {
            Client::updateOrCreate(['email' => $client['email']], $client);
        }
    }
}
