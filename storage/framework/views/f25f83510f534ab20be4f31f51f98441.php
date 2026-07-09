<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'badge' => null,
    'badgeColor' => 'amber',
    'image' => 'from-violet-500 to-ink-700',
    'tanggal' => '12 SEP',
    'judul' => 'Nama Event',
    'venue' => 'Venue, Kota',
    'harga' => '350.000',
    'sisa' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'badge' => null,
    'badgeColor' => 'amber',
    'image' => 'from-violet-500 to-ink-700',
    'tanggal' => '12 SEP',
    'judul' => 'Nama Event',
    'venue' => 'Venue, Kota',
    'harga' => '350.000',
    'sisa' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
$badgeClasses = [
    'amber' => 'bg-amber-400 text-ink-950',
    'rose'  => 'bg-rose-500 text-paper-100',
    'violet'=> 'bg-violet-500 text-ink-950',
][$badgeColor] ?? 'bg-amber-400 text-ink-950';
?>

<article class="group relative bg-ink-800 rounded-2xl overflow-hidden border border-white/5 hover:border-amber-400/40 transition-colors hover:-translate-y-1 duration-300">

    
    <div class="relative h-44 bg-gradient-to-br <?php echo e($image); ?> flex items-end p-4">
        <?php if($badge): ?>
            <span class="absolute top-3 left-3 text-[11px] font-bold uppercase tracking-wide px-2.5 py-1 rounded-full <?php echo e($badgeClasses); ?>"><?php echo e($badge); ?></span>
        <?php endif; ?>
        <span class="absolute top-3 right-3 font-mono text-[11px] bg-ink-950/60 text-paper-100 px-2.5 py-1 rounded-full"><?php echo e($tanggal); ?></span>
    </div>

    
    <div class="relative ticket-notch border-t border-dashed border-white/15 mx-0"></div>

    
    <div class="p-4 space-y-3">
        <div>
            <h3 class="font-semibold text-[15px] text-paper-100 leading-snug"><?php echo e($judul); ?></h3>
            <p class="text-[13px] text-paper-100/50 mt-0.5"><?php echo e($venue); ?></p>
        </div>

        <div class="flex items-center justify-between pt-2 border-t border-white/5">
            <div>
                <p class="text-[11px] text-paper-100/40 uppercase tracking-wide">Mulai dari</p>
                <p class="font-mono text-sm font-semibold text-amber-400">Rp<?php echo e($harga); ?></p>
            </div>
            <a href="#" class="text-xs font-semibold px-4 py-2 rounded-full bg-white/5 group-hover:bg-amber-400 group-hover:text-ink-950 text-paper-100 transition-colors">
                Pilih Tiket
            </a>
        </div>

        <?php if($sisa): ?>
            <p class="text-[11px] text-rose-500 font-medium"><?php echo e($sisa); ?></p>
        <?php endif; ?>
    </div>
</article>
<?php /**PATH C:\Users\ACER\Desktop\konsline-laravel\resources\views/components/event-card.blade.php ENDPATH**/ ?>