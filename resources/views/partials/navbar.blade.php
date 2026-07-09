<header x-data="{ mobileOpen: false, searchOpen: false }" class="sticky top-0 z-50 bg-ink-950/90 backdrop-blur border-b border-white/5">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="flex items-center justify-between h-[68px]">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2 shrink-0">
                <span class="font-display text-3xl text-paper-100 leading-none">KONS<span class="text-amber-400">LINE</span></span>
            </a>

            {{-- Nav tengah (desktop) --}}
            <nav class="hidden lg:flex items-center gap-8 text-sm font-medium text-paper-100/80">
                <a href="#kategori" class="hover:text-amber-400 transition-colors">Jelajahi</a>
                <a href="#trending" class="hover:text-amber-400 transition-colors">Lagi Diburu</a>
                <a href="#" class="hover:text-amber-400 transition-colors">Festival</a>
                <a href="#" class="hover:text-amber-400 transition-colors">Promo</a>
                <a href="#" class="hover:text-amber-400 transition-colors">Jual Tiketmu</a>
            </nav>

            {{-- Aksi kanan --}}
            <div class="hidden lg:flex items-center gap-3">
                <button @click="searchOpen = !searchOpen" aria-label="Cari" class="w-10 h-10 rounded-full border border-white/15 flex items-center justify-center hover:border-amber-400 hover:text-amber-400 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
                <a href="#" class="text-sm font-semibold px-4 py-2 rounded-full text-paper-100/90 hover:text-white transition-colors">Masuk</a>
                <a href="#" class="text-sm font-semibold px-5 py-2.5 rounded-full bg-amber-400 text-ink-950 hover:bg-amber-500 transition-colors">Daftar Gratis</a>
            </div>

            {{-- Hamburger mobile --}}
            <button @click="mobileOpen = !mobileOpen" class="lg:hidden w-10 h-10 flex items-center justify-center text-paper-100" aria-label="Buka menu">
                <svg x-show="!mobileOpen" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="mobileOpen" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Search bar dropdown --}}
        <div x-show="searchOpen" x-transition x-cloak class="hidden lg:block pb-4">
            <div class="flex items-center gap-2 bg-ink-800 rounded-full px-5 py-3 border border-white/10">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-paper-100/50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" placeholder="Cari konser, artis, atau venue..." class="flex-1 bg-transparent outline-none text-sm placeholder:text-paper-100/40">
            </div>
        </div>
    </div>

    {{-- Menu mobile --}}
    <div x-show="mobileOpen" x-transition x-cloak class="lg:hidden border-t border-white/5 bg-ink-950 px-5 py-5 space-y-4">
        <a href="#kategori" class="block text-sm font-medium text-paper-100/80">Jelajahi</a>
        <a href="#trending" class="block text-sm font-medium text-paper-100/80">Lagi Diburu</a>
        <a href="#" class="block text-sm font-medium text-paper-100/80">Festival</a>
        <a href="#" class="block text-sm font-medium text-paper-100/80">Promo</a>
        <a href="#" class="block text-sm font-medium text-paper-100/80">Jual Tiketmu</a>
        <div class="flex gap-3 pt-3 border-t border-white/5">
            <a href="#" class="flex-1 text-center text-sm font-semibold px-4 py-2.5 rounded-full border border-white/15">Masuk</a>
            <a href="#" class="flex-1 text-center text-sm font-semibold px-4 py-2.5 rounded-full bg-amber-400 text-ink-950">Daftar</a>
        </div>
    </div>
</header>
