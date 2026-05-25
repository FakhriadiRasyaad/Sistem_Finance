@extends('layouts.app')

@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')

@push('styles')
<style>
/* ===== SQL EDITOR ===== */
.sql-editor-wrapper {
    background: #0d1117;
    border-radius: var(--radius);
    overflow: hidden;
    border: 1px solid #30363d;
    box-shadow: 0 8px 32px rgba(0,0,0,.3);
}

.sql-editor-topbar {
    background: #161b22;
    padding: 10px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #30363d;
}

.sql-editor-dots {
    display: flex;
    gap: 7px;
}
.sql-dot {
    width: 12px; height: 12px;
    border-radius: 50%;
}
.sql-dot-red    { background: #ff5f57; }
.sql-dot-yellow { background: #febc2e; }
.sql-dot-green  { background: #28c840; }

.sql-editor-label {
    color: #8b949e;
    font-size: 12px;
    font-family: 'JetBrains Mono', 'Fira Code', 'Courier New', monospace;
    display: flex;
    align-items: center;
    gap: 6px;
}

.sql-editor-label svg { opacity: .6; }

.sql-line-numbers {
    background: #0d1117;
    color: #3d444d;
    font-family: 'JetBrains Mono', 'Fira Code', 'Courier New', monospace;
    font-size: 13px;
    line-height: 1.7;
    padding: 16px 12px;
    text-align: right;
    user-select: none;
    min-width: 48px;
    border-right: 1px solid #1e2530;
}

.sql-editor-body {
    display: flex;
}

.sql-textarea {
    flex: 1;
    background: #0d1117;
    color: #e6edf3;
    border: none;
    outline: none;
    font-family: 'JetBrains Mono', 'Fira Code', 'Courier New', monospace;
    font-size: 13.5px;
    line-height: 1.7;
    padding: 16px;
    resize: none;
    min-height: 160px;
    tab-size: 2;
    caret-color: #58a6ff;
    letter-spacing: 0.3px;
}

.sql-textarea::placeholder {
    color: #3d444d;
}

.sql-textarea:focus { outline: none; }

/* Syntax highlight colors */
.kw  { color: #ff7b72; }   /* keywords */
.fn  { color: #79c0ff; }   /* functions */
.str { color: #a5d6ff; }   /* strings */
.col { color: #ffa657; }   /* columns */

.sql-actions {
    background: #161b22;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-top: 1px solid #30363d;
    gap: 12px;
    flex-wrap: wrap;
}

.sql-hints {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.sql-hint-chip {
    background: rgba(88,166,255,.1);
    border: 1px solid rgba(88,166,255,.2);
    color: #58a6ff;
    font-size: 11px;
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    padding: 4px 10px;
    border-radius: 20px;
    cursor: pointer;
    transition: all .2s;
    white-space: nowrap;
}
.sql-hint-chip:hover {
    background: rgba(88,166,255,.2);
    border-color: rgba(88,166,255,.4);
}

.btn-run {
    background: linear-gradient(135deg, #238636, #1a7f37);
    color: white;
    border: none;
    padding: 9px 20px;
    border-radius: var(--radius-sm);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    transition: all .2s;
    font-family: inherit;
    box-shadow: 0 2px 8px rgba(35,134,54,.3);
    white-space: nowrap;
}
.btn-run:hover {
    background: linear-gradient(135deg, #2ea043, #238636);
    transform: translateY(-1px);
    box-shadow: 0 4px 16px rgba(35,134,54,.4);
}
.btn-run:disabled {
    opacity: .5;
    cursor: not-allowed;
    transform: none;
}
.btn-run svg { width: 15px; height: 15px; }

/* Result terminal */
.sql-result {
    background: #0d1117;
    border: 1px solid #30363d;
    border-top: none;
    border-radius: 0 0 var(--radius) var(--radius);
    overflow: hidden;
    display: none;
}
.sql-result.visible { display: block; }

.sql-result-header {
    background: #161b22;
    padding: 8px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #30363d;
}

.sql-result-title {
    color: #8b949e;
    font-size: 11px;
    font-family: monospace;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.sql-result-badge {
    font-size: 11px;
    padding: 2px 8px;
    border-radius: 20px;
    font-weight: 600;
}
.result-ok  { background: rgba(35,134,54,.2); color: #3fb950; border: 1px solid rgba(63,185,80,.3); }
.result-err { background: rgba(248,81,73,.2);  color: #f85149; border: 1px solid rgba(248,81,73,.3); }

.sql-result-body {
    padding: 14px 16px;
    font-family: 'JetBrains Mono', 'Fira Code', 'Courier New', monospace;
    font-size: 13px;
    line-height: 1.6;
    white-space: pre-wrap;
    word-break: break-word;
}
.sql-result-ok  { color: #3fb950; }
.sql-result-err { color: #f85149; }

/* Loading spinner */
.spinner {
    width: 15px; height: 15px;
    border: 2px solid rgba(255,255,255,.3);
    border-top-color: white;
    border-radius: 50%;
    animation: spin .7s linear infinite;
    display: none;
}
.spinner.active { display: block; }
@keyframes spin { to { transform: rotate(360deg); } }

/* User table dark header */
.users-section { margin-top: 28px; }

.user-badge-admin  { background: #ede9fe; color: #6d28d9; }
.user-badge-staff  { background: #fef3c7; color: #b45309; }
.user-badge-user   { background: #dbeafe; color: #1d4ed8; }

/* Inserted row flash */
@keyframes rowFlash {
    0%   { background: rgba(63,185,80,.25); }
    100% { background: transparent; }
}
.row-new { animation: rowFlash 1.5s ease forwards; }

/* Card SQL */
.card-sql {
    background: transparent;
    border: none;
    box-shadow: none;
}

.info-box {
    background: rgba(88,166,255,.07);
    border: 1px solid rgba(88,166,255,.2);
    border-radius: var(--radius-sm);
    padding: 12px 16px;
    margin-bottom: 16px;
    display: flex;
    gap: 10px;
    align-items: flex-start;
    font-size: 13px;
    color: #58a6ff;
}
.info-box svg { flex-shrink: 0; margin-top: 1px; }

.schema-box {
    background: #161b22;
    border: 1px solid #30363d;
    border-radius: var(--radius-sm);
    padding: 14px 16px;
    margin-bottom: 16px;
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    font-size: 12px;
    color: #8b949e;
    line-height: 1.8;
}
.schema-box .schema-kw  { color: #ff7b72; }
.schema-box .schema-col { color: #ffa657; }
.schema-box .schema-str { color: #a5d6ff; }
.schema-box .schema-type{ color: #d2a8ff; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <div class="page-header-title">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:inline;vertical-align:middle;margin-right:8px">
                <circle cx="12" cy="8" r="4"/><path d="M6 20v-2a6 6 0 0 1 12 0v2"/>
            </svg>
            Manajemen User
        </div>
        <div class="page-header-sub">Kelola akun pengguna sistem — buat, lihat, dan hapus user</div>
    </div>
</div>

{{-- ===== FORM TAMBAH USER ===== --}}
<div class="card" style="margin-bottom: 24px; padding: 24px;">
    <div style="margin-bottom: 20px;">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#58a6ff" stroke-width="2">
                <circle cx="12" cy="8" r="4"/><path d="M6 20v-2a6 6 0 0 1 12 0v2"/>
            </svg>
            <span style="font-size:15px;font-weight:700;color:var(--text-primary)">Tambah User Baru</span>
        </div>
        <div style="font-size:13px;color:var(--text-muted);">Isi form berikut untuk membuat akun pengguna baru.</div>
    </div>

    {{-- Alert sukses/error --}}
    @if(session('success'))
        <div style="background:rgba(35,134,54,.15);border:1px solid rgba(63,185,80,.3);color:#3fb950;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:13px;">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="background:rgba(248,81,73,.15);border:1px solid rgba(248,81,73,.3);color:#f85149;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:13px;">
            ❌ {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div style="background:rgba(248,81,73,.15);border:1px solid rgba(248,81,73,.3);color:#f85149;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:13px;">
            ❌ {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

            {{-- Nama --}}
            <div>
                <label style="font-size:13px;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:6px;">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    placeholder="cth: Budi Santoso"
                    required
                    style="width:100%;padding:10px 14px;border:1px solid var(--border);border-radius:8px;font-size:14px;background:var(--bg-input, #fff);color:var(--text-primary);box-sizing:border-box;">
            </div>

            {{-- Email --}}
            <div>
                <label style="font-size:13px;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:6px;">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    placeholder="cth: budi@finance.com"
                    required
                    style="width:100%;padding:10px 14px;border:1px solid var(--border);border-radius:8px;font-size:14px;background:var(--bg-input, #fff);color:var(--text-primary);box-sizing:border-box;">
            </div>

            {{-- Password --}}
            <div>
                <label style="font-size:13px;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:6px;">Password</label>
                <input type="password" name="password"
                    placeholder="Minimal 8 karakter"
                    required
                    style="width:100%;padding:10px 14px;border:1px solid var(--border);border-radius:8px;font-size:14px;background:var(--bg-input, #fff);color:var(--text-primary);box-sizing:border-box;">
            </div>

            {{-- Konfirmasi Password --}}
            <div>
                <label style="font-size:13px;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:6px;">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                    style="width:100%;padding:10px 14px;border:1px solid var(--border);border-radius:8px;font-size:14px;background:var(--bg-input, #fff);color:var(--text-primary);box-sizing:border-box;">
            </div>

            {{-- Role --}}
            <div>
                <label style="font-size:13px;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:6px;">Role</label>
                <select name="role" required
                    style="width:100%;padding:10px 14px;border:1px solid var(--border);border-radius:8px;font-size:14px;background:var(--bg-input, #fff);color:var(--text-primary);box-sizing:border-box;">
                    <option value="kasir"  {{ old('role') === 'kasir'  ? 'selected' : '' }}>👤 Staff</option>
                    <option value="admin"  {{ old('role') === 'admin'  ? 'selected' : '' }}>👑 Admin</option>
                </select>
            </div>

            {{-- Submit --}}
            <div style="display:flex;align-items:flex-end;">
                <button type="submit"
                    style="width:100%;padding:10px 20px;background:linear-gradient(135deg,#238636,#1a7f37);color:white;border:none;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;">
                    ➕ Buat Akun
                </button>
            </div>

        </div>
    </form>
</div>

{{-- ===== USER LIST TABLE ===== --}}
<div class="users-section">
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Daftar User</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;" id="userCount">
                    Total: <strong>{{ $users->count() }}</strong> user terdaftar
                </div>
            </div>
            <button class="btn btn-outline btn-sm" onclick="location.reload()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
                </svg>
                Refresh
            </button>
        </div>

        <div class="table-container">
            <table class="table" id="usersTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Dibuat</th>
                        <th style="text-align:right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                    @forelse($users as $i => $user)
                    <tr id="user-row-{{ $user->id }}">
                        <td style="color:var(--text-muted);font-size:12px;">{{ $i + 1 }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--primary-dark));display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:13px;flex-shrink:0;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600;">{{ $user->name }}</div>
                                    @if($user->id === auth()->id())
                                        <div style="font-size:11px;color:var(--success);">● Anda</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td style="color:var(--text-secondary);">{{ $user->email }}</td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="badge badge-primary user-badge-admin">👑 Admin</span>
                            @elseif($user->role === 'staff')
                                <span class="badge badge-warning user-badge-staff">🔧 Staff</span>
                            @else
                                <span class="badge badge-info user-badge-user">👤 User</span>
                            @endif
                        </td>
                        <td style="color:var(--text-muted);font-size:13px;">
                            {{ $user->created_at->format('d M Y') }}
                        </td>
                        <td style="text-align:right;">
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('users.destroy', $user) }}"
                                  onsubmit="return confirm('Hapus user {{ addslashes($user->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Hapus">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/>
                                    </svg>
                                </button>
                            </form>
                            @else
                            <span style="font-size:12px;color:var(--text-muted);">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="6">
                            <div class="empty-state">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <circle cx="12" cy="8" r="4"/><path d="M6 20v-2a6 6 0 0 1 12 0v2"/>
                                </svg>
                                <h3>Belum ada user</h3>
                                <p>Gunakan SQL Editor di atas untuk membuat user baru.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

// ===== Line numbers =====
const editor = document.getElementById('sqlEditor');
const lineNumbers = document.getElementById('lineNumbers');

function updateLineNumbers() {
    const lines = editor.value.split('\n').length;
    lineNumbers.innerHTML = Array.from({length: lines}, (_, i) => i + 1).join('<br>');
}

editor.addEventListener('input', updateLineNumbers);
editor.addEventListener('scroll', () => {
    lineNumbers.scrollTop = editor.scrollTop;
});
updateLineNumbers();

// Tab key in editor
editor.addEventListener('keydown', (e) => {
    if (e.key === 'Tab') {
        e.preventDefault();
        const start = editor.selectionStart;
        const end   = editor.selectionEnd;
        editor.value = editor.value.substring(0, start) + '  ' + editor.value.substring(end);
        editor.selectionStart = editor.selectionEnd = start + 2;
        updateLineNumbers();
    }
    if (e.ctrlKey && e.key === 'Enter') {
        runSql();
    }
});

// ===== Templates =====
function fillTemplate(role) {
    const templates = {
        user: "INSERT INTO `users` (`name`, `email`, `role`, `password`)\nVALUES ('Nama User', 'user@contoh.com', 'user', 'password123');",
        admin: "INSERT INTO `users` (`name`, `email`, `role`, `password`)\nVALUES ('Nama Admin', 'admin@contoh.com', 'admin', 'AdminPass@123');",
        staff: "INSERT INTO `users` (`name`, `email`, `role`, `password`)\nVALUES ('Nama Staff', 'staff@contoh.com', 'staff', 'StaffPass@123');",
    };
    editor.value = templates[role];
    updateLineNumbers();
    editor.focus();
}

function clearEditor() {
    editor.value = '';
    updateLineNumbers();
    hideResult();
    editor.focus();
}

// ===== Show / hide result =====
function showResult(success, message, executionTime = null) {
    const result  = document.getElementById('sqlResult');
    const badge   = document.getElementById('resultBadge');
    const body    = document.getElementById('resultBody');

    result.classList.add('visible');
    result.classList.remove('sql-result-hidden');

    if (success) {
        badge.className  = 'sql-result-badge result-ok';
        badge.textContent = executionTime ? `✓ OK  ${executionTime}` : '✓ OK';
        body.className   = 'sql-result-body sql-result-ok';
    } else {
        badge.className  = 'sql-result-badge result-err';
        badge.textContent = '✗ ERROR';
        body.className   = 'sql-result-body sql-result-err';
    }
    body.textContent = message;
}

function hideResult() {
    document.getElementById('sqlResult').classList.remove('visible');
}

// ===== Add row to table dynamically =====
function addUserRow(user) {
    const tbody = document.getElementById('usersTableBody');

    // Remove empty state row if exists
    const emptyRow = document.getElementById('emptyRow');
    if (emptyRow) emptyRow.remove();

    const roleLabels = {
        admin: '<span class="badge badge-primary user-badge-admin">👑 Admin</span>',
        staff: '<span class="badge badge-warning user-badge-staff">🔧 Staff</span>',
        user:  '<span class="badge badge-info user-badge-user">👤 User</span>',
    };

    const rowCount = tbody.querySelectorAll('tr').length + 1;
    const tr = document.createElement('tr');
    tr.id = `user-row-${user.id}`;
    tr.className = 'row-new';
    tr.innerHTML = `
        <td style="color:var(--text-muted);font-size:12px;">${rowCount}</td>
        <td>
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--primary-dark));display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:13px;flex-shrink:0;">
                    ${user.name.charAt(0).toUpperCase()}
                </div>
                <div style="font-weight:600;">${user.name}</div>
            </div>
        </td>
        <td style="color:var(--text-secondary);">${user.email}</td>
        <td>${roleLabels[user.role] || user.role}</td>
        <td style="color:var(--text-muted);font-size:13px;">${user.created_at}</td>
        <td style="text-align:right;">
            <button onclick="deleteUserDynamic(${user.id}, '${user.name}', this)"
                    class="btn btn-danger btn-sm btn-icon" title="Hapus">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/>
                </svg>
            </button>
        </td>
    `;
    tbody.insertBefore(tr, tbody.firstChild);

    // Update count
    const allRows = tbody.querySelectorAll('tr[id^="user-row-"]').length;
    document.getElementById('userCount').innerHTML = `Total: <strong>${allRows}</strong> user terdaftar`;
}

// ===== Run SQL =====
async function runSql() {
    const sql = editor.value.trim();
    if (!sql) {
        showResult(false, '❌ Query kosong! Tulis perintah INSERT terlebih dahulu.');
        return;
    }

    // UI loading state
    const runBtn = document.getElementById('runBtn');
    const spinner = document.getElementById('spinner');
    const runIcon = document.getElementById('runIcon');

    runBtn.disabled = true;
    spinner.classList.add('active');
    runIcon.style.display = 'none';
    hideResult();

    const start = performance.now();

    try {
        const resp = await fetch('{{ route("users.sql") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ sql }),
        });

        const data = await resp.json();
        const elapsed = Math.round(performance.now() - start);
        const execTime = `${elapsed}ms`;

        if (data.success) {
            showResult(true, data.message, execTime);
            if (data.user) {
                addUserRow(data.user);
            }
            // Clear editor after success
            setTimeout(() => {
                editor.value = '';
                updateLineNumbers();
            }, 1200);
        } else {
            showResult(false, data.message);
        }

    } catch (err) {
        showResult(false, '❌ Koneksi gagal: ' + err.message);
    } finally {
        runBtn.disabled = false;
        spinner.classList.remove('active');
        runIcon.style.display = '';
    }
}

// ===== Delete user via AJAX =====
async function deleteUserDynamic(id, name, btn) {
    if (!confirm(`Hapus user "${name}"?`)) return;

    try {
        const resp = await fetch(`/users/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-HTTP-Method-Override': 'DELETE',
                'Accept': 'application/json',
            },
        });

        const row = document.getElementById(`user-row-${id}`);
        if (row) {
            row.style.opacity = '0';
            row.style.transition = 'opacity .3s';
            setTimeout(() => row.remove(), 300);
        }
    } catch (e) {
        alert('Gagal menghapus user.');
    }
}
</script>
@endpush
