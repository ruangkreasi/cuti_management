<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\LeaveBalance;
use App\Models\FormSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class TelegramController extends Controller
{
    public function handleWebhook(Request $request, $token)
    {
        // 1. Validasi Token (Basic Security)
        $cfg = FormSetting::allAsArray();
        $botToken = $cfg['telegram_bot_token'] ?? null;
        
        if ($token !== md5($botToken)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $input = $request->all();
        
        if (!isset($input['callback_query'])) {
            return response()->json(['message' => 'No callback query']);
        }

        $callbackQuery = $input['callback_query'];
        $data = $callbackQuery['data']; // Format: action:ID
        $chatId = $callbackQuery['message']['chat']['id'];
        $messageId = $callbackQuery['message']['message_id'];
        $userTgId = $callbackQuery['from']['id'];

        // 2. Keamanan: Cek Chat ID Admin
        $allowedChatIds = explode(',', $cfg['telegram_chat_id'] ?? '');
        if (!in_array($userTgId, array_map('trim', $allowedChatIds))) {
            $this->answerCallback($botToken, $callbackQuery['id'], "❌ Maaf, Anda tidak memiliki akses.");
            return response()->json(['message' => 'Forbidden']);
        }

        // 3. Parse Data (pisahkan action dan id)
        if (!str_contains($data, ':')) return response()->json(['message' => 'Invalid data']);
        list($action, $leaveId) = explode(':', $data);
        $leave = Leave::with('user')->find($leaveId);

        if (!$leave) {
            $this->answerCallback($botToken, $callbackQuery['id'], "❌ Data tidak ditemukan.");
            return response()->json(['message' => 'Not found']);
        }

        // === LOGIKA BARU: KONFIRMASI (INTERMEDIATE STEP) ===
        if ($action === 'confirm_approve' || $action === 'confirm_reject') {
            $intent = $action === 'confirm_approve' ? 'MENYETUJUI' : 'MENOLAK';
            $finalAction = $action === 'confirm_approve' ? 'approve' : 'reject';
            $btnColor = $action === 'confirm_approve' ? '✅' : '❌';
            
            $confirmText = $callbackQuery['message']['text'] . "\n\n❓ *KONFIRMASI:* Yakin ingin {$intent} pengajuan ini?";
            $keyboard = [
                'inline_keyboard' => [
                    [
                        ['text' => "{$btnColor} YA, Lanjutkan", 'callback_data' => "{$finalAction}:{$leaveId}"],
                        ['text' => "🔙 Batal", 'callback_data' => "back:{$leaveId}"]
                    ]
                ]
            ];

            $this->editMessage($botToken, $chatId, $messageId, $confirmText, $keyboard);
            $this->answerCallback($botToken, $callbackQuery['id'], "Silakan konfirmasi...");
            return response()->json(['success' => true]);
        }

        // === LOGIKA BARU: KEMBALI (BACK) ===
        if ($action === 'back') {
            // Re-render original keyboard (Tanpa teks konfirmasi tambahan)
            $text = explode("\n\n❓", $callbackQuery['message']['text'])[0]; // Ambil teks asli
            $keyboard = [
                'inline_keyboard' => [
                    [
                        ['text' => '✅ Setujui', 'callback_data' => "confirm_approve:{$leaveId}"],
                        ['text' => '❌ Tolak', 'callback_data' => "confirm_reject:{$leaveId}"]
                    ]
                ]
            ];
            $this->editMessage($botToken, $chatId, $messageId, $text, $keyboard);
            return response()->json(['success' => true]);
        }

        // 4. EKSEKUSI FINAL (Approve/Reject)
        if ($leave->status !== 'pending') {
            $this->answerCallback($botToken, $callbackQuery['id'], "⚠️ Pengajuan ini sudah diproses sebelumnya.");
            return response()->json(['message' => 'Already processed']);
        }

        $statusLabel = "";
        if ($action === 'approve') {
            $leave->status = 'approved';
            $statusLabel = "✅ DISETUJUI";
            
            // Update Saldo (Sama dengan logika AdminController)
            $balance = LeaveBalance::where('user_id', $leave->user_id)
                ->where('year', $leave->year)
                ->first();
            if ($balance) {
                $days = Carbon::parse($leave->start_date)->diffInDays(Carbon::parse($leave->end_date)) + 1;
                $balance->used_leave += $days;
                $balance->remaining = max(0, $balance->remaining - $days);
                $balance->save();
            }
        } elseif ($action === 'reject') {
            $leave->status = 'rejected';
            $statusLabel = "❌ DITOLAK";
        }

        $leave->save();

        // 5. Beri feedback di Bot (Hapus tombol setelah selesai)
        $textOnly = explode("\n\n❓", $callbackQuery['message']['text'])[0];
        $updatedText = $textOnly . "\n\n---\n⚡ *STATUS AKHIR:* {$statusLabel}\n👤 *Diproses oleh:* @" . ($callbackQuery['from']['username'] ?? $callbackQuery['from']['first_name']);

        $this->editMessage($botToken, $chatId, $messageId, $updatedText, ['inline_keyboard' => []]);
        $this->answerCallback($botToken, $callbackQuery['id'], "Berhasil diproses!");

        return response()->json(['success' => true]);
    }

    private function answerCallback($token, $callbackId, $text)
    {
        Http::withoutVerifying()->post("https://api.telegram.org/bot{$token}/answerCallbackQuery", [
            'callback_query_id' => $callbackId,
            'text' => $text,
            'show_alert' => false
        ]);
    }

    private function editMessage($token, $chatId, $messageId, $text, $keyboard = [])
    {
        Http::withoutVerifying()->post("https://api.telegram.org/bot{$token}/editMessageText", [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'text' => $text,
            'parse_mode' => 'Markdown',
            'reply_markup' => $keyboard
        ]);
    }
}
