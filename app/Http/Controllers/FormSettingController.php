<?php

namespace App\Http\Controllers;

use App\Models\FormSetting;
use App\Models\LeaveBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FormSettingController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }
        $settings = FormSetting::allAsArray();
        return view('admin.form_settings', compact('settings'));
    }

    public function update(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        // Handle logo file upload
        if ($request->hasFile('company_logo')) {
            $request->validate(['company_logo' => 'image|max:2048']);
            $file = $request->file('company_logo');
            $file->move(public_path('images'), 'admedika_logo.png');
        }

        $keys = [
            'company_name', 'nomor_prefix', 'approved_by', 'known_by',
            'telegram_bot_token', 'telegram_chat_id',
            'default_total_leave', 'leave_reset_month', 'leave_reset_day',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                FormSetting::updateOrCreate(
                    ['setting_key' => $key],
                    ['setting_value' => $request->input($key)]
                );
            }
        }

        if ($request->has('sync_all')) {
            return $this->syncBalances();
        }

        return redirect('/form-settings')->with('success', 'Pengaturan formulir berhasil disimpan.');
    }

    public function testTelegram()
    {
        $cfg = FormSetting::allAsArray();
        $token = $cfg['telegram_bot_token'] ?? null;
        $chatId = $cfg['telegram_chat_id'] ?? null;

        if (!$token || !$chatId) {
            return redirect('/form-settings')->with('error', 'Token atau Chat ID belum diisi. Silakan simpan pengaturan terlebih dahulu.');
        }

        try {
            $chatIds = explode(',', $chatId);
            $successCount = 0;
            $errors = [];

            foreach ($chatIds as $id) {
                $id = trim($id);
                if (!$id) continue;

                $response = \Illuminate\Support\Facades\Http::withoutVerifying()->post("https://api.telegram.org/bot{$token}/sendMessage", [
                    'chat_id' => $id,
                    'text' => "✅ *TEST KONEKSI BERHASIL*\n\nJika Anda menerima pesan ini, berarti pengaturan Bot Telegram di aplikasi Cuti sudah benar. 👍\n\n_Waktu: " . now()->format('H:i:s') . "_\n_Chat ID: " . $id . "_",
                    'parse_mode' => 'Markdown'
                ]);

                if ($response->successful()) {
                    $successCount++;
                } else {
                    $errors[] = $id . ": " . ($response->json('description') ?? 'Gagal');
                }
            }

            if ($successCount > 0) {
                $msg = "Berhasil mengirim test ke " . $successCount . " Chat ID.";
                if (count($errors) > 0) {
                    $msg .= " Namun ada error pada: " . implode(', ', $errors);
                }
                return redirect('/form-settings')->with('success', $msg);
            } else {
                return redirect('/form-settings')->with('error', 'Gagal mengirim test. Error: ' . implode(', ', $errors));
            }
        } catch (\Exception $e) {
            return redirect('/form-settings')->with('error', 'Kesalahan Sistem: ' . $e->getMessage());
        }
    }

    public function syncBalances()
    {
        $defaultTotal = (int) FormSetting::getValue('default_total_leave', '12');
        $resetMonth = FormSetting::getValue('leave_reset_month', '03');
        $resetDay = FormSetting::getValue('leave_reset_day', '31');
        $expiredDate = (date('Y') + 1) . '-' . $resetMonth . '-' . $resetDay;

        $balances = \App\Models\LeaveBalance::where('year', date('Y'))->get();

        foreach ($balances as $balance) {
            $balance->total_leave = $defaultTotal;
            $balance->remaining = $defaultTotal - $balance->used_leave;
            $balance->expired_at = $expiredDate;
            $balance->save();
        }

        return redirect('/form-settings')->with('success', 'Berhasil menyinkronkan data cuti ' . $balances->count() . ' staff sesuai pengaturan terbaru.');
    }
}
