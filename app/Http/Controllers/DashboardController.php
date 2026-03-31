<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Leave;
use App\Models\LeaveBalance;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $defaultLeave = (int) \App\Models\FormSetting::getValue('default_total_leave', '12');

        // Personal Balance Logic (for both Admin and User)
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
        $recent_leaves = Leave::where('user_id', $user->id)->orderBy('created_at', 'desc')->take(5)->get();

        if ($user->role === 'admin') {
            $all_leaves = Leave::with('user')->orderBy('created_at', 'desc')->take(10)->get();
            return view('dashboard', [
                'user' => $user, 
                'role' => $user->role, 
                'leaves' => $all_leaves, 
                'balance' => $balance,
                'recent_leaves' => $recent_leaves,
                'title' => 'Dashboard'
            ]);
        }
        
        $balance = LeaveBalance::where('user_id', $user->id)->where('year', date('Y'))->first();
        if (!$balance) {
            $balance = LeaveBalance::create([
                'user_id' => $user->id,
                'year' => date('Y'),
                'total_leave' => 12,
                'used_leave' => 0,
                'remaining' => 12,
                'expired_at' => date('Y') + 1 . '-03-31'
            ]);
        }
        $recent_leaves = Leave::where('user_id', $user->id)->orderBy('created_at', 'desc')->take(5)->get();
        
        return view('dashboard', [
            'user' => $user, 
            'role' => $user->role, 
            'balance' => $balance, 
            'recent_leaves' => $recent_leaves, 
            'title' => 'Dashboard'
        ]);
    }
}
