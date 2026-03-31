<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\User;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile', [
            'user' => Auth::user(),
            'title' => 'Profil Saya'
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'email' => 'required|email|max:100|unique:users,email,'.$user->id,
            'phone_number' => 'required|string|max:20',
            'join_date' => 'nullable|date',
        ]);

        // Track changes
        $profileChanged = false;
        $signatureChanged = false;

        if ($user->email !== $request->email || $user->phone_number !== $request->phone_number || $user->join_date !== $request->join_date) {
            $profileChanged = true;
        }

        // Build update data - only fields this user is allowed to change
        $updateData = [
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'join_date' => $request->join_date,
        ];

        if ($user->role === 'admin') {
            if ($user->name !== $request->name || $user->nik !== $request->nik || $user->department !== $request->department) {
                $profileChanged = true;
            }
            $updateData['name'] = $request->name;
            $updateData['nik'] = $request->nik;
            $updateData['department'] = $request->department;
        }

        // Handle signature
        \Illuminate\Support\Facades\Log::info("Profile update started. Signature Data Length: " . strlen($request->signature_data));
        
        if ($request->filled('signature_data')) {
            $signatureChanged = true;
            if ($request->signature_data === 'cleared') {
                \Illuminate\Support\Facades\Log::info("User cleared signature.");
                if ($user->signature_path && Storage::disk('public')->exists($user->signature_path)) {
                    Storage::disk('public')->delete($user->signature_path);
                }
                $updateData['signature_path'] = null;
            } else {
                $image_parts = explode(";base64,", $request->signature_data);
                if (count($image_parts) == 2) {
                    $image_base64 = base64_decode($image_parts[1]);
                    $fileName = 'signatures/' . $user->id . '_' . Str::random(10) . '.png';
                    
                    \Illuminate\Support\Facades\Log::info("Saving new signature to: " . $fileName);
                    Storage::disk('public')->put($fileName, $image_base64);
                    
                    if ($user->signature_path && Storage::disk('public')->exists($user->signature_path)) {
                        Storage::disk('public')->delete($user->signature_path);
                    }
                    
                    $updateData['signature_path'] = $fileName;
                } else {
                    $signatureChanged = false; // Failed to parse
                    \Illuminate\Support\Facades\Log::error("Failed to parse base64 signature data");
                }
            }
        } else {
             \Illuminate\Support\Facades\Log::info("No new signature data provided.");
        }

        if ($profileChanged || $signatureChanged) {
            // Use DB::table to avoid Eloquent's password re-hashing on save()
            DB::table('users')->where('id', $user->id)->update($updateData);

            // Refresh the Auth user from database to keep the session valid
            $freshUser = User::find($user->id);
            Auth::setUser($freshUser);
        }

        // Generate dynamic success message
        $message = 'Tidak ada perubahan pada profil Anda.';
        if ($profileChanged && $signatureChanged) {
            if ($request->signature_data === 'cleared') {
                $message = 'Profil berhasil diperbarui dan Tanda Tangan berhasil dihapus.';
            } else {
                $message = 'Profil dan Tanda Tangan berhasil diperbarui.';
            }
        } elseif ($profileChanged) {
            $message = 'Data Profil berhasil diperbarui.';
        } elseif ($signatureChanged) {
            if ($request->signature_data === 'cleared') {
                $message = 'Tanda Tangan berhasil dihapus.';
            } else {
                $message = 'Tanda Tangan berhasil diperbarui.';
            }
        }

        return redirect('/profile')->with('success', $message);
    }

    public function showPassword()
    {
        return view('password', [
            'user' => Auth::user(),
            'title' => 'Pengaturan Password'
        ]);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'min:6', 'confirmed'],
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah.']);
        }

        // Use DB::table to update password directly
        DB::table('users')->where('id', $user->id)->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success_password', 'Password berhasil diperbarui.');
    }
}

