@extends('layouts.app')

@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Manajemen Kuota Cuti</h2>
    <p class="text-sm text-gray-500 mt-1">Formulir untuk memotong atau menyesuaikan jatah cuti staff secara manual (Massal/Individu).</p>
</div>

@if(session('success'))
<div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium flex items-center shadow-sm">
    <i class="fa-solid fa-circle-check mr-3 text-emerald-500 text-lg"></i> {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm shadow-sm">
    <p class="font-medium mb-1"><i class="fa-solid fa-circle-exclamation mr-1"></i>Terdapat kesalahan:</p>
    <ul class="list-disc list-inside">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 pb-8">
    
    <!-- Form Content -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden" x-data="{ mode: 'individu' }">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between bg-white">
                <div class="flex items-center text-red-600 font-semibold gap-2">
                    <i class="fa-solid fa-scissors"></i> Potong Saldo Cuti
                </div>
                
                <!-- Toggle Mode -->
                <div class="flex bg-gray-100 p-1 rounded-lg">
                    <button type="button" @click="mode = 'individu'" :class="mode === 'individu' ? 'bg-white shadow border-gray-200 text-gray-800' : 'text-gray-500 hover:text-gray-700'" class="px-3 py-1.5 text-xs font-semibold rounded-md border border-transparent transition-all">Individu</button>
                    <button type="button" @click="mode = 'massal'" :class="mode === 'massal' ? 'bg-white shadow border-gray-200 text-gray-800' : 'text-gray-500 hover:text-gray-700'" class="px-3 py-1.5 text-xs font-semibold rounded-md border border-transparent transition-all">Massal Semua Staff</button>
                </div>
            </div>
            
            <form action="/pemotongan" method="POST" class="p-6">
                @csrf
                <input type="hidden" name="mode" x-bind:value="mode">
                
                <div class="space-y-6">
                    
                    <!-- Alert Notice Massal -->
                    <div x-show="mode === 'massal'" style="display: none;" class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-r-lg mb-6">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fa-solid fa-triangle-exclamation text-amber-500"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-amber-800 font-medium">
                                    Peringatan: Aksi ini akan memotong jatah cuti seluruh staff ({{ $staffList->count() }} orang). Pastikan Anda memiliki otoritas dan alasan yang tepat.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Pilihan Karyawan -->
                    <div x-show="mode === 'individu'">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Staff <span class="text-red-500">*</span></label>
                        <select name="user_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-colors text-gray-800">
                            <option value="">-- Pilih Staff --</option>
                            @foreach($staffList as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} (NIK: {{ $s->nik ?? '-' }}) — Sisa: {{ $s->remaining }} Hari</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- Amount -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Hari Potong <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="number" name="amount" min="1" max="{{ $defaultLeave }}" class="w-full pl-4 pr-12 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm transition-colors text-gray-800" placeholder="1" required>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm font-medium">Hari</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Tgl Potong -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Catatan Log <span class="text-red-500">*</span></label>
                            <input type="date" name="record_date" value="{{ date('Y-m-d') }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-gray-50 focus:ring-2 focus:ring-red-500 hover:bg-white text-sm transition-colors text-gray-800" required>
                        </div>
                    </div>

                    <!-- Reason -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Pemotongan <span class="text-red-500">*</span></label>
                        <textarea name="reason" rows="3" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm transition-colors text-gray-800" placeholder="Wajib diisi. Contoh: Pemotongan cuti massal hari kejepit nasional..." required></textarea>
                    </div>

                </div>

                <div class="mt-8 pt-5 border-t border-gray-100 flex items-center justify-end gap-3">
                    <button type="submit" class="px-5 py-2.5 bg-red-600 rounded-lg text-sm font-medium text-white hover:bg-red-700 transition-colors shadow-sm flex items-center" onclick="return confirm('Apakah Anda yakin ingin memotong saldo cuti? Aksi ini tidak dapat dibatalkan.')">
                        <i class="fa-solid fa-scissors mr-2"></i> Eksekusi Potong Cuti
                    </button>
                </div>
                
            </form>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="space-y-6">
        
        <!-- Log Audit Pemotongan Terbaru -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden text-sm">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-bold text-gray-800">Riwayat Potong Terbaru</h3>
                <i class="fa-solid fa-clock-rotate-left text-gray-400"></i>
            </div>
            
            <div class="p-0">
                @if($recentAdjustments->count() > 0)
                <ul class="divide-y divide-gray-100">
                    @foreach($recentAdjustments as $adj)
                    <li class="p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-xs font-semibold text-gray-800 mb-0.5">
                                    @if(str_starts_with($adj->reason, '[MASSAL]'))
                                    <i class="fa-solid fa-users text-blue-500 mr-1"></i> Massal — {{ $adj->user->name ?? 'Unknown' }}
                                    @else
                                    <i class="fa-solid fa-user text-green-500 mr-1"></i> {{ $adj->user->name ?? 'Unknown' }}
                                    @endif
                                </p>
                                <p class="text-[11px] text-gray-500 mb-1">{{ str_replace('[MASSAL] ', '', $adj->reason) }}</p>
                                <p class="text-[10px] text-gray-400">Oleh: {{ $adj->creator->name ?? 'System' }} pada {{ $adj->created_at->translatedFormat('d M Y, H:i') }}</p>
                            </div>
                            <span class="inline-flex bg-red-50 text-red-700 px-2 py-1 rounded text-xs font-bold leading-none border border-red-100 shrink-0">{{ $adj->amount }} Hr</span>
                        </div>
                    </li>
                    @endforeach
                </ul>
                @else
                <div class="p-6 text-center text-gray-400">
                    <i class="fa-solid fa-inbox text-2xl mb-2 block"></i>
                    <p class="text-xs">Belum ada riwayat pemotongan cuti.</p>
                </div>
                @endif
            </div>
        </div>

    </div>

</div>

@endsection
