@php
    $articles = \App\Models\Article::articles(2);
    $videos = \App\Models\Article::videos(2);
    $news = \App\Models\Article::news(4);
    $magazine = $articles->concat($videos);
@endphp

@if(count($magazine) || count($news))
<section class="grid gap-6 lg:grid-cols-3">

    <div class="sp-card p-5 sm:p-6 lg:col-span-2">
        <h2 class="mb-4 flex items-center gap-2 text-lg font-black text-ink-900 sm:text-xl">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="book-open" class="h-5 w-5"/></span>
            مجله شاپینو
        </h2>

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach($magazine as $item)
                <a href="{{ route('article', $item->id) }}" class="group block overflow-hidden rounded-2xl ring-1 ring-ink-100 transition hover:-translate-y-1 hover:shadow-lift">
                    <div class="relative aspect-[16/9] overflow-hidden bg-ink-100">
                        @if($item->is_video && $item->video_thumb)
                            {{-- تامنیل = یک فریم از خود ویدیو (بدون poster، مرورگر فریم را نشان می‌دهد) --}}
                            <video src="{{ $item->video_thumb }}#t=1" preload="metadata" muted playsinline tabindex="-1" aria-label="{{ $item->title }}"
                                   class="pointer-events-none h-full w-full object-cover transition duration-500 group-hover:scale-105"></video>
                        @else
                            <img src="{{ $item->resize_image }}" alt="{{ $item->title }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @endif
                        @if($item->is_video)
                            <span class="absolute inset-0 grid place-items-center bg-ink-900/25">
                                <span class="grid h-12 w-12 place-items-center rounded-full bg-white/90 text-brand-700"><x-icon name="play" class="h-5 w-5"/></span>
                            </span>
                        @endif
                    </div>
                    <p class="line-clamp-2 p-3 text-sm font-bold leading-7 text-ink-800 group-hover:text-brand-700">{{ $item->title }}</p>
                </a>
            @endforeach
        </div>
    </div>

    <div class="sp-card p-5 sm:p-6">
        <h2 class="mb-4 flex items-center gap-2 text-lg font-black text-ink-900 sm:text-xl">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-sun-400/20 text-sun-600"><x-icon name="newspaper" class="h-5 w-5"/></span>
            تازه‌ترین خبرها
        </h2>

        <ul class="divide-y divide-ink-100">
            @foreach($news as $new)
                <li>
                    <a href="{{ route('article', $new->id) }}" class="group flex items-center gap-3 py-3">
                        <img src="{{ $new->resize_image }}" alt="" loading="lazy" width="64" height="64" class="h-16 w-16 shrink-0 rounded-xl bg-ink-100 object-cover">
                        <div class="min-w-0">
                            <p class="line-clamp-2 text-sm font-bold leading-6 text-ink-800 group-hover:text-brand-700">{{ $new->title }}</p>
                            <p class="mt-1 text-xs text-ink-400">{{ engToPersian(jdate($new->created_at)->format('%Y/%m/%d')) }}</p>
                        </div>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif
