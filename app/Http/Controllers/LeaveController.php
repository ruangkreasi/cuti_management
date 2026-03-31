<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Leave;
use App\Models\LeaveBalance;

class LeaveController extends Controller
{
    public function pengajuan()
    {
        $user = Auth::user();
        $defaultLeave = (int) \App\Models\FormSetting::getValue('default_total_leave', '12');
        
        $balance = LeaveBalance::where('user_id', $user->id)->where('year', date('Y'))->first();
        if (!$balance) {
            $resetMonth = \App\Models\FormSetting::getValue('leave_reset_month', '03');
            $resetDay = \App\Models\FormSetting::getValue('leave_reset_day', '31');
            $expiredDate = (date('Y') + 1) . '-' . $resetMonth . '-' . $resetDay;

            $balance = LeaveBalance::create([
                'user_id' => $user->id,
                'year' => date('Y'),
                'total_leave' => $defaultLeave,
                'used_leave' => 0,
                'remaining' => $defaultLeave,
                'expired_at' => $expiredDate
            ]);
        }

        return view('cuti.pengajuan', ['user' => $user, 'role' => $user->role, 'balance' => $balance, 'title' => 'Pengajuan Cuti']);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'start_dates'   => 'required|array|min:1',
            'start_dates.*' => 'required|date',
            'end_dates'     => 'required|array|min:1',
            'end_dates.*'   => 'required|date',
            'reasons'       => 'required|array|min:1',
            'reasons.*'     => 'required|string',
            'attachment'    => 'required|file|mimes:pdf,jpg,png,jpeg|max:2048'
        ]);

        $filePath = null;
        if ($request->hasFile('attachment')) {
            $filePath = $request->file('attachment')->store('attachments', 'public');
        }

        // Build date ranges array with per-row reasons
        $dateRanges = [];
        $totalDays = 0;
        foreach ($request->start_dates as $i => $startDate) {
            $days = \Carbon\Carbon::parse($startDate)->diffInDays(\Carbon\Carbon::parse($request->end_dates[$i])) + 1;
            $totalDays += $days;
            $dateRanges[] = [
                'start_date' => $startDate,
                'end_date'   => $request->end_dates[$i],
                'reason'     => $request->reasons[$i],
            ];
        }

        $leave = Leave::create([
            'user_id'     => $user->id,
            'start_date'  => $dateRanges[0]['start_date'],
            'end_date'    => $dateRanges[0]['end_date'],
            'date_ranges' => $dateRanges,
            'reason'      => $dateRanges[0]['reason'],
            'year'        => date('Y'),
            'status'      => 'pending',
            'file_path'   => $filePath,
        ]);

        // === NOTIFIKASI TELEGRAM ===
        try {
            $cfg = \App\Models\FormSetting::allAsArray();
            $token = $cfg['telegram_bot_token'] ?? null;
            $chatId = $cfg['telegram_chat_id'] ?? null;

            if ($token && $chatId) {
                $start = \Carbon\Carbon::parse($leave->start_date)->translatedFormat('d F Y');
                $end = \Carbon\Carbon::parse($leave->end_date)->translatedFormat('d F Y');

                // === AMBIL JADWAL ROSTER UNTUK HARI TERSEBUT ===
                $rosterInfo = "";
                $daySchedule = \App\Models\Schedule::with('user')
                    ->where('date', $leave->start_date)
                    ->get()
                    ->groupBy('shift');

                if ($daySchedule->count() > 0) {
                    $rosterInfo .= "\n🗓️ *PETUGAS HARI TERSEBUT ({$start}):*\n";
                    $shiftNames = ['P' => '🌅 Pagi', 'S' => '☀️ Siang', 'M' => '🌙 Malam', 'Mid' => '🏢 Middle'];
                    foreach ($shiftNames as $code => $label) {
                        if (isset($daySchedule[$code])) {
                            $names = $daySchedule[$code]->map(function($s) {
                                return $s->user->name . " (" . ($s->user->initial_code ?? '?') . ")";
                            })->implode(', ');
                            $rosterInfo .= "{$label}: {$names}\n";
                        }
                    }
                }

                // === CEK SIAPA YANG SUDAH CUTI (APPROVED) ===
                $othersApproved = \App\Models\Leave::with('user')
                    ->where('status', 'approved')
                    ->where('id', '!=', $leave->id)
                    ->where(function($q) use ($leave) {
                        $q->where('start_date', '<=', $leave->start_date)
                          ->where('end_date', '>=', $leave->start_date);
                    })
                    ->get();

                $leaveInfo = "\nℹ️ *STATUS CUTI LAINNYA:*";
                if ($othersApproved->count() > 0) {
                    $names = $othersApproved->map(function($l) {
                        return $l->user->name . " (" . ($l->user->initial_code ?? '?') . ")";
                    })->implode(', ');
                    $leaveInfo .= "\n🌴 *SUDAH CUTI:* {$names}\n";
                } else {
                    $leaveInfo .= "\n✅ *BELUM ADA YANG CUTI*\n";
                }

                $msg = "🔔 *PENGAJUAN CUTI BARU*\n\n";
                $msg .= "👤 *Nama:* " . $user->name . " (NIK: " . ($user->nik ?? '-') . ")\n";
                $msg .= "📅 *Durasi:* " . $totalDays . " Hari\n";
                $msg .= "🗓️ *Tanggal:* " . ($totalDays == 1 ? $start : $start . " s/d " . $end) . "\n";
                $msg .= "📂 *Alasan:* " . ($leave->reason ?? '-') . "\n";
                $msg .= $rosterInfo;
                $msg .= $leaveInfo;
                $msg .= "\n🔗 _Silakan cek dashboard untuk detailnya._";

                $chatIds = explode(',', $chatId);
                foreach ($chatIds as $id) {
                    $id = trim($id);
                    if ($id) {
                        \Illuminate\Support\Facades\Http::withoutVerifying()->post("https://api.telegram.org/bot{$token}/sendMessage", [
                            'chat_id' => $id,
                            'text' => $msg,
                            'parse_mode' => 'Markdown',
                            'reply_markup' => [
                                'inline_keyboard' => [
                                    [
                                        ['text' => '✅ Setujui', 'callback_data' => 'confirm_approve:' . $leave->id],
                                        ['text' => '❌ Tolak', 'callback_data' => 'confirm_reject:' . $leave->id]
                                    ]
                                ]
                            ]
                        ]);
                    }
                }
            }
        } catch (\Exception $e) {
            // Biarkan lanjut jika telegram gagal agar user tetap bisa submit
            \Illuminate\Support\Facades\Log::error("Telegram Alert Failed: " . $e->getMessage());
        }

        return redirect('/riwayat')->with('success', 'Pengajuan cuti berhasil dikirim dan menunggu persetujuan.');
    }

    public function cetakDraft(Request $request)
    {
        // Parse date_ranges from JSON query param
        $dateRanges = json_decode($request->date_ranges, true) ?: [
            ['start_date' => $request->start_date, 'end_date' => $request->end_date]
        ];

        $leave = new Leave();
        $leave->start_date = $dateRanges[0]['start_date'];
        $leave->end_date = $dateRanges[0]['end_date'];
        $leave->date_ranges = $dateRanges;
        $leave->reason = $request->reason;
        $leave->status = 'pending';
        $leave->created_at = now();
        $leave->updated_at = now();
        $leave->user_id = Auth::id();
        $leave->setRelation('user', Auth::user());
        return view('cuti.cetak_form', ['leave' => $leave]);
    }

    public function cetak($id)
    {
        $leave = Leave::with('user')->findOrFail($id);
        if (Auth::user()->role !== 'admin' && Auth::user()->id !== $leave->user_id) {
            return redirect('/dashboard')->with('error', 'Akses ditolak.');
        }
        return view('cuti.cetak_form', ['leave' => $leave]);
    }

    public function riwayat()
    {
        $user = Auth::user();
        $leaves = Leave::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
        return view('cuti.riwayat', ['user' => $user, 'role' => $user->role, 'leaves' => $leaves, 'title' => 'Riwayat Cuti']);
    }

    public function cancel($id)
    {
        $user = Auth::user();
        $leave = Leave::where('id', $id)->where('user_id', $user->id)->firstOrFail();

        // Only allow cancellation of pending leaves
        if ($leave->status !== 'pending') {
            return redirect('/riwayat')->with('error', 'Hanya pengajuan berstatus "Menunggu" yang dapat dibatalkan.');
        }

        // Change status to cancelled
        $leave->status = 'cancelled';
        $leave->save();

        return redirect('/riwayat')->with('success', 'Pengajuan cuti berhasil dibatalkan. Anda dapat mengajukan cuti baru.');
    }
}
