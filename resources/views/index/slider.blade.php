@php
    $sliders = \App\Models\Slider::sliders();
@endphp

@if(count($sliders))
<section id="slider" class="overflow-hidden rounded-3xl bg-white shadow-soft ring-1 ring-ink-100" aria-roledescription="carousel">

    <style>
        #slider .slides-box { position: relative; background: #f1f1f5; aspect-ratio: 16 / 7; }
        @media (min-width: 640px) { #slider .slides-box { aspect-ratio: 2880 / 600; } }
        /* فلش‌ها فقط با رفتن ماوس روی اسلایدر پیدا می‌شوند (در موبایل همیشه دیده می‌شوند) */
        #slider [data-slider-prev], #slider [data-slider-next] { opacity: 0; transform: translateY(-50%) scale(.9); transition: opacity .25s, transform .25s; }
        #slider:hover [data-slider-prev], #slider:hover [data-slider-next] { opacity: 1; transform: translateY(-50%) scale(1); }
        @media (hover: none) { #slider [data-slider-prev], #slider [data-slider-next] { opacity: 1; transform: translateY(-50%); } }
        #slider .slider-dots { position: absolute; bottom: 12px; left: 50%; transform: translateX(-50%); display: flex; gap: 6px; padding: 5px 10px; border-radius: 9999px; background: rgba(20,16,40,.35); backdrop-filter: blur(6px); }
        #slider .slider-dot { width: 7px; height: 7px; border-radius: 9999px; background: rgba(255,255,255,.55); transition: width .3s, background .3s; border: 0; padding: 0; cursor: pointer; }
        #slider .slider-dot.is-active { width: 22px; background: #fff; }
        #slider [data-slider-tab] { position: relative; }
        #slider [data-slider-tab].bg-brand-50::after { content: ''; position: absolute; bottom: 2px; left: 28%; right: 28%; height: 3px; border-radius: 3px; background: #6844f0; }
    </style>

    <div class="slides-box relative">
        @foreach($sliders as $slider)
            <a href="{{ $slider->link }}" data-slide
               class="absolute inset-0 overflow-hidden transition-opacity duration-700 {{ $loop->first ? 'opacity-100' : 'pointer-events-none opacity-0' }}">
                {{-- پس‌زمینه‌ی محو از همان عکس، تا عکس‌هایی با نسبت متفاوت بدون برش و بدون نوار خالی دیده شوند --}}
                <img src="{{ $slider->image }}" alt="" aria-hidden="true" loading="lazy"
                     style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;filter:blur(22px) brightness(.92);transform:scale(1.15);">
                <img src="{{ $slider->image }}" alt="{{ $slider->navigator }}" class="relative h-full w-full" style="object-fit:contain;" {{ $loop->first ? '' : 'loading=lazy' }}>
            </a>
        @endforeach

        @if(count($sliders) > 1)
            <div class="slider-dots" role="presentation">
                @foreach($sliders as $slider)
                    <button type="button" data-slider-dot class="slider-dot {{ $loop->first ? 'is-active' : '' }}" aria-label="اسلاید {{ $loop->iteration }}"></button>
                @endforeach
            </div>
        @endif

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
        var dots = root.querySelectorAll('[data-slider-dot]');
        var current = 0, timer = null;

        function show(i) {
            current = (i + slides.length) % slides.length;
            slides.forEach(function (el, idx) {
                var on = idx === current;
                el.classList.toggle('opacity-100', on);
                el.classList.toggle('opacity-0', !on);
                el.classList.toggle('pointer-events-none', !on);
            });
            dots.forEach(function (el, idx) { el.classList.toggle('is-active', idx === current); });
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
        dots.forEach(function (el, idx) { el.addEventListener('click', function () { show(idx); play(); }); });
        tabs.forEach(function (el, idx) { el.addEventListener('mouseenter', function () { show(idx); stop(); }); });
        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', play);
        if (slides.length > 1) play();
    })();
</script>
@endif
