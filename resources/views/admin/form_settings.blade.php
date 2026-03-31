@extends('layouts.app')

@section('content')

<!-- Header Title Page -->
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center">
    <div>
        <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Pengaturan Sistem & Formulir</h2>
        <p class="text-sm text-slate-500 mt-1">Konfigurasi branding, penomoran surat, dan integrasi notifikasi admin.</p>
    </div>
</div>

@if(session('success'))
<div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium flex items-center shadow-sm animate-in fade-in slide-in-from-top-2 duration-300">
    <div class="h-8 w-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mr-3 shrink-0">
        <i class="fa-solid fa-check text-sm"></i>
    </div>
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-medium flex items-center shadow-sm animate-in fade-in slide-in-from-top-2 duration-300">
    <div class="h-8 w-8 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mr-3 shrink-0">
        <i class="fa-solid fa-xmark text-sm"></i>
    </div>
    {{ session('error') }}
</div>
@endif

<form action="/form-settings" method="POST" enctype="multipart/form-data" class="space-y-8">
    @csrf
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- Card 1: Identitas & Logo -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200/60 overflow-hidden flex flex-col">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center bg-slate-50/50">
                <div class="h-9 w-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center mr-3 shadow-sm shadow-indigo-200">
                    <i class="fa-solid fa-building text-sm"></i>
                </div>
                <h3 class="text-base font-bold text-slate-800">Identitas & Logo</h3>
            </div>
            <div class="p-6 space-y-6 flex-1">
                <div>
                    <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Nama Perusahaan</label>
                    <input type="text" name="company_name" value="{{ $settings['company_name'] ?? 'PT. ADMINISTRASI MEDIKA' }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white focus:border-indigo-500 transition-all outline-none" placeholder="Masukkan nama perusahaan">
                    <p class="text-[11px] text-slate-400 mt-2 flex items-center"><i class="fa-solid fa-circle-info mr-1"></i> Muncul di header kiri formulir cetak.</p>
                </div>
                
                <div class="pt-2">
                    <label class="block text-[13px] font-semibold text-slate-700 mb-2.5">Logo Perusahaan</label>
                    <div class="flex items-start gap-5">
                        <div class="shrink-0">
                            @if(file_exists(public_path('images/admedika_logo.png')))
                            <div class="p-3 border border-slate-200 rounded-2xl bg-white shadow-sm">
                                <img src="/images/admedika_logo.png?v={{ time() }}" class="h-12 w-auto object-contain" alt="Current Logo">
                            </div>
                            @else
                            <div class="h-16 w-32 rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 flex items-center justify-center text-slate-400">
                                <i class="fa-solid fa-image text-xl"></i>
                            </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <input type="file" name="company_logo" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-all cursor-pointer">
                            <p class="text-[10px] text-slate-400 mt-2 font-medium">Rekomendasi: PNG transparan, rasio landscape.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Penomoran & Pejabat -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200/60 overflow-hidden flex flex-col">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center bg-slate-50/50">
                <div class="h-9 w-9 rounded-xl bg-amber-500 text-white flex items-center justify-center mr-3 shadow-sm shadow-amber-200">
                    <i class="fa-solid fa-signature text-sm"></i>
                </div>
                <h3 class="text-base font-bold text-slate-800">Format & Penandatangan</h3>
            </div>
            <div class="p-6 space-y-5 flex-1">
                <div>
                    <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Format Nomor Surat</label>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-400 font-mono font-bold px-2 py-2 bg-slate-100 rounded-lg">001</span>
                        <input type="text" name="nomor_prefix" value="{{ $settings['nomor_prefix'] ?? '/CT-HR/' }}" class="flex-1 px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm font-mono focus:ring-2 focus:ring-amber-500 focus:bg-white focus:border-amber-500 transition-all outline-none">
                        <span class="text-xs text-slate-400 font-mono font-bold px-2 py-2 bg-slate-100 rounded-lg">{{ date('Y') }}</span>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div>
                        <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Pejabat Menyetujui</label>
                        <input type="text" name="approved_by" value="{{ $settings['approved_by'] ?? '' }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition-all" placeholder="Nama Manager">
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Pejabat Ketahui</label>
                        <input type="text" name="known_by" value="{{ $settings['known_by'] ?? '' }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition-all" placeholder="Nama Direktur/HR">
                    </div>
                </div>
                <p class="text-[11px] text-slate-400 flex items-center"><i class="fa-solid fa-circle-info mr-1"></i> Nama-nama ini akan muncul di bagian bawah formulir cetak.</p>
            </div>
        </div>

        <!-- Card 3: Konfigurasi Jatah & Masa Berlaku Cuti -->
        <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center bg-indigo-50/30">
                <div class="h-9 w-9 rounded-xl bg-indigo-500 text-white flex items-center justify-center mr-3 shadow-sm">
                    <i class="fa-solid fa-calendar-check text-sm"></i>
                </div>
                <div class="flex-1">
                    <h3 class="text-base font-bold text-slate-800">Konfigurasi Jatah & Masa Berlaku Cuti</h3>
                    <p class="text-[11px] text-slate-500">Atur jatah cuti tahunan default dan tanggal reset otomatis untuk seluruh staff.</p>
                </div>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Jatah Cuti Tahunan (Default)</label>
                        <div class="flex items-center gap-2">
                            <input type="number" name="default_total_leave" value="{{ $settings['default_total_leave'] ?? '12' }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all outline-none" min="1" max="100">
                            <span class="text-xs font-bold text-slate-400">Hari</span>
                        </div>
                        <p class="text-[10px] text-slate-400 mt-2 italic">* Digunakan saat membuat akun staff baru.</p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Bulan & Tanggal Reset Cuti (Berlaku S/D)</label>
                        <div class="flex items-center gap-3">
                            <div class="flex-1">
                                <select name="leave_reset_month" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all outline-none">
                                    @php
                                        $months = [
                                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 
                                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 
                                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                        ];
                                        $currentMonth = $settings['leave_reset_month'] ?? '03';
                                    @endphp
                                    @foreach($months as $num => $name)
                                        <option value="{{ sprintf('%02d', $num) }}" {{ $currentMonth == sprintf('%02d', $num) ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="w-24">
                                <input type="number" name="leave_reset_day" value="{{ $settings['leave_reset_day'] ?? '31' }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all outline-none" min="1" max="31" placeholder="Tgl">
                            </div>
                            <span class="text-xs font-bold text-slate-400 italic">Tahun Berjalan + 1</span>
                        </div>
                </div>
                <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between bg-indigo-50/20 -mx-6 -mb-6 px-6 py-4">
                    <div class="flex-1 mr-4">
                        <h4 class="text-[11px] font-bold text-indigo-700 uppercase tracking-wider mb-1">Sinkronisasi Massal</h4>
                        <p class="text-[10px] text-slate-500 leading-relaxed">Simpan pengaturan jatah/reset di atas & terapkan langsung ke <strong>SEMUA</strong> staff.</p>
                    </div>
                    <button type="submit" name="sync_all" value="1" onclick="return confirm('⚠️ TAHAP PENTING:\n\nSistem akan menyimpan pengaturan di atas dan memperbarui Jatah Cuti serta Tanggal Reset untuk SELURUH staff (Jatah Baru - Cuti Terpakai).\n\nLanjutkan Simpan & Sinkronisasi?')" class="shrink-0 px-4 py-2 bg-white border border-indigo-200 text-indigo-600 rounded-xl text-xs font-bold hover:bg-indigo-600 hover:text-white transition-all shadow-sm flex items-center gap-2 group">
                        <i class="fa-solid fa-rotate mr-1 group-hover:rotate-180 transition-transform duration-500"></i> Simpan & Sinkronkan Staff
                    </button>
                </div>
            </div>
        </div>

        <!-- Hidden Sync Form Removed -->

        <!-- Card 4: Telegram (Full Width) -->
        <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center bg-sky-50/50">
                <div class="h-9 w-9 rounded-xl bg-sky-500 text-white flex items-center justify-center mr-3 shadow-sm shadow-sky-200">
                    <i class="fa-brands fa-telegram text-lg"></i>
                </div>
                <div class="flex-1">
                    <h3 class="text-base font-bold text-slate-800">Notifikasi Telegram Otomatis</h3>
                    <p class="text-[11px] text-slate-500">Kirim pemberitahuan ke Admin setiap ada pengajuan cuti baru dari staff.</p>
                </div>
                @php
                    $isConfigured = !empty($settings['telegram_bot_token']) && !empty($settings['telegram_chat_id']);
                @endphp
                @if($isConfigured)
                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-bold rounded-full border border-emerald-200 uppercase tracking-wider scale-90">
                    <i class="fa-solid fa-circle-check mr-1"></i> Terkonfigurasi
                </span>
                @else
                <span class="px-3 py-1 bg-amber-100 text-amber-700 text-[10px] font-bold rounded-full border border-amber-200 uppercase tracking-wider scale-90">
                    <i class="fa-solid fa-circle-exclamation mr-1"></i> Belum Aktif
                </span>
                @endif
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Bot Token Telegram</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-sky-500 transition-colors">
                                    <i class="fa-solid fa-key text-[10px]"></i>
                                </div>
                                <input type="password" name="telegram_bot_token" value="{{ $settings['telegram_bot_token'] ?? '' }}" class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-sky-500 focus:bg-white outline-none transition-all placeholder:text-slate-300" placeholder="Contoh: 712345678:AAEfgh...">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Chat ID Admin / Grup</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-sky-500 transition-colors">
                                    <i class="fa-solid fa-hashtag text-[10px]"></i>
                                </div>
                                <input type="text" name="telegram_chat_id" value="{{ $settings['telegram_chat_id'] ?? '' }}" class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-sky-500 focus:bg-white outline-none transition-all placeholder:text-slate-300" placeholder="Contoh: 12345678, -100123456">
                            </div>
                            <p class="text-[10px] text-slate-400 mt-2 ml-1 italic">* Pisahkan dengan koma ( , ) jika ingin mengirim notifikasi ke banyak Admin/Grup sekaligus.</p>
                        </div>
                    </div>

                    <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5">
                        <h4 class="text-[12px] font-bold text-slate-700 flex items-center mb-3">
                            <i class="fa-solid fa-lightbulb text-amber-500 mr-2"></i> Petunjuk Singkat:
                        </h4>
                        <div class="space-y-3">
                            <div class="flex gap-3">
                                <div class="h-5 w-5 rounded-full bg-white border border-slate-200 text-[10px] font-bold flex items-center justify-center shrink-0 shadow-sm text-slate-500">1</div>
                                <p class="text-[11px] text-slate-600 leading-relaxed">Dapatkan <strong>Bot Token</strong> dengan membuat bot baru di <a href="https://t.me/botfather" target="_blank" class="text-sky-600 hover:underline font-bold">@BotFather</a>.</p>
                            </div>
                            <div class="flex gap-3">
                                <div class="h-5 w-5 rounded-full bg-white border border-slate-200 text-[10px] font-bold flex items-center justify-center shrink-0 shadow-sm text-slate-500">2</div>
                                <p class="text-[11px] text-slate-600 leading-relaxed">Dapatkan <strong>Chat ID</strong> pribadi Anda melalui <a href="https://t.me/userinfobot" target="_blank" class="text-sky-600 hover:underline font-bold">@userinfobot</a>.</p>
                            </div>
                            <div class="flex gap-3">
                                <div class="h-5 w-5 rounded-full bg-white border border-slate-200 text-[10px] font-bold flex items-center justify-center shrink-0 shadow-sm text-slate-500">3</div>
                                <p class="text-[11px] text-slate-600 leading-relaxed font-medium bg-amber-50 rounded px-1.5">Penting: Klik <strong>START</strong> pada bot Anda agar ia bisa mengirim pesan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Actions -->
    <div class="flex items-center justify-end bg-slate-100/50 p-6 rounded-3xl border border-slate-200/60 sticky bottom-4 z-10 backdrop-blur-md shadow-lg">
        <div class="mr-6 hidden md:block">
            <p class="text-xs text-slate-500 font-medium italic"><i class="fa-solid fa-lock mr-1"></i> Data disimpan dengan aman secara enkripsi.</p>
        </div>
        <button type="submit" class="px-10 py-3.5 bg-indigo-600 text-white rounded-2xl text-sm font-bold hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-600/30 flex items-center hover:scale-[1.02] transform transition-transform">
            <i class="fa-solid fa-floppy-disk mr-2.5"></i> Simpan Semua Perubahan
        </button>
    </div>

</form>

@endsection
