@extends('layouts.app')

@section('content')

<!-- Header Title Page -->
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Form Pengajuan Cuti</h2>
        <p class="text-sm text-gray-500 mt-1">Isi formulir di bawah ini untuk mengajukan cuti.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Form Content -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center">
                <div class="h-8 w-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
                    <i class="fa-solid fa-file-signature text-sm"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">Detail Pengajuan</h3>
            </div>
            
            <form id="leave-form" action="/pengajuan" method="POST" enctype="multipart/form-data" class="p-6"> @csrf
                
                <div class="space-y-6">
                    
                    <!-- Date Ranges Container -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <label class="block text-sm font-medium text-gray-700">Tanggal & Alasan Cuti <span class="text-red-500">*</span></label>
                            <button type="button" id="add-row-btn" class="text-xs font-bold text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors flex items-center">
                                <i class="fa-solid fa-plus mr-1.5"></i> Tambah Tanggal
                            </button>
                        </div>

                        <div id="date-rows" class="space-y-4">
                            <!-- Row 1 (default) -->
                            <div class="date-row bg-gray-50 rounded-xl p-4 border border-gray-200">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="row-number bg-blue-600 text-white text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center">1</span>
                                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Cuti ke-1</span>
                                    <div class="ml-auto">
                                        <span class="row-duration text-sm font-bold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg">0 Hari</span>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Tanggal Mulai</label>
                                        <input type="date" name="start_dates[]" class="start-date w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm text-gray-700" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Tanggal Selesai</label>
                                        <input type="date" name="end_dates[]" class="end-date w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm text-gray-700" required>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Alasan Cuti</label>
                                    <input type="text" name="reasons[]" class="reason-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm text-gray-700" placeholder="Contoh: Keperluan keluarga, sakit, dll..." required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Duration Summary -->
                    <div class="bg-blue-50/50 rounded-xl p-4 border border-blue-100 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-700">Total Estimasi Durasi Cuti</p>
                            <p class="text-xs text-blue-600 mt-0.5">Dihitung otomatis dari seluruh baris tanggal di atas</p>
                        </div>
                        <div id="duration-display" class="text-xl font-bold text-blue-700">0 Hari</div>
                    </div>

                    <!-- Simpan Form / Download PDF Draft Box -->
                    <div class="mt-4 flex flex-col sm:flex-row justify-between items-start sm:items-center bg-blue-50 border border-blue-100 p-4 rounded-xl">
                        <div class="flex-1 mb-3 sm:mb-0">
                            <h4 class="text-sm font-bold text-blue-900 flex items-center"><i class="fa-solid fa-file-pdf mr-2"></i> 1. Unduh Berkas Pengajuan</h4>
                            <p class="text-xs text-blue-700/80 mt-1">Simpan isian form ke dalam PDF, form tersebut diperlukan pada tahap unggah dokumen di bawah.</p>
                        </div>
                        <button type="button" onclick="cetakDraft()" class="w-full sm:w-auto px-5 py-2.5 bg-white text-blue-700 border border-blue-200 hover:bg-blue-600 hover:text-white rounded-lg text-sm font-bold transition-all shadow-sm flex items-center justify-center whitespace-nowrap">
                            <i class="fa-solid fa-download mr-2"></i> Download Form
                        </button>
                    </div>

                    <!-- File Upload -->
                    <div class="pt-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                            <i class="fa-solid fa-paperclip mr-2 text-gray-400"></i> 2. Upload Dokumen Lampiran <span class="text-red-500 ml-1">*</span>
                        </label>
                        <p class="text-xs text-gray-500 mb-3">Wajib dilampirkan: Unggah form pengajuan yang sudah diunduh (pada tahap 1) atau dokumen pendukung lainnya.</p>
                        
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:bg-gray-50 transition-colors cursor-pointer" onclick="document.getElementById('file-upload').click()">
                            <div class="space-y-2 text-center">
                                <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-400"></i>
                                <div class="flex text-sm text-gray-600 justify-center">
                                    <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500">
                                        <span>Pilih file</span>
                                        <input id="file-upload" name="attachment" type="file" class="sr-only" required>
                                    </label>
                                    <p class="pl-1">atau tarik dan lepas di sini</p>
                                </div>
                                <p class="text-xs text-gray-500">PDF, JPG, JPEG, PNG (Maks. 2MB)</p>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="mt-8 pt-5 border-t border-gray-100 flex items-center justify-end gap-3">
                    <button type="button" class="px-5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 rounded-lg text-sm font-medium text-white hover:bg-blue-700 transition-colors shadow-sm flex items-center">
                        <i class="fa-solid fa-paper-plane mr-2 text-blue-200"></i> Ajukan Cuti Sekarang
                    </button>
                </div>
                
            </form>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100">
                <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider">Kuota Cuti Anda</h3>
            </div>
            <div class="p-6">
                <div class="flex justify-center mb-6">
                    <div class="relative w-32 h-32 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                            <path class="text-gray-100" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"></path>
                            <path class="text-blue-500" stroke-width="3" stroke-dasharray="66, 100" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"></path>
                        </svg>
                        <div class="absolute flex flex-col items-center justify-center">
                            <span class="text-2xl font-bold text-gray-800">{{ $balance->remaining }}</span>
                            <span class="text-xs font-medium text-gray-500 uppercase">Hari Tersisa</span>
                        </div>
                    </div>
                </div>
                <div class="space-y-4 text-sm mt-4">
                    <div class="flex justify-between items-center pb-2 border-b border-gray-50">
                        <span class="text-gray-500">Total Kuota (Tahunan)</span>
                        <span class="font-bold text-gray-800">12 Hari</span>
                    </div>
                    <div class="flex justify-between items-center pb-2 border-b border-gray-50">
                        <span class="text-red-500">Cuti Terpakai</span>
                        <span class="font-bold text-red-600">{{ $balance->used_leave }} Hari</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-blue-600 font-medium">Sisa Cuti Tersedia</span>
                        <span class="font-bold text-blue-700">{{ $balance->remaining }} Hari</span>
                    </div>
                </div>
            </div>
            <div class="bg-blue-50/50 px-6 py-4 border-t border-blue-100/50">
                <p class="text-xs text-blue-800 text-center leading-relaxed">
                    Sisa cuti ini berlaku sampai dengan <br><strong>31 Maret tahun depan</strong>.
                </p>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // File upload feedback
    var fileInput = document.getElementById('file-upload');
    if(fileInput) {
        fileInput.addEventListener('change', function(e) {
            if(e.target.files.length > 0) {
                var icon = document.querySelector('.fa-cloud-arrow-up');
                if(icon) icon.className = 'fa-solid fa-circle-check text-3xl text-green-500';
                var p = e.target.closest('.text-center').querySelector('p.text-xs.text-gray-500:last-child');
                if(p) p.innerHTML = '<span class="text-green-600 font-bold">File terpilih: ' + e.target.files[0].name + '</span>';
            }
        });
    }

    // ======== MULTI-ROW DATE LOGIC ========
    var rowContainer = document.getElementById('date-rows');
    var addBtn = document.getElementById('add-row-btn');
    var rowCount = 1;

    function createRow() {
        rowCount++;
        var div = document.createElement('div');
        div.className = 'date-row bg-gray-50 rounded-xl p-4 border border-gray-200 animate-fadeIn';
        div.innerHTML = `
            <div class="flex items-center gap-2 mb-3">
                <span class="row-number bg-blue-600 text-white text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center">${rowCount}</span>
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Cuti ke-${rowCount}</span>
                <div class="ml-auto flex items-center gap-2">
                    <span class="row-duration text-sm font-bold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg">0 Hari</span>
                    <button type="button" class="remove-row text-red-400 hover:text-red-600 hover:bg-red-50 p-1.5 rounded-lg transition-colors" title="Hapus baris ini">
                        <i class="fa-solid fa-trash-can text-sm"></i>
                    </button>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_dates[]" class="start-date w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm text-gray-700" required>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Tanggal Selesai</label>
                    <input type="date" name="end_dates[]" class="end-date w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm text-gray-700" required>
                </div>
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">Alasan Cuti</label>
                <input type="text" name="reasons[]" class="reason-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm text-gray-700" placeholder="Contoh: Keperluan keluarga, sakit, dll..." required>
            </div>
        `;
        rowContainer.appendChild(div);
        bindRowEvents(div);
        recalcTotal();
    }

    addBtn.addEventListener('click', createRow);

    rowContainer.addEventListener('click', function(e) {
        var removeBtn = e.target.closest('.remove-row');
        if (removeBtn) {
            removeBtn.closest('.date-row').remove();
            renumberRows();
            recalcTotal();
        }
    });

    function bindRowEvents(row) {
        row.querySelector('.start-date').addEventListener('change', function() { calcRowDuration(row); recalcTotal(); });
        row.querySelector('.end-date').addEventListener('change', function() { calcRowDuration(row); recalcTotal(); });
    }

    function calcRowDuration(row) {
        var s = row.querySelector('.start-date').value;
        var e = row.querySelector('.end-date').value;
        var display = row.querySelector('.row-duration');
        if (s && e) {
            var start = new Date(s), end = new Date(e);
            if (end >= start) {
                var days = Math.ceil(Math.abs(end - start) / (1000*60*60*24)) + 1;
                display.textContent = days + ' Hari';
                return;
            }
        }
        display.textContent = '0 Hari';
    }

    function recalcTotal() {
        var total = 0;
        document.querySelectorAll('.date-row').forEach(function(row) {
            total += parseInt(row.querySelector('.row-duration').textContent) || 0;
        });
        document.getElementById('duration-display').textContent = total + ' Hari';
    }

    function renumberRows() {
        document.querySelectorAll('.date-row').forEach(function(row, i) {
            row.querySelector('.row-number').textContent = i + 1;
            var label = row.querySelector('.text-xs.font-semibold.text-gray-500');
            if (label) label.textContent = 'Cuti ke-' + (i + 1);
        });
        rowCount = document.querySelectorAll('.date-row').length;
    }

    var firstRow = document.querySelector('.date-row');
    if (firstRow) bindRowEvents(firstRow);
});

function cetakDraft() {
    var rows = document.querySelectorAll('.date-row');
    var dateRanges = [];
    var valid = true;

    rows.forEach(function(row) {
        var s = row.querySelector('.start-date').value;
        var e = row.querySelector('.end-date').value;
        var r = row.querySelector('.reason-input').value;
        if (!s || !e || !r) { valid = false; return; }
        dateRanges.push({ start_date: s, end_date: e, reason: r });
    });

    if (!valid || dateRanges.length === 0) {
        alert('Mohon lengkapi semua Tanggal dan Alasan Cuti sebelum mencetak formulir.');
        return;
    }
    
    var url = '/pengajuan/cetak_draft?date_ranges=' + encodeURIComponent(JSON.stringify(dateRanges)) + '&reason=' + encodeURIComponent(dateRanges[0].reason);
    window.open(url, '_blank');
}
</script>

<style>
    @keyframes fadeIn { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fadeIn { animation: fadeIn 0.25s ease-out; }
</style>

@endsection
