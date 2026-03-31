<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Monitoring Cuti</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- Main Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header section inside card -->
            <div class="bg-blue-600 px-6 py-8 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white mb-4">
                    <i class="fa-solid fa-calendar-check text-3xl text-blue-600"></i>
                </div>
                <h1 class="text-2xl font-bold text-white">Sistem Rekap Cuti</h1>
                <p class="text-blue-100 mt-1">IT Support Team Portal</p>
            </div>
            
            <div class="p-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-6 text-center">Selamat Datang Kembali</h2>
                
                <form action="/login" method="POST" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="nik">Nomor Induk Karyawan (NIK)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-id-card text-gray-400"></i>
                            </div>
                            <input type="text" id="nik" name="nik" value="{{ old('nik') }}" class="block w-full pl-10 pr-3 py-2 border @error('nik') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm transition-colors" placeholder="Masukkan NIK 6-digit Anda (misal: 123456)" required>
                        </div>
                        @error('nik')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="password">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="password" name="password" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm transition-colors" placeholder="••••••••" required>
                        </div>
                        <div class="flex justify-between items-center mt-2">
                            <div class="flex items-center">
                                <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="remember-me" class="ml-2 block text-sm text-gray-700">Ingat saya</label>
                            </div>
                            <a href="#" class="text-sm font-medium text-blue-600 hover:text-blue-500">Lupa password?</a>
                        </div>
                    </div>

                    <button type="submit" class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                        Masuk <i class="fa-solid fa-arrow-right ml-2"></i>
                    </button>

                </form>
            </div>
        </div>

        <!-- Footer link -->
        <p class="text-center text-sm text-gray-600 mt-6">
            Belum punya akun? 
            <a href="/register" class="font-semibold text-blue-600 hover:text-blue-500 transition-colors">Daftar sekarang</a>
        </p>

    </div>

</body>
</html>
