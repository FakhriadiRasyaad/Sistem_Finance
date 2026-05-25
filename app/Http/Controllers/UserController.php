<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * Tampilkan halaman manajemen user.
     */
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('users.index', compact('users'));
    }

    /**
     * Simpan user baru via form biasa.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role'     => ['required', 'in:admin,user,staff'],
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect()->route('users.index')
            ->with('success', "Akun '{$request->name}' berhasil dibuat!");
    }

    /**
     * Hapus user.
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun yang sedang aktif!');
        }
        $name = $user->name;
        $user->delete();
        return redirect()->route('users.index')
            ->with('success', "Akun '{$name}' berhasil dihapus.");
    }

    /**
     * Eksekusi SQL INSERT dari SQL Editor.
     * Hanya mengizinkan INSERT INTO users untuk keamanan.
     */
    public function executeSql(Request $request)
    {
        $request->validate(['sql' => ['required', 'string']]);

        $sql      = trim($request->sql);
        $upperSql = strtoupper(preg_replace('/\s+/', ' ', $sql));

        // Hanya izinkan INSERT INTO users
        if (
            !str_starts_with($upperSql, 'INSERT INTO USERS') &&
            !str_starts_with($upperSql, 'INSERT INTO `USERS`')
        ) {
            return response()->json([
                'success' => false,
                'message' => "\u26d4 Hanya perintah INSERT INTO users yang diizinkan di SQL Editor ini.",
            ]);
        }

        // Blokir keyword berbahaya
        foreach (['DROP', 'DELETE', 'UPDATE', 'TRUNCATE', 'ALTER', 'EXEC', '--', '/*'] as $kw) {
            if (str_contains($upperSql, $kw)) {
                return response()->json([
                    'success' => false,
                    'message' => "\u26d4 Perintah '{$kw}' tidak diizinkan!",
                ]);
            }
        }

        try {
            $parsed = $this->parseInsertSql($sql);

            if (!$parsed) {
                return response()->json([
                    'success' => false,
                    'message' => "\u274c Format SQL tidak valid.\n\nGunakan format:\nINSERT INTO \`users\` (\`name\`, \`email\`, \`role\`, \`password\`)\nVALUES ('Nama', 'email@contoh.com', 'user', 'password123');",
                ]);
            }

            if (empty($parsed['email']) || empty($parsed['name']) || empty($parsed['password'])) {
                return response()->json([
                    'success' => false,
                    'message' => "\u274c Field name, email, dan password wajib diisi!",
                ]);
            }

            if (User::where('email', $parsed['email'])->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => "\u274c Email '{$parsed['email']}' sudah terdaftar!",
                ]);
            }

            $role = $parsed['role'] ?? 'user';
            if (!in_array($role, ['admin', 'user', 'staff'])) {
                return response()->json([
                    'success' => false,
                    'message' => "\u274c Role '{$role}' tidak valid. Gunakan: admin, user, atau staff.",
                ]);
            }

            $user = User::create([
                'name'     => $parsed['name'],
                'email'    => $parsed['email'],
                'password' => Hash::make($parsed['password']),
                'role'     => $role,
            ]);

            return response()->json([
                'success' => true,
                'message' => "\u2705 Query berhasil dieksekusi!\n\ud83d\udc64 User '{$user->name}' ({$user->email}) berhasil dibuat.\nRole: {$user->role} | 1 row inserted.",
                'user'    => [
                    'id'         => $user->id,
                    'name'       => $user->name,
                    'email'      => $user->email,
                    'role'       => $user->role,
                    'created_at' => $user->created_at->format('d M Y'),
                ],
                'rows_affected' => 1,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "\u274c Error: " . $e->getMessage(),
            ]);
        }
    }

    /**
     * Parse pernyataan INSERT INTO users SQL.
     */
    private function parseInsertSql(string $sql): ?array
    {
        $sql     = rtrim(trim($sql), ';');
        $pattern = '/INSERT\s+INTO\s+`?users`?\s*\(([^)]+)\)\s*VALUES\s*\((.+)\)\s*$/is';

        if (!preg_match($pattern, $sql, $matches)) {
            return null;
        }

        $columns = array_map(
            fn($c) => trim($c, '`\'" '),
            array_map('trim', explode(',', $matches[1]))
        );
        $values = $this->parseValues($matches[2]);

        if (count($columns) !== count($values)) {
            return null;
        }

        $result = [];
        foreach ($columns as $i => $col) {
            $result[strtolower($col)] = $values[$i];
        }
        return $result;
    }

    /**
     * Parse nilai SQL dengan menghormati string yang dikuotasi.
     */
    private function parseValues(string $str): array
    {
        $values    = [];
        $current   = '';
        $inQuote   = false;
        $quoteChar = '';

        for ($i = 0; $i < strlen($str); $i++) {
            $char = $str[$i];
            if (!$inQuote && ($char === "'" || $char === '"')) {
                $inQuote   = true;
                $quoteChar = $char;
            } elseif ($inQuote && $char === $quoteChar && ($i === 0 || $str[$i - 1] !== '\\')) {
                $inQuote  = false;
                $values[] = $current;
                $current  = '';
                if (isset($str[$i + 1]) && $str[$i + 1] === ',') {
                    $i++;
                }
            } elseif ($inQuote) {
                $current .= $char;
            }
        }
        return $values;
    }
}
