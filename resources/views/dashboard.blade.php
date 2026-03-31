@extends('layouts.app')

@section('content')

<!-- Welcome Section -->
<div class="mb-8">
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-lg p-6 sm:p-10 text-white relative overflow-hidden">
        <!-- Decorative Background -->
        <div class="absolute top-0 right-0 -mr-8 -mt-8 w-48 h-48 rounded-full bg-white opacity-10 blur-2xl"></div>
        <div class="absolute bottom-0 right-20 w-32 h-32 rounded-full bg-blue-400 opacity-20 blur-xl"></div>
        
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h2>
                <p class="text-blue-100 max-w-xl">
                    <?= $role === 'admin' 
                        ? 'Pantau aktivitas cuti tim IT Support, setujui pengajuan, dan kelola saldo cuti dengan mudah.' 
                        : 'Ini adalah dashboard portal cuti IT Support Anda. Anda dapat mengajukan cuti baru atau melihat riwayat cuti yang sudah Anda ajukan.' ?>
                </p>
            </div>
            
            <div class="mt-6 sm:mt-0 flex shrink-0">
                <a href="/pengajuan" class="inline-flex items-center px-5 py-3 border border-transparent text-sm font-medium rounded-xl text-blue-700 bg-white hover:bg-gray-50 transition-colors shadow-sm font-bold">
                    <i class="fa-solid fa-plus mr-2"></i> Ajukan Cuti Baru
                </a>
            </div>
        </div>
    </div>
</div>

@if($role === 'admin')
<!-- Admin View: Team Stats + Personal Stats -->
<div class="mb-4 flex items-center gap-2 px-1 text-slate-500 uppercase tracking-widest text-[11px] font-bold">
    <i class="fa-solid fa-users"></i> TIM IT SUPPORT
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition-shadow">
        <div class="p-4 rounded-full bg-blue-50 text-blue-600 mr-4">
            <i class="fa-solid fa-users text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Total Staff</p>
            <p class="text-2xl font-bold text-gray-800">{{ \App\Models\User::count() }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition-shadow">
        <div class="p-4 rounded-full bg-amber-50 text-amber-500 mr-4">
            <i class="fa-solid fa-clock-rotate-left text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Perlu Approval</p>
            <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Leave::where('status', 'pending')->count() }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition-shadow">
        <div class="p-4 rounded-full bg-green-50 text-green-500 mr-4">
            <i class="fa-solid fa-calendar-check text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Disetujui ({{ date('F') }})</p>
            <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Leave::where('status', 'approved')->whereMonth('created_at', date('m'))->count() }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition-shadow">
        <div class="p-4 rounded-full bg-purple-50 text-purple-600 mr-4">
            <i class="fa-solid fa-user-clock text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Sedang Cuti</p>
            <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Leave::where('status', 'approved')->whereDate('start_date', '<=', now())->whereDate('end_date', '>=', now())->count() }}</p>
        </div>
    </div>
</div>

<div class="mb-4 flex items-center gap-2 px-1 text-slate-500 uppercase tracking-widest text-[11px] font-bold">
    <i class="fa-solid fa-user-shield"></i> PROFILE SAYA (ADMIN)
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-indigo-50/50 rounded-xl shadow-sm border border-indigo-100 p-4 flex items-center">
        <div class="p-3 rounded-xl bg-white text-indigo-600 mr-4 shadow-sm">
            <i class="fa-solid fa-calendar-day text-xl"></i>
        </div>
        <div>
            <p class="text-[11px] font-bold text-indigo-400 uppercase tracking-wider">Sisa Cuti Pribadi</p>
            <p class="text-xl font-bold text-indigo-900">{{ $balance->remaining ?? 0 }} Hari</p>
        </div>
    </div>
</div>
@else
<!-- User Stats -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition-shadow">
        <div class="p-4 rounded-full bg-blue-50 text-blue-600 mr-4">
            <i class="fa-solid fa-calendar text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Total Jatah Cuti</p>
            <p class="text-2xl font-bold text-gray-800">{{ $balance->total_leave ?? 12 }} Hari</p>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition-shadow">
        <div class="p-4 rounded-full bg-red-50 text-red-500 mr-4">
            <i class="fa-solid fa-calendar-minus text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Cuti Terpakai</p>
            <p class="text-2xl font-bold text-gray-800">{{ $balance->used_leave ?? 0 }} Hari</p>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition-shadow">
        <div class="p-4 rounded-full bg-green-50 text-green-500 mr-4">
            <i class="fa-solid fa-calendar-check text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Sisa Cuti</p>
            <p class="text-2xl font-bold text-gray-800">{{ $balance->remaining ?? 12 }} Hari</p>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition-shadow">
        <div class="p-4 rounded-full bg-purple-50 text-purple-600 mr-4">
            <i class="fa-solid fa-hourglass-half text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Cuti Hangus Pada</p>
            <p class="text-xl font-bold text-gray-800 mt-1">{{ isset($balance) ? \Carbon\Carbon::parse($balance->expired_at)->format('d M Y') : '31 Mar '.(date('Y')+1) }}</p>
        </div>
    </div>
</div>
@endif

<!-- Main Content Area -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Table Section -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden text-sm">
            <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-semibold text-gray-800">
                    <?= $role === 'admin' ? 'Monitoring Pengajuan Tim' : 'Riwayat Cuti Anda' ?>
                </h3>
                <a href="{{ $role === 'admin' ? '/approval' : '/riwayat' }}" class="text-sm text-blue-600 font-medium hover:text-blue-800">Lihat Semua</a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap">
                    <thead class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider text-left">
                        <tr>
                            <?php if ($role === 'admin'): ?>
                            <th class="px-6 py-4 font-medium">Nama Staff</th>
                            <?php endif; ?>
                            <th class="px-6 py-4 font-medium">Tgl Pengajuan</th>
                            <th class="px-6 py-4 font-medium">Mulai - Selesai</th>
                            <th class="px-6 py-4 font-medium">Jumlah</th>
                            <th class="px-6 py-4 font-medium text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
    @php
        $dataList = $role === 'admin' ? $leaves : $recent_leaves;
    @endphp
    @forelse($dataList as $l)
    <tr class="hover:bg-gray-50 transition-colors">
        @if ($role === 'admin')
        <td class="px-6 py-4">
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-indigo-50 flex items-center justify-center mr-3 text-indigo-600 font-bold text-[10px]">
                    {{ strtoupper(substr($l->user->name ?? 'U', 0, 1)) }}
                </div>
                <span class="font-medium text-gray-800">{{ $l->user->name ?? 'Unknown' }}</span>
            </div>
        </td>
        @endif
        <td class="px-6 py-4 text-gray-500">{{ $l->created_at->format('d M Y') }}</td>
        <td class="px-6 py-4 text-gray-800 font-medium">{{ \Carbon\Carbon::parse($l->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($l->end_date)->format('d M Y') }}</td>
        @php
            $days = \Carbon\Carbon::parse($l->start_date)->diffInDays(\Carbon\Carbon::parse($l->end_date)) + 1;
        @endphp
        <td class="px-6 py-4 text-gray-600">{{ $days }} Hari</td>
        <td class="px-6 py-4 text-center">
            @if($l->status === 'approved')
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 ring-1 ring-green-600/20">Disetujui</span>
            @elseif($l->status === 'rejected')
            <span class="inline-flex items-center px-1.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 ring-1 ring-red-600/20">Ditolak</span>
            @elseif($l->status === 'cancelled')
            <span class="inline-flex items-center px-1.5 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-600">Batal</span>
            @else
            <span class="inline-flex items-center px-1.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 ring-1 ring-amber-600/20">Menunggu</span>
            @endif
        </td>
    </tr>
    @empty
    <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500 italic">Belum ada pengajuan terbaru.</td></tr>
    @endforelse
</tbody>
                </table>
            </div>
        </div>

        @if($role === 'admin' && count($recent_leaves) > 0)
        <!-- Admin Personal Leaves -->
        <div class="bg-white rounded-2xl shadow-sm border border-indigo-100 overflow-hidden text-sm">
            <div class="px-6 py-4 border-b border-indigo-50 flex justify-between items-center bg-indigo-50/20">
                <h3 class="text-base font-bold text-indigo-900 flex items-center gap-2">
                    <i class="fa-solid fa-user-clock text-indigo-500"></i> Riwayat Cuti Pribadi Anda
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap">
                    <tbody class="divide-y divide-gray-100">
                        @foreach($recent_leaves as $l)
                        <tr class="hover:bg-indigo-50/30 transition-colors">
                            <td class="px-6 py-4 text-gray-700 font-medium">{{ \Carbon\Carbon::parse($l->start_date)->format('d M Y') }}</td>
                            @php
                                $days = \Carbon\Carbon::parse($l->start_date)->diffInDays(\Carbon\Carbon::parse($l->end_date)) + 1;
                            @endphp
                            <td class="px-6 py-4 text-gray-500">{{ $days }} Hari</td>
                            <td class="px-6 py-4 text-right">
                                @if($l->status === 'approved')
                                <span class="text-green-600 font-bold">Disetujui</span>
                                @elseif($l->status === 'rejected')
                                <span class="text-red-600 font-bold">Ditolak</span>
                                @else
                                <span class="text-amber-600 font-bold">Menunggu</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

    <!-- Right Sidebar Content -->
    <div class="space-y-6 text-sm">
        
        <!-- Info Card -->
        <div class="bg-gradient-to-br from-indigo-50 to-blue-50 rounded-2xl border border-blue-100 p-6">
            <h3 class="font-bold text-blue-900 mb-2 flex items-center">
                <i class="fa-solid fa-circle-info mr-2"></i> Informasi Cuti
            </h3>
            <ul class="space-y-3 mt-4 text-blue-800/80">
                <li class="flex items-start">
                    <i class="fa-solid fa-check mt-1 mr-2 text-blue-500"></i>
                    <span>Setiap karyawan mendapatkan kuota cuti sebanyak <strong>12 hari kerja</strong> dalam setahun.</span>
                </li>
                <li class="flex items-start">
                    <i class="fa-solid fa-check mt-1 mr-2 text-blue-500"></i>
                    <span>Sisa kuota cuti akan <strong>hangus secara otomatis</strong> pada tanggal <strong>31 Maret</strong> tahun berikutnya.</span>
                </li>
                <li class="flex items-start">
                    <i class="fa-solid fa-check mt-1 mr-2 text-blue-500"></i>
                    <span>Harap ajukan dokumen pendukung (PDF/Image) jika cuti yang diajukan lebih dari 2 hari berturut-turut.</span>
                </li>
            </ul>
        </div>
        
    </div>

</div>

@endsection
