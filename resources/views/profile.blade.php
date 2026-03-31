@extends('layouts.app')

@section('content')

<!-- Header Title Page -->
<div class="mb-6 flex flex-col justify-between items-start">
    <h2 class="text-2xl font-bold text-gray-800">Profil Saya</h2>
    <p class="text-sm text-gray-500 mt-1">Lengkapi data pribadi dan tanda tangan digital Anda untuk keperluan formulir.</p>
</div>

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm">
    <i class="fa-solid fa-circle-check mr-3 text-green-500"></i>
    <span class="font-medium text-sm">{{ session('success') }}</span>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Profile Form -->
    <div class="lg:col-span-2 space-y-8">
        <!-- Profile Form Card (existing) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center">
                <div class="h-8 w-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center mr-3">
                    <i class="fa-solid fa-user-pen text-sm"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">Detail Informasi Karyawan</h3>
            </div>
            
            <!-- Alert untuk error validasi -->
            @if($errors->any())
            <div class="px-6 py-4 bg-red-50 border-b border-red-100">
                <div class="flex items-center text-red-700 font-medium text-sm mb-2">
                    <i class="fa-solid fa-circle-exclamation mr-2"></i> Gagal menyimpan profil
                </div>
                <ul class="list-disc list-inside text-sm text-red-600">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form id="profile-form" action="/profile" method="POST" class="p-6"> 
                @csrf
                
                <div class="space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap @if($user->role === 'admin') <span class="text-red-500">*</span> @endif</label>
                            <input type="text" name="name" value="{{ $user->name }}" class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm transition-colors {{ $user->role !== 'admin' ? 'bg-gray-50 text-gray-500 cursor-not-allowed' : 'bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-gray-800' }}" {{ $user->role !== 'admin' ? 'readonly' : 'required' }}>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ $user->email ?? '' }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-colors text-gray-800" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">No. WhatsApp <span class="text-red-500">*</span></label>
                            <input type="text" name="phone_number" value="{{ $user->phone_number ?? '' }}" placeholder="Contoh: 628123456789" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-colors text-gray-800" required>
                            <p class="text-[10px] text-gray-400 mt-1 italic">* Awali dengan kode negara (misal: 628...)</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">NIK @if($user->role === 'admin') <span class="text-red-500">*</span> @endif</label>
                            <input type="text" name="nik" value="{{ $user->nik }}" placeholder="Contoh: 955661" class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm transition-colors {{ $user->role !== 'admin' ? 'bg-gray-50 text-gray-500 cursor-not-allowed' : 'bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-gray-800' }}" {{ $user->role !== 'admin' ? 'readonly' : 'required' }}>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Departemen @if($user->role === 'admin') <span class="text-red-500">*</span> @endif</label>
                            <input type="text" name="department" value="{{ $user->department }}" placeholder="Contoh: IT Support & OCP" class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm transition-colors {{ $user->role !== 'admin' ? 'bg-gray-50 text-gray-500 cursor-not-allowed' : 'bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-gray-800' }}" {{ $user->role !== 'admin' ? 'readonly' : 'required' }}>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Bergabung <span class="text-red-500">*</span></label>
                            <input type="date" name="join_date" value="{{ $user->join_date }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-colors text-gray-800" required>
                            <p class="text-xs text-gray-400 mt-1">Digunakan untuk menghitung riwayat masa kerja pada Formulir.</p>
                        </div>
                    </div>

                    <!-- Signature Pad Area -->
                    <div class="pt-6 border-t border-gray-100">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanda Tangan Digital <span class="text-red-500">*</span></label>
                        <p class="text-xs text-gray-500 mb-4">Gambar tanda tangan Anda di dalam kotak area di bawah ini, <strong>atau unggah file Gambar TTD (PNG/JPG)</strong>. Tanda tangan ini akan otomatis ditempelkan ke dalam form cetak.</p>
                        
                        <div class="border-2 border-dashed border-gray-300 rounded-xl bg-gray-50 flex flex-col items-center justify-center p-2 relative">
                            <canvas id="signature-pad" class="bg-white rounded-lg shadow-inner w-full sm:w-[500px] h-[200px]" style="touch-action: none;"></canvas>
                            
                            <div class="mt-3 flex gap-2 w-full sm:w-[500px] justify-between items-center">
                                <div>
                                    <button type="button" id="clear-signature" class="text-xs font-semibold text-rose-500 hover:text-rose-700 px-3 py-1.5 bg-rose-50 rounded-lg hover:bg-rose-100 transition-colors">
                                        <i class="fa-solid fa-eraser mr-1"></i> Bersihkan
                                    </button>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-xs text-gray-400">Atau</span>
                                    <label class="cursor-pointer text-xs font-semibold text-blue-600 hover:text-blue-800 px-3 py-1.5 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors flex items-center shadow-sm">
                                        <i class="fa-solid fa-upload mr-1.5"></i> Unggah TTD
                                        <input type="file" id="upload-signature" accept="image/png, image/jpeg" class="hidden">
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden input containing base64 data -->
                        <input type="hidden" name="signature_data" id="signature_data">
                    </div>
                </div>

                <div class="mt-8 pt-5 border-t border-gray-100 flex items-center justify-end gap-3">
                    <button type="submit" id="save-btn" class="px-6 py-2.5 bg-indigo-600 rounded-lg text-sm font-medium text-white hover:bg-indigo-700 transition-colors shadow-sm flex items-center">
                        <i class="fa-solid fa-save mr-2 text-indigo-200"></i> Simpan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Sidebar Info -->
    <div class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden text-center p-6">
            <div class="w-24 h-24 rounded-full bg-gradient-to-br from-indigo-100 to-blue-200 mx-auto mb-4 flex items-center justify-center border-4 border-white shadow-md">
                <i class="fa-solid fa-user-tie text-4xl text-indigo-500"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800">{{ $user->name }}</h3>
            <span class="inline-block mt-1 px-3 py-1 bg-{{ $user->role === 'admin' ? 'indigo' : 'blue' }}-50 text-{{ $user->role === 'admin' ? 'indigo' : 'blue' }}-700 text-xs font-bold rounded-lg">{{ strtoupper($user->role) }}</span>
            
            @if($user->signature_path)
            <div class="mt-6 pt-6 border-t border-gray-100">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-3">Tanda Tangan Saat Ini</p>
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-3 inline-block">
                    <img src="/storage/{{ $user->signature_path }}" class="h-16 w-auto mix-blend-multiply" alt="Tanda Tangan">
                </div>
            </div>
            @endif
        </div>
    </div>

</div>

<!-- Load Signature Pad Library -->
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var canvas = document.getElementById('signature-pad');
        var signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgba(255, 255, 255, 1)',
            penColor: 'rgb(0, 0, 0)'
        });

        // Tracking state to avoid toDataURL tainted canvas errors
        var signatureChanged = false;

        // Handle responsive canvas
        function resizeCanvas() {
            var ratio =  Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad.clear(); // otherwise drawing will be distorted
        }

        window.addEventListener("resize", resizeCanvas);
        resizeCanvas();

        @if($user->signature_path)
        // Preload existing signature
        var existingSignature = new Image();
        existingSignature.src = "/storage/{{ $user->signature_path }}";
        existingSignature.onload = function() {
            var ctx = canvas.getContext('2d');
            var hRatio = canvas.width / existingSignature.width;
            var vRatio = canvas.height / existingSignature.height;
            var ratio  = Math.min(hRatio, vRatio);
            var centerShift_x = (canvas.width - existingSignature.width * ratio) / 2;
            var centerShift_y = (canvas.height - existingSignature.height * ratio) / 2;  
            ctx.drawImage(existingSignature, 0, 0, existingSignature.width, existingSignature.height,
                          centerShift_x, centerShift_y, existingSignature.width * ratio, existingSignature.height * ratio);
            
            try {
                signaturePad.fromDataURL(canvas.toDataURL());
            } catch(e) {
                // Ignore if tainted immediately
            }
        };
        @endif

        document.getElementById('clear-signature').addEventListener('click', function () {
            signaturePad.clear();
            signatureChanged = true;
            document.getElementById('signature_data').value = 'cleared';
        });

        signaturePad.addEventListener("beginStroke", () => {
            signatureChanged = true;
            document.getElementById('signature_data').value = ''; 
        });

        document.getElementById('profile-form').addEventListener('submit', function (e) {
            try {
                if (signatureChanged && !signaturePad.isEmpty()) {
                    document.getElementById('signature_data').value = signaturePad.toDataURL('image/png');
                } else if (!signatureChanged && document.getElementById('signature_data').value !== 'cleared') {
                    // Send nothing if untouched
                    document.getElementById('signature_data').value = '';
                }
            } catch (err) {
                console.error("Signature Error:", err);
                document.getElementById('signature_data').value = '';
            }
        });


        // Handle File Upload to Canvas
        var uploadInput = document.getElementById('upload-signature');
        if(uploadInput) {
            uploadInput.addEventListener('change', function(e) {
                var file = e.target.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function(event) {
                        var img = new Image();
                        img.onload = function() {
                            signaturePad.clear();
                            var ctx = canvas.getContext('2d');
                            
                            // Calculate aspect ratio to fit image inside canvas perfectly
                            var hRatio = canvas.width / img.width;
                            var vRatio = canvas.height / img.height;
                            var ratio  = Math.min(hRatio, vRatio);
                            
                            // Center the image
                            var centerShift_x = (canvas.width - img.width * ratio) / 2;
                            var centerShift_y = (canvas.height - img.height * ratio) / 2;  
                            
                            ctx.clearRect(0,0,canvas.width, canvas.height);
                            ctx.drawImage(img, 0, 0, img.width, img.height,
                                          centerShift_x, centerShift_y, img.width * ratio, img.height * ratio);
                                          
                            // Sync with SignaturePad state
                            var dataUrl = canvas.toDataURL('image/png');
                            signaturePad.fromDataURL(dataUrl);
                            
                            signatureChanged = true;
                            document.getElementById('signature_data').value = '';
                        }
                        img.src = event.target.result;
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>
@endsection
