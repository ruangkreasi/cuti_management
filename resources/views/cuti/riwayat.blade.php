@extends('layouts.app')

@section('content')

<!-- Header Section -->
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Riwayat Cuti Anda</h2>
        <p class="text-sm text-gray-500 mt-1">Daftar semua permohonan cuti yang pernah Anda ajukan beserta statusnya.</p>
    </div>
    
    <div class="mt-4 sm:mt-0 flex gap-2">
        <button class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition-colors shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-filter text-gray-400"></i> Filter
        </button>
        <button class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition-colors shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-download text-gray-400"></i> Export
        </button>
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

@php
    $countAll = $leaves->count();
    $countApproved = $leaves->where('status', 'approved')->count();
    $countPending = $leaves->where('status', 'pending')->count();
    $countRejected = $leaves->where('status', 'rejected')->count();
    $countCancelled = $leaves->where('status', 'cancelled')->count();
@endphp

<!-- Tabs + Table Wrapper -->
<div x-data="{ tab: 'all' }">

<!-- Tabs -->
<div class="bg-white rounded-t-xl border-x border-t border-gray-200 shadow-sm px-6 pt-4 mt-6">
    <div class="flex space-x-6 overflow-x-auto text-sm font-medium text-gray-500">
        <button @click="tab = 'all'" :class="tab === 'all' ? 'text-blue-600 border-b-2 border-blue-600 pb-3' : 'pb-3 hover:text-gray-800'">
            Semua ({{ $countAll }})
        </button>
        <button @click="tab = 'approved'" :class="tab === 'approved' ? 'text-blue-600 border-b-2 border-blue-600 pb-3' : 'pb-3 hover:text-gray-800'">
            Disetujui ({{ $countApproved }})
        </button>
        <button @click="tab = 'pending'" :class="tab === 'pending' ? 'text-blue-600 border-b-2 border-blue-600 pb-3' : 'pb-3 hover:text-gray-800'">
            Menunggu ({{ $countPending }})
        </button>
        <button @click="tab = 'rejected'" :class="tab === 'rejected' ? 'text-blue-600 border-b-2 border-blue-600 pb-3' : 'pb-3 hover:text-gray-800'">
            Ditolak ({{ $countRejected }})
        </button>
        @if($countCancelled > 0)
        <button @click="tab = 'cancelled'" :class="tab === 'cancelled' ? 'text-blue-600 border-b-2 border-blue-600 pb-3' : 'pb-3 hover:text-gray-800'">
            Dibatalkan ({{ $countCancelled }})
        </button>
        @endif
    </div>
</div>

<!-- Main Table Card -->
<div class="bg-white border text-sm border-gray-200 rounded-b-xl shadow-sm overflow-hidden mb-8">
    <div class="overflow-x-auto">
        <table class="w-full whitespace-nowrap">
            <thead class="bg-gray-50/80 text-gray-500 text-xs uppercase tracking-wider text-left border-y border-gray-200">
                <tr>
                    <th class="px-6 py-4 font-semibold">Tgl Pengajuan</th>
                    <th class="px-6 py-4 font-semibold">Mulai - Selesai</th>
                    <th class="px-6 py-4 font-semibold text-center">Durasi</th>
                    <th class="px-6 py-4 font-semibold w-1/4">Alasan</th>
                    <th class="px-6 py-4 font-semibold text-center">Dokumen</th>
                    <th class="px-6 py-4 font-semibold text-center">Status</th>
                    <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($leaves as $l)
                <tr class="hover:bg-gray-50 transition-colors"
                    x-show="tab === 'all' || tab === '{{ $l->status }}'">
                    <td class="px-6 py-4 text-gray-500">{{ $l->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-gray-800 font-medium">{{ \Carbon\Carbon::parse($l->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($l->end_date)->format('d M Y') }}</td>
                    @php $days = \Carbon\Carbon::parse($l->start_date)->diffInDays(\Carbon\Carbon::parse($l->end_date)) + 1; @endphp
                    <td class="px-6 py-4 text-gray-600 text-center">{{ $days }} Hari</td>
                    <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate">{{ $l->reason }}</td>
                    <td class="px-6 py-4 text-gray-600 text-center">
                        <div class="flex justify-center items-center gap-3">
                            @if($l->file_path)
                            <a href="/storage/{{ $l->file_path }}" target="_blank" class="text-blue-500 hover:text-blue-700" title="Lampiran Tambahan">
                                <i class="fa-solid fa-paperclip text-lg"></i>
                            </a>
                            @endif
                            <a href="/pengajuan/cetak/{{ $l->id }}" target="_blank" class="text-indigo-600 hover:text-indigo-800" title="Cetak Form Permohonan">
                                <i class="fa-solid fa-print text-lg"></i>
                            </a>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($l->status === 'approved')
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Disetujui</span>
                        @elseif($l->status === 'rejected')
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Ditolak</span>
                        @elseif($l->status === 'cancelled')
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Dibatalkan</span>
                        @else
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Menunggu</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($l->status === 'pending')
                        <form action="/riwayat/cancel/{{ $l->id }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin MEMBATALKAN pengajuan cuti ini?\n\nPeriode: {{ \Carbon\Carbon::parse($l->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($l->end_date)->format('d M Y') }}\n\nTindakan ini tidak dapat dibatalkan.')">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 text-rose-600 text-xs font-semibold rounded-lg hover:bg-rose-100 hover:text-rose-700 transition-colors border border-rose-200">
                                <i class="fa-solid fa-ban"></i> Batalkan
                            </button>
                        </form>
                        @else
                        <span class="text-gray-300">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">Belum ada riwayat pengajuan cuti.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50/30 flex items-center justify-between">
        <span class="text-sm text-gray-500">Menampilkan <span class="font-medium text-gray-700">1</span> ke <span class="font-medium text-gray-700">3</span> dari <span class="font-medium text-gray-700">3</span> data</span>
        <div class="inline-flex rounded-md shadow-sm" role="group">
            <button type="button" class="px-4 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 rounded-l-lg hover:bg-gray-50 hover:text-gray-500 transition-colors disabled:opacity-50" disabled>
                Sebelumnya
            </button>
            <button type="button" class="px-4 py-2 text-sm font-medium text-gray-400 bg-white border border-l-0 border-gray-300 rounded-r-lg hover:bg-gray-50 hover:text-gray-500 transition-colors disabled:opacity-50" disabled>
                Selanjutnya
            </button>
        </div>
    </div>
</div>
</div>

@endsection
