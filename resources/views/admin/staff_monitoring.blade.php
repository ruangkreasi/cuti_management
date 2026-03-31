@extends('layouts.app')

@section('content')

<!-- Header -->
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Monitoring & Data Karyawan</h2>
        <p class="text-sm text-slate-500 mt-1">Monitor saldo cuti dan histori pengajuan seluruh anggota tim (Staff & Admin).</p>
    </div>
    <div class="mt-4 sm:mt-0 flex gap-2" x-data="{ showAddModal: false }">
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-semibold bg-blue-100 text-blue-700 border border-blue-200 shadow-sm">
            <i class="fa-solid fa-users"></i> {{ $staffList->count() }} Orang Terdaftar
        </span>
        <button @click="showAddModal = true" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition-colors shadow-sm">
            <i class="fa-solid fa-user-plus"></i> Tambah Staff
        </button>

        <!-- Modal Tambah Staff -->
        <div x-show="showAddModal" class="fixed inset-0 z-[60] overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div x-show="showAddModal" x-transition class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showAddModal = false"></div>
                <div x-show="showAddModal" x-transition class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg border border-slate-200 z-[70]">
                    <div class="bg-indigo-600 px-6 py-4 rounded-t-2xl flex justify-between items-center">
                        <h3 class="text-lg font-bold text-white flex items-center">
                            <i class="fa-solid fa-user-plus mr-2"></i> Tambah Staff Baru
                        </h3>
                        <button @click="showAddModal = false" class="text-indigo-200 hover:text-white"><i class="fa-solid fa-xmark text-xl"></i></button>
                    </div>
                    <form action="/staff/create" method="POST" class="p-6 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">NIK <span class="text-rose-500">*</span></label>
                            <input type="text" name="nik" required value="{{ old('nik') }}" placeholder="Masukkan NIK karyawan" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('nik') border-rose-500 @enderror">
                            @error('nik') <p class="text-[10px] text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" required value="{{ old('name') }}" placeholder="Masukkan nama lengkap" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('name') border-rose-500 @enderror">
                            @error('name') <p class="text-[10px] text-rose-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Email</label>
                            <input type="email" name="email" placeholder="Masukkan email (opsional)" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Departemen</label>
                            <input type="text" name="department" placeholder="Contoh: IT Support" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="col-span-1">
                                <label class="block text-sm font-bold text-slate-700 mb-1">No. WhatsApp <span class="text-rose-500">*</span></label>
                                <input type="text" name="phone_number" required value="{{ old('phone_number') }}" placeholder="628..." class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 @error('phone_number') border-rose-500 @enderror">
                                @error('phone_number') <p class="text-[10px] text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="col-span-1">
                                <label class="block text-sm font-bold text-slate-700 mb-1">Inisial <span class="text-rose-500">*</span></label>
                                <input type="text" name="initial_code" required value="{{ old('initial_code') }}" placeholder="Contoh: A" maxlength="5" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 uppercase @error('initial_code') border-rose-500 @enderror">
                                @error('initial_code') <p class="text-[10px] text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Role <span class="text-rose-500">*</span></label>
                            <select name="role" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
                                <option value="user" selected>Staff (User)</option>
                                <option value="admin">Administrator</option>
                            </select>
                        </div>
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-[10px] text-amber-800">
                            <i class="fa-solid fa-info-circle mr-1"></i>
                            <strong>Inisial</strong> digunakan untuk pengisian jadwal cepat. Password default: <strong>1234</strong>.
                        </div>
                        <div class="flex justify-end gap-3 pt-2">
                            <button type="button" @click="showAddModal = false" class="px-5 py-2.5 bg-white border border-slate-300 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50">Batal</button>
                            <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-bold hover:bg-indigo-700 shadow-sm"><i class="fa-solid fa-plus mr-1"></i>Tambah Staff</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4 flex items-center shadow-sm">
    <i class="fa-solid fa-circle-check mr-3 text-green-500"></i>
    <span class="font-medium text-sm">{{ session('success') }}</span>
</div>
@endif
@if(session('error'))
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 flex items-center shadow-sm">
    <i class="fa-solid fa-circle-xmark mr-3 text-red-500"></i>
    <span class="font-medium text-sm">{{ session('error') }}</span>
</div>
@endif
@if($errors->any())
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 shadow-sm">
    <p class="font-medium text-sm mb-1"><i class="fa-solid fa-circle-exclamation mr-1"></i>Terdapat kesalahan:</p>
    <ul class="list-disc list-inside text-sm">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- Summary Cards -->
@php
    $totalStaff = $staffList->count();
    $totalRemaining = $staffList->sum(fn($s) => $s->balance->remaining ?? 12);
    $totalUsed = $staffList->sum(fn($s) => $s->balance->used_leave ?? 0);
    $staffLowLeave = $staffList->filter(fn($s) => ($s->balance->remaining ?? 12) <= 2)->count();
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center hover:shadow-md transition-shadow">
        <div class="p-3 rounded-full bg-blue-50 text-blue-600 mr-4">
            <i class="fa-solid fa-users text-xl"></i>
        </div>
        <div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Staff</p>
            <p class="text-2xl font-bold text-gray-800">{{ $totalStaff }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center hover:shadow-md transition-shadow">
        <div class="p-3 rounded-full bg-green-50 text-green-600 mr-4">
            <i class="fa-solid fa-calendar-check text-xl"></i>
        </div>
        <div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Sisa Cuti</p>
            <p class="text-2xl font-bold text-gray-800">{{ $totalRemaining }} <span class="text-sm font-medium text-gray-400">Hari</span></p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center hover:shadow-md transition-shadow">
        <div class="p-3 rounded-full bg-red-50 text-red-500 mr-4">
            <i class="fa-solid fa-calendar-minus text-xl"></i>
        </div>
        <div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Cuti Terpakai</p>
            <p class="text-2xl font-bold text-gray-800">{{ $totalUsed }} <span class="text-sm font-medium text-gray-400">Hari</span></p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center hover:shadow-md transition-shadow">
        <div class="p-3 rounded-full bg-amber-50 text-amber-500 mr-4">
            <i class="fa-solid fa-triangle-exclamation text-xl"></i>
        </div>
        <div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Sisa Cuti Menipis</p>
            <p class="text-2xl font-bold text-gray-800">{{ $staffLowLeave }} <span class="text-sm font-medium text-gray-400">Staff</span></p>
        </div>
    </div>
</div>

<!-- Search -->
<div class="mb-4" x-data="{ search: '' }">
    <div class="relative">
        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
        <input type="text" x-model="search" id="staff-search" placeholder="Cari berdasarkan Nama atau NIK..." 
               class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors shadow-sm bg-white">
    </div>
</div>

<!-- Staff Table -->
<div class="bg-white border text-sm border-gray-200 rounded-2xl shadow-sm overflow-hidden mb-8">
    <div class="overflow-x-auto">
        <table class="w-full whitespace-nowrap">
            <thead class="bg-slate-50/80 text-slate-500 text-xs uppercase tracking-wider text-left border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 font-bold">Staff</th>
                    <th class="px-6 py-4 font-bold text-center">Inisial</th>
                    <th class="px-6 py-4 font-bold">Departemen</th>
                    <th class="px-6 py-4 font-bold text-center">Total Cuti</th>
                    <th class="px-6 py-4 font-bold text-center">Terpakai</th>
                    <th class="px-6 py-4 font-bold text-center">Sisa</th>
                    <th class="px-6 py-4 font-bold text-center">Pengajuan</th>
                    <th class="px-6 py-4 font-bold text-center">Hangus Pada</th>
                    <th class="px-6 py-4 font-bold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($staffList as $staff)
                <tr class="hover:bg-slate-50/70 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center mr-3 text-slate-400 font-bold border border-slate-200">
                                {{ strtoupper(substr($staff->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-sm font-bold text-slate-800">{{ $staff->name }}</div>
                                <div class="text-[10px] flex items-center gap-1">
                                    <span class="text-slate-400 font-mono">{{ $staff->nik }}</span>
                                    <span class="text-slate-300">•</span>
                                    @if($staff->role === 'admin')
                                    <span class="text-blue-600 font-bold bg-blue-50 px-1.5 py-0.5 rounded border border-blue-100 uppercase tracking-tighter shadow-sm">Admin</span>
                                    @else
                                    <span class="text-slate-500 bg-slate-50 px-1.5 py-0.5 rounded border border-slate-100 uppercase tracking-tighter">Staff</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-2 py-1 bg-indigo-50 text-indigo-700 rounded-lg font-bold text-xs border border-indigo-100 shadow-sm uppercase">{{ $staff->initial_code ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $staff->department ?? '-' }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="font-bold text-slate-700">{{ $staff->balance->total_leave ?? $defaultLeave }}</span>
                        <span class="text-xs text-slate-400">Hari</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ ($staff->balance->used_leave ?? 0) > 0 ? 'bg-red-50 text-red-700 border border-red-100' : 'bg-slate-50 text-slate-500 border border-slate-100' }}">
                            {{ $staff->balance->used_leave ?? 0 }} Hari
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @php $remaining = $staff->balance->remaining ?? $defaultLeave; @endphp
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $remaining <= 2 ? 'bg-red-100 text-red-700 border border-red-200 animate-pulse' : ($remaining <= 5 ? 'bg-amber-50 text-amber-700 border border-amber-100' : 'bg-green-50 text-green-700 border border-green-100') }}">
                            @if($remaining <= 2)<i class="fa-solid fa-triangle-exclamation mr-1"></i>@endif
                            {{ $remaining }} Hari
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-1.5">
                            @if(($staff->leave_stats->pending_count ?? 0) > 0)
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-700" title="Menunggu">
                                <i class="fa-solid fa-clock mr-0.5"></i>{{ $staff->leave_stats->pending_count }}
                            </span>
                            @endif
                            @if(($staff->leave_stats->approved_count ?? 0) > 0)
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-green-100 text-green-700" title="Disetujui">
                                <i class="fa-solid fa-check mr-0.5"></i>{{ $staff->leave_stats->approved_count }}
                            </span>
                            @endif
                            @if(($staff->leave_stats->rejected_count ?? 0) > 0)
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-700" title="Ditolak">
                                <i class="fa-solid fa-xmark mr-0.5"></i>{{ $staff->leave_stats->rejected_count }}
                            </span>
                            @endif
                            @if(($staff->leave_stats->total_requests ?? 0) == 0)
                            <span class="text-xs text-slate-400">-</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center text-xs text-slate-500">
                        @php
                            $resetM = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'];
                            $resetLabel = $resetDay . ' ' . ($resetM[(int)$resetMonth] ?? 'Mar');
                        @endphp
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-1.5">
                            <a href="/staff/{{ $staff->id }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-indigo-50 text-indigo-600 text-xs font-semibold rounded-lg hover:bg-indigo-100 transition-colors border border-indigo-200" title="Lihat Detail">
                                <i class="fa-solid fa-eye"></i> Detail
                            </a>
                            <form action="/staff/{{ $staff->id }}/reset-password" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin MERESET password akun {{ $staff->name }}?\n\nPassword akan direset ke default: 1234')">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-amber-50 text-amber-600 text-xs font-semibold rounded-lg hover:bg-amber-100 transition-colors border border-amber-200" title="Reset Password ke 1234">
                                    <i class="fa-solid fa-key"></i> Reset
                                </button>
                            </form>
                            <form action="/staff/{{ $staff->id }}/delete" method="POST" class="inline" onsubmit="return confirm('⚠️ PERINGATAN: Menghapus staff akan menghapus seluruh data riwayat cuti dan saldo cutinya secara permanen!\n\nApakah Anda yakin ingin menghapus akun {{ $staff->name }}?')">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 text-rose-600 text-xs font-semibold rounded-lg hover:bg-rose-500 hover:text-white transition-colors border border-rose-200" title="Hapus Akun Permanen">
                                    <i class="fa-solid fa-trash-can"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-6 py-8 text-center text-gray-500">Belum ada staff yang terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
