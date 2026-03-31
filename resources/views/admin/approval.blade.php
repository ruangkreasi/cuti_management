@extends('layouts.app')

@section('content')

<!-- Header Title Page -->
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Daftar Pengajuan Cuti (Admin)</h2>
        <p class="text-sm text-slate-500 mt-1">Kelola dan review setiap permohonan cuti dari Staff IT Support.</p>
    </div>
    
    <div class="mt-4 sm:mt-0 flex gap-2">
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-semibold bg-rose-100 text-rose-700 border border-rose-200 shadow-sm">
            <i class="fa-solid fa-clock-rotate-left"></i> {{ $leaves->where('status', 'pending')->count() }} Menunggu Persetujuan
        </span>
    </div>
</div>

@if(session('success'))
<div class="bg-emerald-50 border border-emerald-200 p-4 rounded-2xl mb-6 shadow-sm animate-in fade-in slide-in-from-top-2 duration-300">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center">
            <div class="h-10 w-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mr-3 shrink-0">
                <i class="fa-solid fa-circle-check text-lg"></i>
            </div>
            <div>
                <p class="text-sm font-bold text-emerald-900">{{ session('success') }}</p>
                @if(session('whatsapp_url'))
                    <p class="text-xs text-emerald-600 mt-0.5 font-medium italic">Klik tombol di samping jika WhatsApp tidak terbuka otomatis.</p>
                @else
                    <p class="text-xs text-emerald-600 mt-0.5">Status pengajuan telah berhasil diperbarui di database.</p>
                @endif
            </div>
        </div>
        
        @if(session('whatsapp_url'))
        <a href="{{ session('whatsapp_url') }}" target="_blank" class="w-full sm:w-auto px-5 py-3 bg-emerald-600 text-white rounded-xl text-sm font-bold hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-200 flex items-center justify-center group">
            <i class="fa-brands fa-whatsapp text-lg mr-2 group-hover:scale-110 transition-transform"></i>
            Kirim Konfirmasi WhatsApp
        </a>
        <script>
            // Try to open WhatsApp automatically in new tab
            window.open("{{ session('whatsapp_url') }}", '_blank');
        </script>
        @endif
    </div>
</div>
@endif

@php
    $countAll = $leaves->count();
    $countPending = $leaves->where('status', 'pending')->count();
    $countApproved = $leaves->where('status', 'approved')->count();
    $countRejected = $leaves->where('status', 'rejected')->count();
    $countCancelled = $leaves->where('status', 'cancelled')->count();
@endphp

<!-- Main Content Area -->
<div x-data="{ 
    tab: 'pending',
    detailModalOpen: false, 
    actionModalOpen: false, 
    actionType: '', 
    selectedUser: {},
    
    openDetail(user) {
        this.selectedUser = user;
        this.detailModalOpen = true;
    },
    
    confirmAction(type, user = null) {
        if(user) this.selectedUser = user;
        this.actionType = type;
        this.detailModalOpen = false;
        setTimeout(() => this.actionModalOpen = true, 200);
    }
}">

<!-- Tabs -->
<div class="bg-white rounded-t-xl border-x border-t border-slate-200 shadow-sm px-6 pt-4">
    <div class="flex space-x-6 overflow-x-auto text-sm font-medium text-slate-500">
        <button @click="tab = 'pending'" :class="tab === 'pending' ? 'text-rose-600 border-b-2 border-rose-600 pb-3' : 'pb-3 hover:text-slate-800'">
            <i class="fa-solid fa-clock mr-1"></i> Menunggu 
            @if($countPending > 0)
            <span class="ml-1 inline-flex items-center justify-center w-5 h-5 text-[10px] font-bold text-white bg-rose-500 rounded-full">{{ $countPending }}</span>
            @else
            (0)
            @endif
        </button>
        <button @click="tab = 'approved'" :class="tab === 'approved' ? 'text-emerald-600 border-b-2 border-emerald-600 pb-3' : 'pb-3 hover:text-slate-800'">
            <i class="fa-solid fa-circle-check mr-1"></i> Disetujui ({{ $countApproved }})
        </button>
        <button @click="tab = 'rejected'" :class="tab === 'rejected' ? 'text-rose-600 border-b-2 border-rose-600 pb-3' : 'pb-3 hover:text-slate-800'">
            <i class="fa-solid fa-circle-xmark mr-1"></i> Ditolak ({{ $countRejected }})
        </button>
        @if($countCancelled > 0)
        <button @click="tab = 'cancelled'" :class="tab === 'cancelled' ? 'text-slate-600 border-b-2 border-slate-600 pb-3' : 'pb-3 hover:text-slate-800'">
            <i class="fa-solid fa-ban mr-1"></i> Dibatalkan ({{ $countCancelled }})
        </button>
        @endif
        <button @click="tab = 'all'" :class="tab === 'all' ? 'text-blue-600 border-b-2 border-blue-600 pb-3' : 'pb-3 hover:text-slate-800'">
            <i class="fa-solid fa-list mr-1"></i> Semua ({{ $countAll }})
        </button>
    </div>
</div>

<div class="bg-white border text-sm border-slate-200 rounded-b-2xl shadow-sm overflow-hidden mb-8">

    <div class="overflow-x-auto">
        <table class="w-full whitespace-nowrap">
            <thead class="bg-slate-50/80 text-slate-500 text-xs uppercase tracking-wider text-left border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 font-bold flex-1">Pemohon (Staff IT)</th>
                    <th class="px-6 py-4 font-bold">Tgl Pengajuan</th>
                    <th class="px-6 py-4 font-bold">Tanggal Cuti</th>
                    <th class="px-6 py-4 font-bold text-center">Durasi</th>
                    <th class="px-6 py-4 font-bold text-center">Status</th>
                    <th class="px-6 py-4 font-bold text-center">Dokumen</th>
                    <th class="px-6 py-4 font-bold text-right">Tindakan Admin</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
    @forelse($leaves as $l)
    <tr class="hover:bg-slate-50/70 transition-colors"
        x-show="tab === 'all' || tab === '{{ $l->status }}'">
        <td class="px-6 py-4">
            <div class="flex items-center">
                <div>
                    <div class="font-bold text-slate-800 text-sm">{{ $l->user->name }}</div>
                    <div class="text-xs text-slate-400">NIK: {{ $l->user->nik ?? '-' }}</div>
                </div>
            </div>
        </td>
        <td class="px-6 py-4 text-slate-500">{{ $l->created_at->format('d M Y') }}</td>
        <td class="px-6 py-4"><div class="text-slate-800 font-bold text-sm tracking-tight text-indigo-700">{{ \Carbon\Carbon::parse($l->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($l->end_date)->format('d M Y') }}</div></td>
        @php $days = \Carbon\Carbon::parse($l->start_date)->diffInDays(\Carbon\Carbon::parse($l->end_date)) + 1; @endphp
        <td class="px-6 py-4 text-center">
            <span class="inline-flex items-center px-2 py-1.5 bg-slate-100 text-slate-700 rounded-lg text-xs font-bold">{{ $days }} Hari</span>
        </td>
        <td class="px-6 py-4 text-center">
            @if($l->status === 'approved')
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800"><i class="fa-solid fa-circle-check mr-1"></i>Disetujui</span>
            @elseif($l->status === 'rejected')
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800"><i class="fa-solid fa-circle-xmark mr-1"></i>Ditolak</span>
            @elseif($l->status === 'cancelled')
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600"><i class="fa-solid fa-ban mr-1"></i>Dibatalkan</span>
            @else
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800 animate-pulse"><i class="fa-solid fa-clock mr-1"></i>Menunggu</span>
            @endif
        </td>
        <td class="px-6 py-4 text-center">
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
        <td class="px-6 py-4 text-right">
            @if($l->status === 'pending')
            <form action="/approval/{{ $l->id }}" method="POST" class="inline">
                @csrf
                <button type="submit" name="action" value="approve" class="inline-flex items-center px-3 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-600 hover:bg-emerald-500 hover:text-white rounded-lg text-xs font-bold transition-all shadow-sm"><i class="fa-solid fa-check mr-1"></i>Setujui</button>
                <button type="submit" name="action" value="reject" class="inline-flex items-center px-3 py-1.5 bg-rose-50 border border-rose-200 text-rose-600 hover:bg-rose-500 hover:text-white rounded-lg text-xs font-bold transition-all shadow-sm ml-1"><i class="fa-solid fa-xmark mr-1"></i>Tolak</button>
            </form>
            @elseif($l->status === 'cancelled')
            <span class="text-xs text-gray-400 italic">Dibatalkan oleh User</span>
            @else
            <span class="text-xs text-gray-500">Telah Diproses</span>
            @endif
        </td>
    </tr>
    @empty
    <tr><td colspan="5" class="px-6 py-4 text-center">Belum ada pengajuan cuti yang masuk.</td></tr>
    @endforelse
</tbody>
        </table>
    </div>

    <!-- ============================================= -->
    <!--  PAGES / MODALS SECTION: DETAIL & ACTION     -->
    <!-- ============================================= -->

    <!-- MODAL 1: Detail Pengajuan Lengkap -->
    <div x-show="detailModalOpen" class="fixed inset-0 z-[60] overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:p-0">
            <!-- Overlay -->
            <div x-show="detailModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="detailModalOpen = false"></div>

            <!-- Modal Panel -->
            <div x-show="detailModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle w-full max-w-2xl border border-slate-200">
                
                <!-- Modal Header -->
                <div class="bg-indigo-600 px-6 py-5 flex justify-between items-center">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <i class="fa-solid fa-file-invoice mr-3"></i> Detail Pengajuan Cuti
                    </h3>
                    <button @click="detailModalOpen = false" class="text-indigo-200 hover:text-white transition-colors">
                        <i class="fa-solid fa-xmark text-2xl"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="px-6 py-6 pb-8">
                    
                    <!-- Profil Ringkas -->
                    <div class="flex items-center gap-4 p-4 bg-slate-50 border border-slate-200 rounded-xl mb-6">
                        <div class="w-14 h-14 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl font-bold shadow-inner">
                            <i class="fa-regular fa-user"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-lg font-bold text-slate-800" x-text="selectedUser.name"></h4>
                            <p class="text-sm font-medium text-slate-500" x-text="selectedUser.role"></p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Sisa Cuti Karyawan</p>
                            <p class="text-xl font-black text-indigo-600" x-text="selectedUser.remaining"></p>
                        </div>
                    </div>

                    <!-- Detail Data -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-8 text-sm">
                        
                        <div class="col-span-1 md:col-span-2 space-y-1">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Dikirim Pada</p>
                            <p class="font-semibold text-slate-800" x-text="selectedUser.submitDate"></p>
                        </div>

                        <div class="space-y-1">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal Cuti</p>
                            <p class="font-bold text-indigo-700 bg-indigo-50 border border-indigo-100 px-3 py-2 rounded-lg inline-block" x-text="selectedUser.leaveDate"></p>
                        </div>
                        
                        <div class="space-y-1">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Hari</p>
                            <p class="font-bold text-slate-800 text-base" x-text="selectedUser.duration"></p>
                        </div>

                        <div class="col-span-1 md:col-span-2 space-y-1">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Alasan Cuti</p>
                            <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 leading-relaxed font-medium" x-text="selectedUser.reason"></div>
                        </div>

                        <!-- Dokumen Lampiran -->
                        <div class="col-span-1 md:col-span-2 space-y-1" x-show="selectedUser.hasFile">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Dokumen Pendukung</p>
                            <div class="flex items-center justify-between p-3 border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded bg-red-100 text-red-600 flex items-center justify-center text-lg">
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-700">Surat_Dokter_RS.pdf</p>
                                        <p class="text-xs text-slate-500 font-medium">1.2 MB</p>
                                    </div>
                                </div>
                                <a href="#" class="px-4 py-1.5 bg-blue-50 text-blue-600 font-bold text-xs rounded-md border border-blue-200 hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                    <i class="fa-solid fa-download mr-1"></i> Unduh / View
                                </a>
                            </div>
                        </div>

                        <div class="col-span-1 md:col-span-2 space-y-1" x-show="!selectedUser.hasFile">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Dokumen Pendukung</p>
                            <p class="text-slate-500 italic text-sm">Tidak ada dokumen yang dilampirkan.</p>
                        </div>
                    </div>
                </div>

                <!-- Footer / Tombol Approve/Reject Inside Modal -->
                <div class="bg-slate-50 px-6 py-4 flex flex-col-reverse sm:flex-row sm:justify-between border-t border-slate-200 gap-3">
                    <button type="button" @click="detailModalOpen = false" class="w-full sm:w-auto px-5 py-2.5 bg-white border border-slate-300 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-100 transition-colors shadow-sm">
                        Tutup
                    </button>
                    
                    <div class="flex flex-col sm:flex-row gap-3">
                        <button type="button" @click="confirmAction('reject')" class="w-full sm:w-auto px-5 py-2.5 bg-white border border-rose-300 text-rose-600 rounded-xl text-sm font-bold hover:bg-rose-50 transition-colors shadow-sm flex items-center justify-center">
                            <i class="fa-solid fa-xmark mr-2"></i> Tolak Pengajuan
                        </button>
                        <button type="button" @click="confirmAction('approve')" class="w-full sm:w-auto px-5 py-2.5 bg-emerald-600 border border-transparent text-white rounded-xl text-sm font-bold hover:bg-emerald-700 transition-all shadow-sm shadow-emerald-600/30 flex items-center justify-center">
                            <i class="fa-solid fa-check mr-2"></i> Setujui Cuti
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- MODAL 2: Aksi Final (Approve / Reject confirm) -->
    <div x-show="actionModalOpen" class="fixed inset-0 z-[70] overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen p-4 text-center">
            
            <div x-show="actionModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="actionModalOpen = false"></div>
            
            <div x-show="actionModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 scale-95" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:align-middle w-full max-w-lg border border-slate-200 z-[80]">
                <form action="/approval" method="POST">
                    <div class="p-6">
                        <div class="sm:flex sm:items-start">
                            
                            <!-- Icon Konfirmasi -->
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-14 w-14 rounded-full sm:mx-0" :class="actionType === 'approve' ? 'bg-emerald-100 text-emerald-600 shadow-inner' : 'bg-rose-100 text-rose-600 shadow-inner'">
                                <i class="fa-solid fa-check text-2xl" x-show="actionType === 'approve'"></i>
                                <i class="fa-solid fa-xmark text-2xl" x-show="actionType === 'reject'"></i>
                            </div>
                            
                            <div class="mt-4 text-center sm:mt-0 sm:ml-5 sm:text-left w-full">
                                <h3 class="text-xl font-bold text-slate-800 mb-2">
                                    <span x-text="actionType === 'approve' ? 'Konfirmasi Persetujuan Cuti' : 'Tolak Pengajuan Cuti'"></span>
                                </h3>
                                
                                <div class="text-sm text-slate-500 font-medium">
                                    <p>Anda akan memproses cuti atas nama <strong class="text-indigo-600 font-bold" x-text="selectedUser.name"></strong>.</p>
                                    
                                    <div class="mt-4 bg-emerald-50 border border-emerald-200 p-3 rounded-xl text-xs text-emerald-800" x-show="actionType === 'approve'">
                                        <i class="fa-solid fa-shield-halved mr-1.5"></i> Tanda tangan digital (Approval) akan ditempel otomatis sebagai persetujuan sah.
                                    </div>

                                    <div class="mt-4" x-show="actionType === 'reject'">
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Wajib Isi Alasan Penolakan <span class="text-rose-500">*</span></label>
                                        <textarea class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-colors shadow-sm" rows="3" placeholder="Jelaskan alasan kenapa pengajuan ini ditolak..." :required="actionType === 'reject'"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-slate-50 px-6 py-4 flex flex-col-reverse sm:flex-row sm:justify-end border-t border-slate-200 gap-3">
                        <button type="button" @click="actionModalOpen = false" class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-bold text-slate-700 hover:bg-slate-100 transition-colors shadow-sm">
                            Batal
                        </button>
                        
                        <!-- Submit -->
                        <button type="button" @click="actionModalOpen = false" x-show="actionType === 'approve'" class="w-full sm:w-auto px-6 py-2.5 rounded-xl border border-transparent bg-emerald-600 text-sm font-bold text-white hover:bg-emerald-700 shadow-sm shadow-emerald-600/30 transition-all flex items-center justify-center">
                            Finalisasi Persetujuan
                        </button>
                        <button type="button" @click="actionModalOpen = false" x-show="actionType === 'reject'" class="w-full sm:w-auto px-6 py-2.5 rounded-xl border border-transparent bg-rose-600 text-sm font-bold text-white hover:bg-rose-700 shadow-sm shadow-rose-600/30 transition-all flex items-center justify-center">
                            Konfirmasi Tolak
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
</div>

@endsection
