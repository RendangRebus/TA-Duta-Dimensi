<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktivasi Akun - WMS Duta Dimensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4 font-sans">
    <div class="max-w-xl w-full bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
        
        <div class="bg-blue-900 px-8 py-6 text-center">
            <h1 class="text-2xl font-bold text-white tracking-wide">Aktivasi Akun Karyawan</h1>
            <p class="text-blue-200 mt-2 text-sm">Warehouse Management System PT Duta Dimensi</p>
        </div>

        <div class="p-8">
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
                    <p class="font-bold text-sm">Gagal memproses data:</p>
                    <ul class="list-disc ml-5 mt-1 text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('accept-invite.process', $invite->token) }}" method="POST" class="space-y-5">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2 bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Email Terdaftar</label>
                        <input type="email" value="{{ $invite->email }}" readonly class="w-full bg-transparent text-gray-800 font-medium text-sm focus:outline-none cursor-not-allowed">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Masukkan nama lengkap Anda" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-600 transition-all outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1.5">Username <span class="text-red-500">*</span></label>
                        <input type="text" name="username" value="{{ old('username') }}" required placeholder="Contoh: johndoe" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-600 transition-all outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1.5">Nomor HP / WhatsApp <span class="text-red-500">*</span></label>
                        <input type="tel" name="phone_number" value="{{ old('phone_number', $invite->phone_number) }}" required placeholder="081234567890" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-600 transition-all outline-none">
                        <p class="text-[10px] text-gray-400 mt-1">Gunakan format angka tanpa spasi.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1.5">Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password" required placeholder="Minimal 8 karakter" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-600 transition-all outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1.5">Konfirmasi Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password_confirmation" required placeholder="Ulangi password" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-600 transition-all outline-none">
                    </div>
                </div>

                <div class="pt-6 mt-6 border-t border-gray-100">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-lg shadow-md transition-all active:scale-[0.98]">
                        Aktivasi Akun Sekarang
                    </button>
                    <p class="text-center text-xs text-gray-400 mt-4">Dengan mengklik aktivasi, Anda menyetujui kebijakan privasi sistem WMS.</p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>