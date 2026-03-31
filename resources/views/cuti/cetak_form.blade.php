<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Permohonan Cuti - {{ $leave->user ? $leave->user->name : 'Draft' }} - {{ \Carbon\Carbon::parse($leave->created_at)->translatedFormat('d F Y') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; margin: 0; padding: 0; }
            @page { size: A4 portrait; margin: 12mm 15mm; }
            .no-print { display: none !important; }
            .page { box-shadow: none; margin: 0; padding: 0; width: auto; min-height: auto; }
        }
        body { background: #e5e7eb; }
        .page {
            background: white;
            width: 210mm;
            min-height: 297mm;
            max-height: 297mm;
            overflow: hidden;
            margin: 2rem auto;
            padding: 15mm 15mm;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            font-family: 'Times New Roman', 'Georgia', Times, serif;
            color: #111;
            font-size: 11.5pt;
            line-height: 1.6;
        }
        .table-border { border-collapse: collapse; }
        .table-border th, .table-border td { border: 1.5px solid #222; padding: 6px 10px; }
        .label-col { width: 160px; vertical-align: top; }
        .sep-col   { width: 14px; text-align: center; vertical-align: top; }
    </style>
</head>
<body>

@php
    // Pull dynamic settings from DB
    $cfg = \App\Models\FormSetting::allAsArray();
    $companyName   = $cfg['company_name']      ?? 'PT. ADMINISTRASI MEDIKA';
    $logoText      = $cfg['company_logo_text']  ?? 'AdMedika';
    $tagline       = $cfg['company_tagline']    ?? 'preferred healthcare partner';
    $subtitle      = $cfg['company_subtitle']   ?? 'by Telkom Indonesia';
    $nomorPrefix   = $cfg['nomor_prefix']       ?? '/CT-HR/';
    $approvedBy    = $cfg['approved_by']        ?? '-';
    $knownBy       = $cfg['known_by']           ?? '-';

    $formYear   = \Carbon\Carbon::parse($leave->created_at)->format('Y');
    $formDate   = \Carbon\Carbon::parse($leave->created_at)->translatedFormat('d F Y');

    // Build date ranges array (backward compat: use start_date/end_date if no date_ranges)
    $ranges = $leave->date_ranges;
    if (empty($ranges)) {
        $ranges = [['start_date' => $leave->start_date, 'end_date' => $leave->end_date]];
    }

    // Calculate total days
    $totalDays = 0;
    foreach ($ranges as &$r) {
        $r['days'] = \Carbon\Carbon::parse($r['start_date'])->diffInDays(\Carbon\Carbon::parse($r['end_date'])) + 1;
        $r['start_fmt'] = \Carbon\Carbon::parse($r['start_date'])->format('d/m/Y');
        $r['end_fmt']   = \Carbon\Carbon::parse($r['end_date'])->format('d/m/Y');
        $totalDays += $r['days'];
    }
    unset($r);

    $bal  = \App\Models\LeaveBalance::where('user_id', $leave->user_id)->where('year', $formYear)->first();
    $user = $leave->user;
@endphp

<!-- Print Button -->
<div class="fixed top-4 right-4 no-print flex gap-3 z-50">
    <button onclick="window.print()" class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg shadow-lg font-semibold text-sm hover:bg-indigo-700 transition-colors cursor-pointer" style="font-family: Arial, sans-serif;">
        🖨️ Cetak / Simpan PDF
    </button>
</div>

<div class="page">

    <!-- ========== HEADER ========== -->
    <div class="flex justify-between items-start mb-6">
        <div class="pt-2">
            <h1 class="font-bold text-[15pt] tracking-wide uppercase">{{ $companyName }}</h1>
        </div>
        <div class="text-right flex flex-col items-end">
            <img src="/images/admedika_logo.png" alt="AdMedika Logo" class="max-w-[110px] h-auto object-contain">
        </div>
    </div>

    <hr class="border-t-2 border-black mb-6">

    <!-- ========== TITLE ========== -->
    <div class="text-center mb-8">
        <h2 class="font-bold text-[14pt] underline decoration-2 underline-offset-4 tracking-wide">PERMOHONAN CUTI TAHUNAN</h2>
        <p class="text-[12pt] font-bold mt-1.5">Nomor : ___{{ $nomorPrefix }}___/{{ $formYear }}</p>
    </div>

    <!-- ========== DATA PEMOHON ========== -->
    <table class="w-full mb-6 text-[12pt]">
        <tr>
            <td class="label-col py-1">Nama</td>
            <td class="sep-col">:</td>
            <td class="font-semibold">{{ $user ? $user->name : '-' }}</td>
        </tr>
        <tr>
            <td class="py-1">NIK</td>
            <td class="sep-col">:</td>
            <td>{{ $user->nik ?? '-' }}</td>
        </tr>
        <tr>
            <td class="py-1">Departemen</td>
            <td class="sep-col">:</td>
            <td>{{ $user->department ?? '-' }}</td>
        </tr>
        <tr>
            <td class="py-1">Tgl. Permohonan</td>
            <td class="sep-col">:</td>
            <td>{{ $formDate }}</td>
        </tr>
    </table>

    <!-- ========== TABEL CUTI ========== -->
    <table class="w-full mb-6 table-border text-center text-[10.5pt]">
        <thead>
            <tr class="bg-gray-50">
                <th rowspan="2" class="w-[85px] py-1.5 font-bold">LAMA<br>CUTI</th>
                <th colspan="2" class="py-1.5 font-bold">TANGGAL</th>
                <th rowspan="2" class="w-[260px] py-1.5 font-bold">ALASAN CUTI</th>
            </tr>
            <tr class="bg-gray-50">
                <th class="w-[120px] py-1.5 font-bold">Mulai</th>
                <th class="w-[120px] py-1.5 font-bold">Sampai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ranges as $idx => $range)
            <tr>
                <td class="py-4 align-middle font-semibold">{{ $range['days'] }} Hari</td>
                <td class="py-4 align-middle">{{ $range['start_fmt'] }}</td>
                <td class="py-4 align-middle">{{ $range['end_fmt'] }}</td>
                <td class="py-4 align-top px-3 text-left">{{ $range['reason'] ?? $leave->reason ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- ========== TANDA TANGAN ========== -->
    <div class="flex justify-between text-center text-[10.5pt] mb-3 px-2">
        <!-- Disetujui -->
        <div class="w-[160px]">
            <p class="font-bold mb-[55px]">Disetujui,</p>
            <p class="font-bold border-t border-black pt-1">( {{ $approvedBy }} )</p>
        </div>

        <!-- Mengetahui -->
        <div class="w-[160px]">
            <p class="font-bold mb-[55px]">Mengetahui,</p>
            <p class="font-bold border-t border-black pt-1">( {{ $knownBy }} )</p>
        </div>

        <!-- Pemohon -->
        <div class="w-[160px] flex flex-col items-center">
            <p class="font-bold mb-2 w-full">Pemohon,</p>
            <div class="h-[45px] flex items-center justify-center mb-1 w-full">
                @if($user && $user->signature_path)
                <img src="/storage/{{ $user->signature_path }}" class="max-h-[55px] max-w-[140px] object-contain" style="mix-blend-mode: multiply;" alt="TTD">
                @else
                <span class="text-[9pt] text-gray-400 italic" style="font-family: Arial, sans-serif;">(Belum ada TTD)</span>
                @endif
            </div>
            <p class="font-bold border-t border-black pt-1 w-full">( {{ $user ? $user->name : '-' }} )</p>
        </div>
    </div>

    <!-- ========== VERIFIKATOR ADMIN ========== -->
    @if($leave->status === 'approved')
    @php $admin = \App\Models\User::where('role', 'admin')->first(); @endphp
    <div class="flex justify-end text-center text-[10pt] mb-6 mt-2 pr-4">
        <div class="w-[200px] flex flex-col items-center p-3">
            <p class="font-bold text-[8pt] uppercase mb-1.5 tracking-wide">Sudah dicek oleh:</p>
            <div class="h-[45px] flex items-center justify-center mb-1 w-full">
                @if($admin && $admin->signature_path)
                <img src="/storage/{{ $admin->signature_path }}" class="max-h-[42px] max-w-[130px] object-contain" style="mix-blend-mode: multiply;" alt="TTD Admin">
                @else
                <span class="text-[8pt] text-gray-400 italic" style="font-family: Arial, sans-serif;">TTD Validasi Sistem</span>
                @endif
            </div>
            <p class="font-bold text-[10pt]">( {{ $admin ? $admin->name : 'Admin' }} )</p>
            <p class="text-[8pt] text-gray-600 mt-0.5" style="font-family: Arial, sans-serif;">Tgl Validasi: {{ \Carbon\Carbon::parse($leave->updated_at)->translatedFormat('d F Y') }}</p>
        </div>
    </div>
    @endif

    <!-- ========== CATATAN KARYAWAN ========== -->
    <div class="text-[10.5pt] mt-4">
        <p class="underline font-bold mb-2 text-[11pt]">Catatan Karyawan</p>
        <table class="w-[420px]">
            <tr>
                <td class="w-[180px] py-0.5">Tanggal Masuk</td>
                <td class="w-[14px] text-center">:</td>
                <td>{{ $user && $user->join_date ? \Carbon\Carbon::parse($user->join_date)->translatedFormat('d F Y') : '-' }}</td>
            </tr>
            <tr>
                <td class="py-0.5">Jumlah Hak Cuti Tahun {{ $formYear }}</td>
                <td class="text-center">:</td>
                <td>{{ $bal ? $bal->total_leave : '12' }} (hari)</td>
            </tr>
            <tr>
                <td class="py-0.5">Cuti yang Sudah diambil</td>
                <td class="text-center">:</td>
                <td>{{ $bal ? $bal->used_leave : '0' }} (hari)</td>
            </tr>
            <tr>
                <td class="py-0.5">Cuti yang Akan diambil</td>
                <td class="text-center">:</td>
                <td>{{ $totalDays }} (hari)</td>
            </tr>
            <tr>
                <td class="py-0.5">Sisa Cuti Terakhir</td>
                <td class="text-center">:</td>
                <td>{{ $bal ? $bal->remaining : '12' }} ({{ $formYear }})</td>
            </tr>
        </table>
    </div>

</div>

</body>
</html>
