<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Monitoring Cuti</title>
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
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden mt-8 mb-8">
            <!-- Header section inside card -->
            <div class="bg-blue-600 px-6 py-8 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white mb-4 shadow-inner">
                    <i class="fa-solid fa-user-plus text-3xl text-blue-600"></i>
                </div>
                <h1 class="text-2xl font-bold text-white">Buat Akun Baru</h1>
                <p class="text-blue-100 mt-1">Sistem Rekap Cuti IT Support</p>
            </div>
            
            <div class="p-8">
                
                <form action="login.php" method="POST" class="space-y-5">
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="name">Nama Lengkap</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-regular fa-user text-gray-400"></i>
                            </div>
                            <input type="text" id="name" name="name" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm transition-colors" placeholder="John Doe" required>
                        </div>
                    </div>



                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="password">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="password" name="password" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm transition-colors" placeholder="••••••••" required>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="confirm_password">Konfirmasi Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="confirm_password" name="confirm_password" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm transition-colors" placeholder="••••••••" required>
                        </div>
                    </div>
                    
                    <!-- Role Selection (Mock) -->
                    <div class="pt-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role (Opsional/Demo)</label>
                        <div class="flex space-x-4">
                            <label class="flex items-center">
                                <input type="radio" name="role" value="user" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300" checked>
                                <span class="ml-2 text-sm text-gray-700">Staff IT</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="role" value="admin" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                <span class="ml-2 text-sm text-gray-700">Admin/Supervisor</span>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors mt-6">
                        Daftar Akun <i class="fa-solid fa-check ml-2"></i>
                    </button>

                </form>
            </div>
        </div>

        <!-- Footer link -->
        <p class="text-center text-sm text-gray-600">
            Sudah punya akun? 
            <a href="/login" class="font-semibold text-blue-600 hover:text-blue-500 transition-colors">Masuk di sini</a>
        </p>

    </div>

</body>
</html>
