<x-guest-layout>
    <div class="w-full max-w-lg bg-white border border-gray-200 rounded-2xl p-10 shadow-sm">
        <h1 class="text-2xl font-bold text-center text-gray-800 mb-1">Daftar Akun Baru</h1>
        <p class="text-center text-gray-400 text-sm mb-8">Buat Akun Untuk Mulai Berdonasi</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- Nama --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2daa85] focus:border-transparent">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2daa85] focus:border-transparent">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- No Telp --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">No Telp</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2daa85] focus:border-transparent">
                @error('phone')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2daa85] focus:border-transparent">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2daa85] focus:border-transparent">
            </div>

            {{-- Tombol --}}
            <button type="submit"
                class="w-full bg-[#2daa85] hover:bg-[#1a6b5a] text-white font-semibold py-3 rounded-lg transition">
                Daftar
            </button>

            {{-- Link login --}}
            <p class="text-center text-sm text-gray-400 mt-6">
                Sudah Punya Akun?
                <a href="{{ route('login') }}" class="text-[#2daa85] font-medium hover:underline">Masuk Sekarang</a>
            </p>
        </form>
    </div>
</x-guest-layout>