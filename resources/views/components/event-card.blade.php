@props([
    'badge' => null,
    'badgeColor' => 'amber',
    'image' => 'from-violet-500 to-ink-700',
    'tanggal' => '12 SEP',
    'judul' => 'Nama Event',
    'venue' => 'Venue, Kota',
    'harga' => '350.000',
    'sisa' => null,
])

@php
$badgeClasses = [
    'amber' => 'bg-amber-400 text-ink-950',
    'rose'  => 'bg-rose-500 text-paper-100',
    'violet'=> 'bg-violet-500 text-ink-950',
][$badgeColor] ?? 'bg-amber-400 text-ink-950';
@endphp

<article class="group relative bg-ink-800 rounded-2xl overflow-hidden border border-white/5 hover:border-amber-400/40 transition-colors hover:-translate-y-1 duration-300">

    {{-- Gambar / poster --}}
    <div class="relative h-44 bg-gradient-to-br {{ $image }} flex items-end p-4">
        @if($badge)
            <span class="absolute top-3 left-3 text-[11px] font-bold uppercase tracking-wide px-2.5 py-1 rounded-full {{ $badgeClasses }}">{{ $badge }}</span>
        @endif
        <span class="absolute top-3 right-3 font-mono text-[11px] bg-ink-950/60 text-paper-100 px-2.5 py-1 rounded-full">{{ $tanggal }}</span>
    </div>

    {{-- Garis perforasi (sobekan tiket) --}}
    <div class="relative ticket-notch border-t border-dashed border-white/15 mx-0"></div>

    {{-- Info tiket --}}
    <div class="p-4 space-y-3">
        <div>
            <h3 class="font-semibold text-[15px] text-paper-100 leading-snug">{{ $judul }}</h3>
            <p class="text-[13px] text-paper-100/50 mt-0.5">{{ $venue }}</p>
        </div>

        <div class="flex items-center justify-between pt-2 border-t border-white/5">
            <div>
                <p class="text-[11px] text-paper-100/40 uppercase tracking-wide">Mulai dari</p>
                <p class="font-mono text-sm font-semibold text-amber-400">Rp{{ $harga }}</p>
            </div>
            <a href="#" class="text-xs font-semibold px-4 py-2 rounded-full bg-white/5 group-hover:bg-amber-400 group-hover:text-ink-950 text-paper-100 transition-colors">
                Pilih Tiket
            </a>
        </div>

        @if($sisa)
            <p class="text-[11px] text-rose-500 font-medium">{{ $sisa }}</p>
        @endif
    </div>
</article>
