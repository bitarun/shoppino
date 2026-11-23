@component('layouts.content')

    <div class="sp">
        <main class="container space-y-8 pb-4 pt-6">

            @if(getSetting('banner'))
                <a class="block overflow-hidden rounded-2xl shadow-soft">
                    <img src="{{ getSetting('banner') }}" alt="" class="w-full">
                </a>
            @endif

            @php
                $sidebarPosters = getPosters('sidebar')->take(4);
                // تعداد جاهای خالی تا ردیف پوسترها ۴تایی کامل شود (بعداً با پوستر جدید جایگزین می‌شوند)
                $emptyPosterSlots = max(0, 4 - count($sidebarPosters));
            @endphp

            <style>
                .hero-posters { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
                .hero-posters > * { aspect-ratio: 4 / 3; border-radius: 24px; overflow: hidden; }
                @media (min-width: 1024px) { .hero-posters { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 24px; } }
                .hero-poster { position: relative; display: block; background: #fff; box-shadow: 0 1px 2px rgba(20,16,40,.06), 0 8px 24px -12px rgba(20,16,40,.25); transition: transform .35s, box-shadow .35s; }
                .hero-poster img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s; }
                .hero-poster:hover { transform: translateY(-4px); box-shadow: 0 2px 4px rgba(20,16,40,.08), 0 18px 36px -14px rgba(104,68,240,.45); }
                .hero-poster:hover img { transform: scale(1.06); }
                .hero-poster-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; border: 2px dashed #c4bbf5; background: linear-gradient(135deg, #f6f4ff 0%, #ece8ff 100%); color: #6844f0; font-weight: 800; font-size: 14px; text-align: center; }
                .hero-poster-empty svg { width: 34px; height: 34px; opacity: .75; }
                .hero-poster-empty small { font-weight: 500; font-size: 11px; color: #8b83c9; }
            </style>

            {{-- اسلایدر تمام‌عرض، هم‌نسبت با عکس‌ها (۲۸۸۰×۶۰۰) --}}
            @include('index.slider')

            {{-- ردیف پوسترها زیر اسلایدر (۴ تا). اگر کمتر از ۴ پوستر در دیتابیس باشد، جای خالی نمایش داده می‌شود --}}
            <div class="hero-posters">
                @foreach($sidebarPosters as $poster)
                    <a class="hero-poster">
                        <img alt="{{ $poster->alt }}" src="{{ $poster->image }}" loading="lazy">
                    </a>
                @endforeach
                @for($i = 0; $i < $emptyPosterSlots; $i++)
                    <div class="hero-poster-empty">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="9" cy="9" r="1.6"/><path d="m21 15-4.5-4.5L6 21"/></svg>
                        محل پوستر
                        <small>۳۷۵×۲۸۰ (نسبت ۴ به ۳)</small>
                    </div>
                @endfor
            </div>

            @include('index.service-features')
            @include('index.special-slider')
            @include('index.most-visited')

            @php
                $posters = getPosters(Route::currentRouteName(), 'center');
            @endphp
            @include('layouts.poster', ['posters' => $posters])

            @include('index.best-sellers')
            @include('index.newests')
            @include('layouts.sidebar')

        </main>
    </div>

@endcomponent
