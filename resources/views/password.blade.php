@extends('layouts.app')

@section('content')

<!-- Header Title Page -->
<div class="mb-6 flex flex-col justify-between items-start">
    <h2 class="text-2xl font-bold text-gray-800">Pengaturan</h2>
    <p class="text-sm text-gray-500 mt-1">Ganti password akun Anda secara berkala untuk menjaga keamanan.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <div class="lg:col-span-2">
        <!-- Password Change Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center">
                <div class="h-8 w-8 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mr-3">
                    <i class="fa-solid fa-lock text-sm"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">Ganti Password</h3>
            </div>
            
            <form action="/profile/password" method="POST" class="p-6"> 
                @csrf
                
                @if(session('success_password'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                    <i class="fa-solid fa-circle-check mr-2 text-green-500"></i>
                    <span class="text-sm">{{ session('success_password') }}</span>
                </div>
                @endif
                
                <div class="space-y-5 max-w-lg">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password Saat Ini</label>
                        <input type="password" name="current_password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 text-sm" required>
                        @error('current_password') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                        <input type="password" name="new_password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 text-sm" required minlength="6">
                        @error('new_password') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 text-sm" required minlength="6">
                    </div>
                </div>

                <div class="mt-8 pt-5 border-t border-gray-100 flex items-center">
                    <button type="submit" class="px-6 py-2.5 bg-rose-600 rounded-lg text-sm font-medium text-white hover:bg-rose-700 transition-colors shadow-sm flex items-center">
                        <i class="fa-solid fa-key mr-2 text-rose-200"></i> Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection
