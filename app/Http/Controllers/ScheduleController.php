<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $month = $request->get('month', date('m'));
        $date = Carbon::parse(sprintf('%04d-%02d-01', $year, $month));
        
        $daysInMonth = $date->daysInMonth;
        $staff = User::where('role', '!=', 'admin_only')->orderBy('name')->get(); // Get all staff
        
        // Load existing schedules for this month
        $schedules = Schedule::with('user')
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get()
            ->groupBy(function($q) {
                return Carbon::parse($q->date)->format('j'); // Group by day of month (1-31)
            });

        // Initialize empty roster
        $roster = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $roster[$i] = [
                'P' => [],
                'S' => [],
                'M' => [],
                'Mid' => []
            ];
            
            if (isset($schedules[$i])) {
                foreach ($schedules[$i] as $s) {
                    $roster[$i][$s->shift][] = [
                        'id' => $s->user_id,
                        'name' => $s->user->name,
                        'initial' => $s->user->initial_code
                    ];
                }
            }
        }

        return view('admin.schedules', [
            'year' => $year,
            'month' => $month,
            'daysInMonth' => $daysInMonth,
            'staff' => $staff,
            'roster' => $roster,
            'title' => 'Jadwal Bulanan'
        ]);
    }

    public function save(Request $request)
    {
        $year = $request->input('year');
        $month = $request->input('month');
        $daysData = $request->input('days', []);

        DB::transaction(function() use ($year, $month, $daysData) {
            foreach ($daysData as $day => $shifts) {
                $date = Carbon::createFromDate($year, $month, $day)->format('Y-m-d');
                
                // Clear existing for this day
                Schedule::where('date', $date)->delete();

                foreach ($shifts as $shiftType => $userIds) {
                    if (empty($userIds)) continue;
                    
                    $ids = is_array($userIds) ? $userIds : explode(',', $userIds);
                    foreach ($ids as $userId) {
                        if (empty($userId)) continue;
                        Schedule::create([
                            'user_id' => $userId,
                            'date' => $date,
                            'shift' => $shiftType
                        ]);
                    }
                }
            }
        });

        return response()->json(['success' => true]);
    }

    public function getStaffMapping()
    {
        return User::select('id', 'name', 'initial_code')
            ->orderBy('name')
            ->get();
    }

    public function updateInitials(Request $request)
    {
        $data = $request->input('initials', []);
        $cleanData = [];
        $tempInitials = [];

        // Pre-validate for duplicates in the request itself
        foreach ($data as $userId => $code) {
            $code = strtoupper(trim($code));
            if ($code === '') {
                $cleanData[$userId] = null;
            } else {
                if (in_array($code, $tempInitials)) {
                    return response()->json([
                        'success' => false, 
                        'message' => "Inisial dualikat: '{$code}' digunakan lebih dari satu kali dalam daftar ini."
                    ], 422);
                }
                $tempInitials[] = $code;
                $cleanData[$userId] = $code;
            }
        }
        
        try {
            DB::transaction(function() use ($cleanData) {
                foreach ($cleanData as $userId => $code) {
                    User::where('id', $userId)->update([
                        'initial_code' => $code
                    ]);
                }
            });
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json([
                'success' => false, 
                'message' => "Gagal menyimpan: Inisial mungkin sudah digunakan oleh orang lain."
            ], 422);
        }

        return response()->json(['success' => true]);
    }
}
