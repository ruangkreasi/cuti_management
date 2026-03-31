<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Leave;
use App\Models\LeaveBalance;
use App\Models\LeaveAdjustment;
use App\Models\User;
use App\Models\FormSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function approval()
    {
        $user = Auth::user();
        if ($user->role !== 'admin') return redirect('/dashboard');
        
        $leaves = Leave::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.approval', ['user' => $user, 'role' => $user->role, 'leaves' => $leaves, 'title' => 'Persetujuan Cuti']);
    }

    public function approve(Request $request, $id)
    {
        $admin = Auth::user();
        if ($admin->role !== 'admin') return redirect('/dashboard');
        
        $leave = Leave::with('user')->findOrFail($id);
        $statusLabel = $request->action === 'approve' ? 'Disetujui' : 'Ditolak';
        
        if ($request->action === 'approve') {
            $leave->status = 'approved';
            $balance = LeaveBalance::where('user_id', $leave->user_id)->where('year', $leave->year)->first();
            if ($balance) {
                $days = \Carbon\Carbon::parse($leave->start_date)->diffInDays(\Carbon\Carbon::parse($leave->end_date)) + 1;
                $balance->used_leave += $days;
                $balance->remaining = max(0, $balance->remaining - $days);
                $balance->save();
            }
        } elseif ($request->action === 'reject') {
            $leave->status = 'rejected';
        }
        
        $leave->save();

        // === GENERATE WHATSAPP MESSAGE ===
        $waUrl = null;
        if ($leave->user && $leave->user->phone_number) {
            $staffName = $leave->user->name;
            $startDate = \Carbon\Carbon::parse($leave->start_date)->translatedFormat('d F Y');
            $endDate = \Carbon\Carbon::parse($leave->end_date)->translatedFormat('d F Y');
            $duration = \Carbon\Carbon::parse($leave->start_date)->diffInDays(\Carbon\Carbon::parse($leave->end_date)) + 1;
            
            $text = "*Pengajuan Cuti {$statusLabel}*\n\n";
            $text .= "Halo {$staffName},\n\n";
            $text .= "Pengajuan cuti Anda tanggal {$startDate} s/d {$endDate} ({$duration} hari) telah *{$statusLabel}*.\n\n";
            $text .= "Silakan cek dashboard sistem untuk melihat detail dan mengunduh form cuti.\n\n";
            $text .= "Terima kasih.";

            $phone = preg_replace('/[^0-9]/', '', $leave->user->phone_number);
            $waUrl = "https://wa.me/{$phone}?text=" . urlencode($text);
        }
        
        return redirect('/approval')->with([
            'success' => 'Status pengajuan ' . $leave->user->name . ' berhasil diperbarui.',
            'whatsapp_url' => $waUrl
        ]);
    }

    public function pemotongan()
    {
        $user = Auth::user();
        if ($user->role !== 'admin') return redirect('/dashboard');

        $defaultLeave = (int) FormSetting::getValue('default_total_leave', '12');

        $staffList = User::orderBy('name')->get()->map(function ($s) use ($defaultLeave) {
            $balance = LeaveBalance::where('user_id', $s->id)->where('year', date('Y'))->first();
            $s->remaining = $balance->remaining ?? $defaultLeave;
            return $s;
        });

        $recentAdjustments = LeaveAdjustment::with(['user', 'creator'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.pemotongan', [
            'user' => $user,
            'role' => $user->role,
            'staffList' => $staffList,
            'recentAdjustments' => $recentAdjustments,
            'title' => 'Pemotongan Cuti',
            'defaultLeave' => $defaultLeave
        ]);
    }

    public function storePemotongan(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'admin') return redirect('/dashboard');

        $defaultLeave = (int) FormSetting::getValue('default_total_leave', '12');

        $request->validate([
            'mode' => 'required|in:individu,massal',
            'amount' => 'required|integer|min:1|max:' . $defaultLeave,
            'reason' => 'required|string|max:500',
        ]);

        $amount = (int) $request->amount;
        $reason = $request->reason;
        $count = 0;

        if ($request->mode === 'individu') {
            $request->validate(['user_id' => 'required|exists:users,id']);
            $staff = User::findOrFail($request->user_id);
            $balance = LeaveBalance::where('user_id', $staff->id)->where('year', date('Y'))->first();

            if ($balance) {
                $balance->used_leave += $amount;
                $balance->remaining = max(0, $balance->remaining - $amount);
                $balance->save();
            }

            LeaveAdjustment::create([
                'user_id' => $staff->id,
                'amount' => -$amount,
                'reason' => $reason,
                'created_by' => $user->id,
            ]);
            $count = 1;
            $msg = 'Berhasil memotong ' . $amount . ' hari cuti dari ' . $staff->name . '.';
        } else {
            // Massal
            $allStaff = User::all();
            foreach ($allStaff as $staff) {
                $balance = LeaveBalance::where('user_id', $staff->id)->where('year', date('Y'))->first();
                if ($balance) {
                    $balance->used_leave += $amount;
                    $balance->remaining = max(0, $balance->remaining - $amount);
                    $balance->save();
                }

                LeaveAdjustment::create([
                    'user_id' => $staff->id,
                    'amount' => -$amount,
                    'reason' => '[MASSAL] ' . $reason,
                    'created_by' => $user->id,
                ]);
                $count++;
            }
            $msg = 'Berhasil memotong ' . $amount . ' hari cuti dari ' . $count . ' staff secara massal.';
        }

        return redirect('/pemotongan')->with('success', $msg);
    }

    public function staffMonitoring()
    {
        $user = Auth::user();
        if ($user->role !== 'admin') return redirect('/dashboard');

        $defaultLeave = (int) FormSetting::getValue('default_total_leave', '12');

        $staffList = \App\Models\User::orderBy('name')
            ->get()
            ->map(function ($staff) use ($defaultLeave) {
                $balance = LeaveBalance::where('user_id', $staff->id)
                    ->where('year', date('Y'))
                    ->first();

                $leaveStats = Leave::where('user_id', $staff->id)
                    ->where('year', date('Y'))
                    ->selectRaw("
                        COUNT(*) as total_requests,
                        SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_count,
                        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                        SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected_count,
                        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_count
                    ")
                    ->first();

                $staff->balance = $balance;
                $staff->leave_stats = $leaveStats;
                return $staff;
            });

        return view('admin.staff_monitoring', [
            'user' => $user,
            'role' => $user->role,
            'staffList' => $staffList,
            'title' => 'Kelola Data Staff',
            'defaultLeave' => $defaultLeave,
            'resetMonth' => FormSetting::getValue('leave_reset_month', '03'),
            'resetDay' => FormSetting::getValue('leave_reset_day', '31'),
        ]);
    }

    public function staffDetail($id)
    {
        $user = Auth::user();
        if ($user->role !== 'admin') return redirect('/dashboard');

        $staff = \App\Models\User::findOrFail($id);
        $balance = LeaveBalance::where('user_id', $staff->id)->where('year', date('Y'))->first();
        $leaves = Leave::where('user_id', $staff->id)->orderBy('created_at', 'desc')->get();

        return view('admin.staff_detail', [
            'user' => $user,
            'role' => $user->role,
            'staff' => $staff,
            'balance' => $balance,
            'leaves' => $leaves,
            'title' => 'Detail Staff - ' . $staff->name,
            'defaultLeave' => (int) FormSetting::getValue('default_total_leave', '12'),
            'resetMonth' => FormSetting::getValue('leave_reset_month', '03'),
            'resetDay' => FormSetting::getValue('leave_reset_day', '31'),
        ]);
    }

    public function createStaff(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'admin') return redirect('/dashboard');

        $request->validate([
            'nik' => 'required|unique:users,nik',
            'name' => 'required|string|max:255',
            'initial_code' => 'required|unique:users,initial_code|max:5',
            'email' => 'nullable|email|unique:users,email',
            'department' => 'nullable|string',
            'phone_number' => 'required|string',
            'role' => 'required|in:user,admin',
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'unique' => ':attribute sudah terdaftar di sistem.',
            'max' => ':attribute maksimal :max karakter.',
            'email' => 'Format email tidak valid.'
        ], [
            'nik' => 'NIK',
            'name' => 'Nama',
            'initial_code' => 'Inisial',
            'phone_number' => 'Nomor WhatsApp',
            'role' => 'Role'
        ]);

        $user = User::create([
            'nik' => $request->nik,
            'name' => $request->name,
            'initial_code' => strtoupper($request->initial_code),
            'email' => $request->email,
            'department' => $request->department,
            'phone_number' => $request->phone_number,
            'role' => $request->role,
            'password' => \Illuminate\Support\Facades\Hash::make('1234'),
        ]);

        // Auto-create leave balance for current year
        $defaultTotal = (int) FormSetting::getValue('default_total_leave', '12');
        $resetMonth = FormSetting::getValue('leave_reset_month', '03');
        $resetDay = FormSetting::getValue('leave_reset_day', '31');
        $expiredDate = (date('Y') + 1) . '-' . $resetMonth . '-' . $resetDay;

        LeaveBalance::create([
            'user_id' => $user->id,
            'year' => date('Y'),
            'total_leave' => $defaultTotal,
            'used_leave' => 0,
            'remaining' => $defaultTotal,
            'expired_at' => $expiredDate,
        ]);

        $roleLabel = $request->role === 'admin' ? 'Admin' : 'Staff';
        return redirect('/staff')->with('success', 'Akun ' . $roleLabel . ' "' . $user->name . '" berhasil dibuat dengan password default: 1234');
    }

    public function resetPassword($id)
    {
        $user = Auth::user();
        if ($user->role !== 'admin') return redirect('/dashboard');

        $staff = User::findOrFail($id);
        
        // Prevent resetting admin's own password through this route
        if ($staff->role === 'admin') {
            return redirect('/staff')->with('error', 'Tidak dapat mereset password akun admin melalui fitur ini.');
        }

        $staff->password = \Illuminate\Support\Facades\Hash::make('1234');
        $staff->save();

        return redirect('/staff/' . $id)->with('success', 'Password berhasil direset ke "1234".');
    }

    public function updateStaff(Request $request, $id)
    {
        $admin = Auth::user();
        if ($admin->role !== 'admin') return redirect('/dashboard');

        $staff = User::findOrFail($id);

        $request->validate([
            'nik' => 'required|unique:users,nik,' . $id,
            'name' => 'required|string|max:255',
            'initial_code' => 'required|unique:users,initial_code,' . $id . '|max:5',
            'email' => 'nullable|email|unique:users,email,' . $id,
            'department' => 'nullable|string',
            'phone_number' => 'required|string',
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'unique' => ':attribute sudah terdaftar di sistem.',
            'max' => ':attribute maksimal :max karakter.',
            'email' => 'Format email tidak valid.'
        ], [
            'nik' => 'NIK',
            'name' => 'Nama',
            'initial_code' => 'Inisial',
            'phone_number' => 'Nomor WhatsApp'
        ]);

        $staff->update([
            'nik' => $request->nik,
            'name' => $request->name,
            'initial_code' => strtoupper($request->initial_code),
            'email' => $request->email,
            'department' => $request->department,
            'phone_number' => $request->phone_number
        ]);

        return redirect('/staff/' . $id)->with('success', 'Data staff berhasil diperbarui.');
    }

    public function deleteStaff($id)
    {
        $admin = Auth::user();
        if ($admin->role !== 'admin') return redirect('/dashboard');
        
        // Prevent admin from deleting themselves
        if ($admin->id == $id) {
            return redirect('/staff')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $staff = User::findOrFail($id);
        $staffName = $staff->name;

        DB::transaction(function() use ($staff) {
            // Delete associated records
            Leave::where('user_id', $staff->id)->delete();
            LeaveBalance::where('user_id', $staff->id)->delete();
            LeaveAdjustment::where('user_id', $staff->id)->delete();
            
            // Delete signature file if exists
            if ($staff->signature_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($staff->signature_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($staff->signature_path);
            }

            $staff->delete();
        });

        return redirect('/staff')->with('success', 'Akun staff "' . $staffName . '" berhasil dihapus.');
    }
}
