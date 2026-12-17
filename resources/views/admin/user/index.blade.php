@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="{ openAddModal: false, openEditModal: false, editUser: {} }">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl md:text-2xl font-black text-arkab-purple tracking-tight">Akun & Role User</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola kredensial login, peran (role), dan hak akses pengguna sistem.</p>
        </div>
        <button @click="openAddModal = true" class="px-4 py-2.5 bg-arkab-purple text-white text-xs font-bold rounded-xl shadow-lg hover:bg-purple-900 transition flex items-center gap-2">
            <span>+</span> Tambah Akun Baru
        </button>
    </div>

    <!-- Alert Success / Error -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold rounded-xl">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold rounded-xl">
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold rounded-xl space-y-1">
            <p class="font-bold">Terjadi Kesalahan Validation:</p>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Filter & Tabel -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        
        <!-- Filter Bar -->
        <div class="p-4 bg-slate-50 border-b border-slate-100">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, username, email..." class="text-xs p-2.5 rounded-xl border border-slate-200 w-full sm:w-64 focus:ring-arkab-purple focus:border-arkab-purple">
                
                <select name="role" class="text-xs p-2.5 rounded-xl border border-slate-200 focus:ring-arkab-purple">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="pelatih" {{ request('role') == 'pelatih' ? 'selected' : '' }}>Pelatih (Coach)</option>
                    <option value="atlet" {{ request('role') == 'atlet' ? 'selected' : '' }}>Atlet</option>
                </select>

                <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded-xl text-xs font-bold hover:bg-slate-900">
                    Filter
                </button>
            </form>
        </div>

        <!-- Tabel User -->
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="p-3.5">Nama User</th>
                        <th class="p-3.5">Username</th>
                        <th class="p-3.5">Email</th>
                        <th class="p-3.5">Role</th>
                        <th class="p-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50/50">
                            <td class="p-3.5 font-bold text-slate-800">{{ $user->name }}</td>
                            <td class="p-3.5 text-slate-600 font-mono text-[11px]">@ {{ $user->username ?? '-' }}</td>
                            <td class="p-3.5 text-slate-600">{{ $user->email }}</td>
                            <td class="p-3.5">
                                <span class="px-2.5 py-1 text-[10px] font-bold rounded-lg {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : ($user->role === 'pelatih' ? 'bg-amber-100 text-amber-700' : 'bg-sky-100 text-sky-700') }}">
                                    {{ strtoupper($user->role) }}
                                </span>
                            </td>
                            <td class="p-3.5 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button @click="editUser = {{ json_encode($user) }}; openEditModal = true" class="px-2.5 py-1 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg font-bold text-[11px] transition">
                                        Edit / Reset
                                    </button>
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg font-bold text-[11px] transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-slate-400 italic">Tidak ada data pengguna ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Modal Tambah Akun -->
    <div x-show="openAddModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-cloak>
        <div class="bg-white w-full max-w-md rounded-2xl p-6 space-y-4">
            <h3 class="font-bold text-slate-800 text-base">Tambah Akun Pengguna</h3>
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="font-bold text-slate-700">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full mt-1 p-2.5 rounded-xl border border-slate-200 focus:ring-arkab-purple" placeholder="Masukkan nama lengkap">
                </div>
                <div>
                    <label class="font-bold text-slate-700">Username</label>
                    <input type="text" name="username" required class="w-full mt-1 p-2.5 rounded-xl border border-slate-200 focus:ring-arkab-purple" placeholder="misal: faeyza_atlet">
                </div>
                <div>
                    <label class="font-bold text-slate-700">Email Login</label>
                    <input type="email" name="email" required class="w-full mt-1 p-2.5 rounded-xl border border-slate-200 focus:ring-arkab-purple" placeholder="misal: eyza@gmail.com">
                </div>
                <div>
                    <label class="font-bold text-slate-700">Role Pengguna</label>
                    <select name="role" required class="w-full mt-1 p-2.5 rounded-xl border border-slate-200 focus:ring-arkab-purple">
                        <option value="atlet">Atlet</option>
                        <option value="pelatih">Pelatih (Coach)</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <div>
                    <label class="font-bold text-slate-700">Password</label>
                    <input type="password" name="password" required class="w-full mt-1 p-2.5 rounded-xl border border-slate-200 focus:ring-arkab-purple" placeholder="Minimal 8 karakter">
                </div>

                <div class="pt-3 flex justify-end gap-2">
                    <button type="button" @click="openAddModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl font-bold">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-arkab-purple text-white rounded-xl font-bold">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Akun -->
    <div x-show="openEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-cloak>
        <div class="bg-white w-full max-w-md rounded-2xl p-6 space-y-4">
            <h3 class="font-bold text-slate-800 text-base">Edit Akun Pengguna</h3>
            <form :action="'{{ url('admin/users') }}/' + editUser.id" method="POST" class="space-y-3 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="font-bold text-slate-700">Nama Lengkap</label>
                    <input type="text" name="name" x-model="editUser.name" required class="w-full mt-1 p-2.5 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="font-bold text-slate-700">Username</label>
                    <input type="text" name="username" x-model="editUser.username" required class="w-full mt-1 p-2.5 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="font-bold text-slate-700">Email Login</label>
                    <input type="email" name="email" x-model="editUser.email" required class="w-full mt-1 p-2.5 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="font-bold text-slate-700">Role Pengguna</label>
                    <select name="role" x-model="editUser.role" required class="w-full mt-1 p-2.5 rounded-xl border border-slate-200">
                        <option value="atlet">Atlet</option>
                        <option value="pelatih">Pelatih (Coach)</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <div>
                    <label class="font-bold text-slate-700">Password Baru <span class="text-slate-400 font-normal">(Kosongkan jika tidak diganti)</span></label>
                    <input type="password" name="password" placeholder="Masukkan password baru..." class="w-full mt-1 p-2.5 rounded-xl border border-slate-200">
                </div>

                <div class="pt-3 flex justify-end gap-2">
                    <button type="button" @click="openEditModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl font-bold">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-arkab-purple text-white rounded-xl font-bold">Update Akun</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection