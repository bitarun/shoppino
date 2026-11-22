@php
    $sliders = \App\Models\Slider::sliders();
@endphp

@if(count($sliders))
<section id="slider" class="overflow-hidden rounded-3xl bg-white shadow-soft ring-1 ring-ink-100" aria-roledescription="carousel">

    <div class="relative aspect-[820/300] bg-ink-100">
        @foreach($sliders as $slider)
            <a href="{{ $slider->link }}" data-slide
               class="absolute inset-0 overflow-hidden transition-opacity duration-700 {{ $loop->first ? 'opacity-100' : 'pointer-events-none opacity-0' }}">
                {{-- پس‌زمینه‌ی محو از همان عکس، تا عکس‌هایی با نسبت متفاوت بدون برش و بدون نوار خالی دیده شوند --}}
                <img src="{{ $slider->image }}" alt="" aria-hidden="true" loading="lazy"
                     style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;filter:blur(22px) brightness(.92);transform:scale(1.15);">
                <img src="{{ $slider->image }}" alt="{{ $slider->navigator }}" class="relative h-full w-full" style="object-fit:contain;" {{ $loop->first ? '' : 'loading=lazy' }}>
            </a>
        @endforeach

        <button type="button" data-slider-prev aria-label="قبلی" class="absolute right-3 top-1/2 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-ink-700 shadow-soft transition hover:bg-white">
            <x-icon name="chevron-right" class="h-5 w-5"/>
        </button>
        <button type="button" data-slider-next aria-label="بعدی" class="absolute left-3 top-1/2 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-ink-700 shadow-soft transition hover:bg-white">
            <x-icon name="chevron-left" class="h-5 w-5"/>
        </button>
    </div>

    <div class="flex gap-1 overflow-x-auto bg-white p-2 sp-scroll" role="tablist">
        @foreach($sliders as $slider)
            <a href="{{ $slider->link }}" data-slider-tab
               class="min-w-fit flex-1 whitespace-nowrap rounded-xl px-3 py-2 text-center text-xs font-bold transition sm:text-sm {{ $loop->first ? 'bg-brand-50 text-brand-700' : 'text-ink-500 hover:bg-ink-50' }}">
                {{ $slider->navigator }}
            </a>
        @endforeach
    </div>
</section>

<script>
    (function () {
        var root = document.getElementById('slider');
        if (!root) return;
        var slides = root.querySelectorAll('[data-slide]');
        var tabs = root.querySelectorAll('[data-slider-tab]');
        var current = 0, timer = null;

        function show(i) {
            current = (i + slides.length) % slides.length;
            slides.forEach(function (el, idx) {
                var on = idx === current;
                el.classList.toggle('opacity-100', on);
                el.classList.toggle('opacity-0', !on);
                el.classList.toggle('pointer-events-none', !on);
            });
            tabs.forEach(function (el, idx) {
                var on = idx === current;
                el.classList.toggle('bg-brand-50', on);
                el.classList.toggle('text-brand-700', on);
                el.classList.toggle('text-ink-500', !on);
            });
        }

        function play() { stop(); timer = setInterval(function () { show(current + 1); }, 4000); }
        function stop() { if (timer) clearInterval(timer); }

        root.querySelector('[data-slider-next]').addEventListener('click', function () { show(current + 1); play(); });
        root.querySelector('[data-slider-prev]').addEventListener('click', function () { show(current - 1); play(); });
        tabs.forEach(function (el, idx) { el.addEventListener('mouseenter', function () { show(idx); stop(); }); });
        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', play);
        if (slides.length > 1) play();
    })();
</script>
@endif
