@php
    $mainImage = '/images/products/' . $product->id . '/product-' . $product->id . '.jpg';
    $galleryImages = [$mainImage];
    foreach ($product->images as $galleryImage) {
        $galleryImages[] = '/images/products/' . $product->id . '/gallery/' . $galleryImage->image . '.jpg';
    }
    $soldOut = $product->inventory < 1;
@endphp

<div id="product-images" class="lg:sticky lg:top-40">

    <div id="zoom-box" class="relative aspect-square cursor-zoom-in overflow-hidden rounded-2xl bg-ink-50 ring-1 ring-ink-100">
        <img id="main-image" src="{{ $mainImage }}" alt="{{ $product->title }}"
             class="h-full w-full object-contain p-4 transition-transform duration-200 {{ $soldOut ? 'opacity-60 grayscale' : '' }}">

        @if($product->discount && ! $soldOut)
            <span class="absolute right-3 top-3 rounded-xl bg-sun-500 px-3 py-1 text-sm font-black text-white shadow-sm">{{ $product->discount }}٪ تخفیف</span>
        @endif

        <span class="pointer-events-none absolute bottom-3 left-3 grid h-9 w-9 place-items-center rounded-full bg-white/90 text-ink-600 shadow-soft"><x-icon name="search" class="h-4 w-4"/></span>
    </div>

    @if(count($galleryImages) > 1)
        <ul class="sp-scroll mt-2 flex gap-2 overflow-x-auto p-1.5" id="thumbs">
            @foreach($galleryImages as $image)
                <li>
                    <button type="button" data-thumb="{{ $image }}" data-i="{{ $loop->index }}" aria-label="تصویر {{ $loop->iteration }}"
                            class="grid h-16 w-16 shrink-0 place-items-center overflow-hidden rounded-xl bg-ink-50 ring-2 transition {{ $loop->first ? 'ring-brand-500' : 'ring-transparent hover:ring-ink-200' }}">
                        <img src="{{ $image }}" alt="" loading="lazy" class="h-full w-full object-contain p-1" onerror="this.style.opacity=0">
                    </button>
                </li>
            @endforeach
        </ul>
    @endif
</div>

{{-- Full-screen gallery --}}
<dialog id="product-gallery" class="m-auto w-[min(92vw,56rem)] max-w-none rounded-3xl bg-white p-0 shadow-lift backdrop:bg-ink-900/70">
    <div class="sp">
        <div class="flex items-center justify-between gap-3 border-b border-ink-100 p-4">
            <p class="line-clamp-1 text-sm font-black text-ink-900">{{ $product->title }}</p>
            <button type="button" class="close grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-ink-50 text-ink-600 hover:bg-ink-100" aria-label="بستن"><x-icon name="x" class="h-5 w-5"/></button>
        </div>
        <div class="relative grid aspect-[4/3] place-items-center bg-ink-50">
            <img id="large-pic" src="" alt="" class="max-h-full max-w-full object-contain">
            <button type="button" data-gallery-prev class="absolute right-3 top-1/2 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full bg-white shadow-soft" aria-label="قبلی"><x-icon name="chevron-right" class="h-5 w-5"/></button>
            <button type="button" data-gallery-next class="absolute left-3 top-1/2 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full bg-white shadow-soft" aria-label="بعدی"><x-icon name="chevron-left" class="h-5 w-5"/></button>
        </div>
        <ul id="small-pic" class="sp-scroll flex gap-2 overflow-x-auto p-3">
            @foreach($galleryImages as $image)
                <li>
                    <button type="button" data-i="{{ $loop->index }}" class="grid h-16 w-16 shrink-0 place-items-center overflow-hidden rounded-xl bg-ink-50 ring-2 ring-transparent transition">
                        <img src="{{ $image }}" alt="" loading="lazy" class="h-full w-full object-contain p-1" onerror="this.style.opacity=0">
                    </button>
                </li>
            @endforeach
        </ul>
    </div>
</dialog>

<script>
    (function () {
        var images = {!! json_encode($galleryImages) !!};
        var current = 0;
        var box = document.getElementById('zoom-box');
        var main = document.getElementById('main-image');
        var dlg = document.getElementById('product-gallery');
        var large = document.getElementById('large-pic');
        var thumbs = document.querySelectorAll('#thumbs [data-thumb]');
        var smalls = document.querySelectorAll('#small-pic [data-i]');

        function paint() {
            main.src = images[current];
            large.src = images[current];
            thumbs.forEach(function (t, i) {
                t.classList.toggle('ring-brand-500', i === current);
                t.classList.toggle('ring-transparent', i !== current);
            });
            smalls.forEach(function (t, i) {
                t.classList.toggle('ring-brand-500', i === current);
                t.classList.toggle('ring-transparent', i !== current);
            });
        }

        function go(i) { current = (i + images.length) % images.length; paint(); }

        thumbs.forEach(function (t) { t.addEventListener('click', function () { go(parseInt(t.getAttribute('data-i'), 10)); }); });
        smalls.forEach(function (t) { t.addEventListener('click', function () { go(parseInt(t.getAttribute('data-i'), 10)); }); });

        box.addEventListener('click', function () { large.src = images[current]; dlg.showModal(); paint(); });
        dlg.querySelector('.close').addEventListener('click', function () { dlg.close(); });
        dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
        dlg.querySelector('[data-gallery-prev]').addEventListener('click', function () { go(current - 1); });
        dlg.querySelector('[data-gallery-next]').addEventListener('click', function () { go(current + 1); });

        // Hover zoom (mouse devices only)
        if (window.matchMedia('(hover: hover)').matches) {
            box.addEventListener('mousemove', function (e) {
                var r = box.getBoundingClientRect();
                main.style.transformOrigin = ((e.clientX - r.left) / r.width * 100) + '% ' + ((e.clientY - r.top) / r.height * 100) + '%';
                main.style.transform = 'scale(1.9)';
            });
            box.addEventListener('mouseleave', function () { main.style.transform = 'scale(1)'; });
        }
    })();
</script>
