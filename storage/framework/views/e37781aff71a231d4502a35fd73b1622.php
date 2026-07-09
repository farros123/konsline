<?php $__env->startSection('title', 'Konsline — Antre Online-nya, Bukan Badannya'); ?>

<?php $__env->startSection('content'); ?>


<section class="relative overflow-hidden border-b border-white/5">
    
    <div class="absolute -top-32 -right-32 w-[480px] h-[480px] bg-violet-500/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-5 lg:px-8 py-16 lg:py-24 grid lg:grid-cols-2 gap-12 items-center">

        
        <div>
            <span class="inline-flex items-center gap-2 text-xs font-semibold text-amber-400 bg-amber-400/10 px-3 py-1.5 rounded-full">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                Sistem antrian adil — satu orang, satu giliran
            </span>

            <h1 class="font-display text-5xl sm:text-6xl lg:text-7xl leading-[0.95] mt-5 text-paper-100">
                Antre online-nya,<br>
                <span class="text-amber-400">bukan badannya.</span>
            </h1>

            <p class="text-paper-100/60 text-base lg:text-lg mt-5 max-w-md leading-relaxed">
                Konsline kasih kamu nomor urut digital yang jujur, tiket yang nggak bisa digandakan, dan kabar status pesanan tanpa perlu refresh manual.
            </p>

            
            <form class="mt-8 bg-ink-800 border border-white/10 rounded-2xl p-2 flex flex-col sm:flex-row gap-2" x-data="{ kategori: 'Semua kategori' }">
                <div class="flex items-center gap-2 flex-1 px-3 py-2.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-paper-100/40 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" placeholder="Cari konser, artis, atau venue" class="bg-transparent outline-none text-sm w-full placeholder:text-paper-100/30">
                </div>
                <select class="bg-ink-900 sm:bg-transparent border border-white/10 sm:border-0 rounded-xl text-sm px-3 py-2.5 outline-none text-paper-100/70">
                    <option>Semua kategori</option>
                    <option>Konser musik</option>
                    <option>Festival</option>
                    <option>Stand up comedy</option>
                </select>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-400 text-ink-950 text-sm font-semibold hover:bg-amber-500 transition-colors whitespace-nowrap">
                    Cari tiket
                </button>
            </form>

            <div class="flex items-center gap-6 mt-8 text-sm text-paper-100/40">
                <p><span class="text-paper-100 font-semibold">2,4 jt+</span> tiket terjual</p>
                <p><span class="text-paper-100 font-semibold">180+</span> event aktif</p>
                <p><span class="text-paper-100 font-semibold">4.8/5</span> rating pembeli</p>
            </div>
        </div>

        
        <div class="relative h-[420px] hidden lg:block">
            <div class="absolute right-10 top-12 w-72 rotate-6">
                <?php if (isset($component)) { $__componentOriginal07bdbe031a4c57e4cd3488994f94e999 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal07bdbe031a4c57e4cd3488994f94e999 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.event-card','data' => ['badge' => 'Hampir habis','badgeColor' => 'rose','image' => 'from-rose-500/70 to-ink-700','tanggal' => '14 NOV','judul' => 'Synchronize Fest 2026','venue' => 'GBK Sport Complex, Jakarta','harga' => '850.000','sisa' => 'Tersisa 7% tiket']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('event-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['badge' => 'Hampir habis','badgeColor' => 'rose','image' => 'from-rose-500/70 to-ink-700','tanggal' => '14 NOV','judul' => 'Synchronize Fest 2026','venue' => 'GBK Sport Complex, Jakarta','harga' => '850.000','sisa' => 'Tersisa 7% tiket']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal07bdbe031a4c57e4cd3488994f94e999)): ?>
<?php $attributes = $__attributesOriginal07bdbe031a4c57e4cd3488994f94e999; ?>
<?php unset($__attributesOriginal07bdbe031a4c57e4cd3488994f94e999); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal07bdbe031a4c57e4cd3488994f94e999)): ?>
<?php $component = $__componentOriginal07bdbe031a4c57e4cd3488994f94e999; ?>
<?php unset($__componentOriginal07bdbe031a4c57e4cd3488994f94e999); ?>
<?php endif; ?>
            </div>
            <div class="absolute left-2 top-0 w-72 -rotate-3">
                <?php if (isset($component)) { $__componentOriginal07bdbe031a4c57e4cd3488994f94e999 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal07bdbe031a4c57e4cd3488994f94e999 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.event-card','data' => ['badge' => 'Presale','badgeColor' => 'violet','image' => 'from-violet-500 to-ink-700','tanggal' => '02 OKT','judul' => 'Coldplay — Music of the Spheres','venue' => 'JIS, Jakarta','harga' => '1.250.000']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('event-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['badge' => 'Presale','badgeColor' => 'violet','image' => 'from-violet-500 to-ink-700','tanggal' => '02 OKT','judul' => 'Coldplay — Music of the Spheres','venue' => 'JIS, Jakarta','harga' => '1.250.000']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal07bdbe031a4c57e4cd3488994f94e999)): ?>
<?php $attributes = $__attributesOriginal07bdbe031a4c57e4cd3488994f94e999; ?>
<?php unset($__attributesOriginal07bdbe031a4c57e4cd3488994f94e999); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal07bdbe031a4c57e4cd3488994f94e999)): ?>
<?php $component = $__componentOriginal07bdbe031a4c57e4cd3488994f94e999; ?>
<?php unset($__componentOriginal07bdbe031a4c57e4cd3488994f94e999); ?>
<?php endif; ?>
            </div>
        </div>
    </div>
</section>


<section id="kategori" class="max-w-7xl mx-auto px-5 lg:px-8 py-12">
    <div class="flex gap-3 overflow-x-auto pb-2 scrollbar-hide">
        <?php $__currentLoopData = [
            ['Konser Musik', 'M9 19V6l12-2v13'],
            ['Festival', 'M5 3v18M19 3v18M5 8h14M5 16h14'],
            ['Stand Up Comedy', 'M8 10h.01M12 10h.01M16 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['Teater', 'M4 4h16v12H4z'],
            ['Olahraga', 'M12 2a10 10 0 100 20 10 10 0 000-20z'],
            ['Workshop', 'M12 6v6l4 2'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button class="shrink-0 flex items-center gap-2 px-5 py-2.5 rounded-full border border-white/10 text-sm font-medium text-paper-100/70 hover:border-amber-400 hover:text-amber-400 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="<?php echo e($icon); ?>"/></svg>
                <?php echo e($label); ?>

            </button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>


<section id="trending" class="max-w-7xl mx-auto px-5 lg:px-8 py-8">
    <div class="flex items-end justify-between mb-6">
        <div>
            <h2 class="font-display text-3xl lg:text-4xl text-paper-100">Lagi diburu</h2>
            <p class="text-paper-100/50 text-sm mt-1">Event yang nomor antriannya paling cepat penuh minggu ini.</p>
        </div>
        <a href="#" class="text-sm font-semibold text-amber-400 hover:underline whitespace-nowrap">Lihat semua →</a>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <?php $__currentLoopData = $trending; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if (isset($component)) { $__componentOriginal07bdbe031a4c57e4cd3488994f94e999 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal07bdbe031a4c57e4cd3488994f94e999 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.event-card','data' => ['badge' => $event['badge'],'badgeColor' => $event['badgeColor'],'image' => $event['image'],'tanggal' => $event['tanggal'],'judul' => $event['judul'],'venue' => $event['venue'],'harga' => $event['harga'],'sisa' => $event['sisa']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('event-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['badge' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($event['badge']),'badgeColor' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($event['badgeColor']),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($event['image']),'tanggal' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($event['tanggal']),'judul' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($event['judul']),'venue' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($event['venue']),'harga' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($event['harga']),'sisa' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($event['sisa'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal07bdbe031a4c57e4cd3488994f94e999)): ?>
<?php $attributes = $__attributesOriginal07bdbe031a4c57e4cd3488994f94e999; ?>
<?php unset($__attributesOriginal07bdbe031a4c57e4cd3488994f94e999); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal07bdbe031a4c57e4cd3488994f94e999)): ?>
<?php $component = $__componentOriginal07bdbe031a4c57e4cd3488994f94e999; ?>
<?php unset($__componentOriginal07bdbe031a4c57e4cd3488994f94e999); ?>
<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>


<section class="max-w-7xl mx-auto px-5 lg:px-8 py-20">
    <h2 class="font-display text-3xl lg:text-4xl text-paper-100 max-w-lg">Kenapa harus lewat Konsline</h2>

    <div class="grid sm:grid-cols-3 gap-6 mt-10">
        <div class="bg-ink-800 rounded-2xl p-6 border border-white/5">
            <div class="w-11 h-11 rounded-xl bg-violet-500/15 flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="font-semibold text-paper-100">Antrian yang jujur</h3>
            <p class="text-sm text-paper-100/50 mt-2 leading-relaxed">Nomor urutmu diproses satu per satu lewat sistem antrian di belakang layar, bukan siapa yang refresh paling kencang.</p>
        </div>
        <div class="bg-ink-800 rounded-2xl p-6 border border-white/5">
            <div class="w-11 h-11 rounded-xl bg-amber-400/15 flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="font-semibold text-paper-100">Tiket nggak bisa digandakan</h3>
            <p class="text-sm text-paper-100/50 mt-2 leading-relaxed">Setiap kode tiket unik dan terkunci ke akunmu, jadi nggak ada cerita satu kursi dijual dua kali.</p>
        </div>
        <div class="bg-ink-800 rounded-2xl p-6 border border-white/5">
            <div class="w-11 h-11 rounded-xl bg-rose-500/15 flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            </div>
            <h3 class="font-semibold text-paper-100">Kabar tanpa nunggu</h3>
            <p class="text-sm text-paper-100/50 mt-2 leading-relaxed">Setiap perubahan status pesanan langsung masuk notifikasi, dari giliran antrian sampai e-tiket siap diunduh.</p>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ACER\Desktop\konsline-laravel\resources\views/home.blade.php ENDPATH**/ ?>