<nav class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
    {{-- Logo --}}
    <a href="/" class="flex items-center gap-2 text-[#1a6b5a] font-bold text-xl">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
        PolinesCare
    </a>

    {{-- Nav links --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('login') }}" class="text-gray-600 hover:text-[#1a6b5a] font-medium">Masuk</a>
        <a href="{{ route('register') }}" class="bg-[#2daa85] hover:bg-[#1a6b5a] text-white font-medium px-5 py-2 rounded-lg transition">Daftar</a>
    </div>
</nav>