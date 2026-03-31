@extends('layouts.app')

@section('content')

<!-- Header -->
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center">
    <div class="flex items-center gap-4">
        <a href="/staff" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white border border-gray-200 text-gray-500 hover:text-indigo-600 hover:border-indigo-300 transition-colors shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Detail Karyawan</h2>
            <p class="text-sm text-slate-500 mt-1">Informasi lengkap dan riwayat cuti anggota tim.</p>
        </div>
    </div>
</div>

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4 flex items-center shadow-sm animate-in fade-in slide-in-from-top-2 duration-300">
    <i class="fa-solid fa-circle-check mr-3 text-green-500"></i>
    <span class="font-medium text-sm">{{ session('success') }}</span>
</div>
@endif

<!-- Profile Card -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6" x-data="{ showEditModal: false }">
    <div class="flex flex-col lg:flex-row items-start lg:items-center gap-6">
        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-blue-600 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-blue-500/30 shrink-0 uppercase">
            {{ strtoupper(substr($staff->name, 0, 1)) }}
        </div>
        <div class="flex-1">
            <div class="flex items-center gap-2">
                <h3 class="text-xl font-bold text-slate-800">{{ $staff->name }}</h3>
                @if($staff->role === 'admin')
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-blue-600 text-white shadow-sm ring-1 ring-blue-700/50 uppercase tracking-widest"><i class="fa-solid fa-user-shield mr-1"></i> Admin</span>
                @endif
            </div>
            <div class="flex flex-wrap gap-x-6 gap-y-2 mt-2 text-sm text-slate-500">
                <span><i class="fa-solid fa-id-badge mr-1.5 text-slate-400"></i>NIK: <strong class="text-slate-700">{{ $staff->nik ?? '-' }}</strong></span>
                <span><i class="fa-solid fa-building mr-1.5 text-slate-400"></i>{{ $staff->department ?? '-' }}</span>
                <span><i class="fa-solid fa-envelope mr-1.5 text-slate-400"></i>{{ $staff->email ?? '-' }}</span>
                <span><i class="fa-brands fa-whatsapp mr-1.5 text-emerald-500 font-bold"></i><strong class="text-slate-700">{{ $staff->phone_number ?? '-' }}</strong></span>
                @if($staff->join_date)
                <span><i class="fa-solid fa-calendar-plus mr-1.5 text-slate-400"></i>Bergabung: {{ \Carbon\Carbon::parse($staff->join_date)->translatedFormat('d F Y') }}</span>
                @endif
            </div>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            @if($staff->signature_path)
            <div class="border border-gray-200 rounded-xl p-2 bg-gray-50 bg-white" title="Tanda Tangan Digital">
                <img src="/storage/{{ $staff->signature_path }}" class="max-h-[40px] max-w-[100px] object-contain" alt="TTD" style="mix-blend-mode: multiply;">
            </div>
            @endif
            <button @click="showEditModal = true" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-slate-300 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50 transition-colors shadow-sm">
                <i class="fa-solid fa-user-pen"></i> Edit Profil
            </button>
            <form action="/staff/{{ $staff->id }}/delete" method="POST" class="inline" onsubmit="return confirm('⚠️ PERINGATAN: Menghapus staff akan menghapus seluruh data riwayat cuti dan saldo cutinya secara permanen!\n\nApakah Anda yakin ingin menghapus akun {{ $staff->name }}?')">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-rose-50 text-rose-600 border border-rose-200 rounded-xl text-xs font-bold hover:bg-rose-500 hover:text-white transition-all shadow-sm">
                    <i class="fa-solid fa-trash-can"></i> Hapus Akun
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Edit Staff -->
    <div x-show="showEditModal" class="fixed inset-0 z-[60] overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div x-show="showEditModal" x-transition class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showEditModal = false"></div>
            <div x-show="showEditModal" x-transition class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg border border-slate-200 z-[70] overflow-hidden">
                <div class="bg-indigo-600 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-white flex items-center">
                        <i class="fa-solid fa-user-pen mr-2"></i> Edit Data Staff
                    </h3>
                    <button @click="showEditModal = false" class="text-indigo-200 hover:text-white transition-colors"><i class="fa-solid fa-xmark text-xl"></i></button>
                </div>
                <form action="/staff/{{ $staff->id }}/update" method="POST" class="p-6 space-y-4">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2 sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">NIK <span class="text-rose-500">*</span></label>
                            <input type="text" name="nik" value="{{ $staff->nik }}" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ $staff->name }}" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">Email</label>
                        <input type="email" name="email" value="{{ $staff->email }}" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">Departemen</label>
                        <input type="text" name="department" value="{{ $staff->department }}" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-1">
                            <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">No. WhatsApp <span class="text-rose-500">*</span></label>
                            <input type="text" name="phone_number" value="{{ $staff->phone_number }}" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div class="col-span-1">
                            <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">Inisial <span class="text-rose-500">*</span></label>
                            <input type="text" name="initial_code" value="{{ $staff->initial_code }}" required maxlength="5" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 uppercase">
                        </div>
                    </div>
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-[10px] text-amber-800">
                        <i class="fa-solid fa-info-circle mr-1"></i>
                        <strong>Inisial</strong> digunakan untuk proses input cepat pada menu <strong>Jadwal Bulanan</strong>.
                    </div>
                    
                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" @click="showEditModal = false" class="px-5 py-2.5 bg-white border border-slate-300 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-colors">Batal</button>
                        <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition-all flex items-center"><i class="fa-solid fa-save mr-1.5"></i>Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Leave Balance Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center hover:shadow-md transition-shadow">
        <div class="p-3 rounded-full bg-blue-50 text-blue-600 mr-4">
            <i class="fa-solid fa-calendar text-xl"></i>
        </div>
        <div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Jatah Cuti</p>
            <p class="text-2xl font-bold text-gray-800">{{ $balance->total_leave ?? $defaultLeave }} <span class="text-sm font-medium text-gray-400">Hari</span></p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center hover:shadow-md transition-shadow">
        <div class="p-3 rounded-full bg-red-50 text-red-500 mr-4">
            <i class="fa-solid fa-calendar-minus text-xl"></i>
        </div>
        <div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Cuti Terpakai</p>
            <p class="text-2xl font-bold text-gray-800">{{ $balance->used_leave ?? 0 }} <span class="text-sm font-medium text-gray-400">Hari</span></p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center hover:shadow-md transition-shadow">
        @php $remaining = $balance->remaining ?? $defaultLeave; @endphp
        <div class="p-3 rounded-full {{ $remaining <= 2 ? 'bg-red-50 text-red-500' : 'bg-green-50 text-green-500' }} mr-4">
            <i class="fa-solid fa-calendar-check text-xl"></i>
        </div>
        <div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Sisa Cuti</p>
            <p class="text-2xl font-bold {{ $remaining <= 2 ? 'text-red-600' : 'text-gray-800' }}">{{ $remaining }} <span class="text-sm font-medium text-gray-400">Hari</span></p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center hover:shadow-md transition-shadow">
        <div class="p-3 rounded-full bg-purple-50 text-purple-600 mr-4">
            <i class="fa-solid fa-hourglass-half text-xl"></i>
        </div>
        <div>
            @php
                $resetM = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'];
                $resetLabel = $resetDay . ' ' . ($resetM[(int)$resetMonth] ?? 'Mar');
            @endphp
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Cuti Hangus Pada</p>
            <p class="text-lg font-bold text-gray-800 mt-1">{{ $balance ? \Carbon\Carbon::parse($balance->expired_at)->format('d M Y') : $resetLabel . ' ' . (date('Y')+1) }}</p>
        </div>
    </div>
</div>

<!-- Leave History Table -->
<div class="bg-white border text-sm border-gray-200 rounded-2xl shadow-sm overflow-hidden mb-8">
    <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
        <h3 class="text-lg font-semibold text-gray-800">
            <i class="fa-solid fa-clock-rotate-left mr-2 text-indigo-500"></i>Riwayat Pengajuan Cuti
        </h3>
        <span class="text-sm text-gray-500">{{ $leaves->count() }} pengajuan</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full whitespace-nowrap">
            <thead class="bg-slate-50/80 text-slate-500 text-xs uppercase tracking-wider text-left border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 font-bold">Tgl Pengajuan</th>
                    <th class="px-6 py-3 font-bold">Tanggal Cuti</th>
                    <th class="px-6 py-3 font-bold text-center">Durasi</th>
                    <th class="px-6 py-3 font-bold">Alasan</th>
                    <th class="px-6 py-3 font-bold text-center">Dokumen</th>
                    <th class="px-6 py-3 font-bold text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($leaves as $l)
                <tr class="hover:bg-slate-50/70 transition-colors">
                    <td class="px-6 py-4 text-gray-500">{{ $l->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4">
                        <span class="font-bold text-indigo-700">{{ \Carbon\Carbon::parse($l->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($l->end_date)->format('d M Y') }}</span>
                    </td>
                    @php $days = \Carbon\Carbon::parse($l->start_date)->diffInDays(\Carbon\Carbon::parse($l->end_date)) + 1; @endphp
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center px-2 py-1 bg-slate-100 text-slate-700 rounded-lg text-xs font-bold">{{ $days }} Hari</span>
                    </td>
                    <td class="px-6 py-4 text-gray-600 max-w-xs truncate">{{ $l->reason ?? '-' }}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center items-center gap-3">
                            @if($l->file_path)
                            <a href="/storage/{{ $l->file_path }}" target="_blank" class="text-blue-500 hover:text-blue-700" title="Lampiran">
                                <i class="fa-solid fa-paperclip text-lg"></i>
                            </a>
                            @endif
                            <a href="/pengajuan/cetak/{{ $l->id }}" target="_blank" class="text-indigo-600 hover:text-indigo-800" title="Cetak Form">
                                <i class="fa-solid fa-print text-lg"></i>
                            </a>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($l->status === 'approved')
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800"><i class="fa-solid fa-circle-check mr-1"></i>Disetujui</span>
                        @elseif($l->status === 'rejected')
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800"><i class="fa-solid fa-circle-xmark mr-1"></i>Ditolak</span>
                        @elseif($l->status === 'cancelled')
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600"><i class="fa-solid fa-ban mr-1"></i>Dibatalkan</span>
                        @else
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800"><i class="fa-solid fa-clock mr-1"></i>Menunggu</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada riwayat pengajuan cuti untuk staff ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
