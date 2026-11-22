@component('layouts.content')

    @if($article->is_video)
        <link href="https://vjs.zencdn.net/8.5.2/video-js.css" rel="stylesheet"/>
        <script src="https://vjs.zencdn.net/8.5.2/video.min.js"></script>
    @endif

    <div class="sp">
        <main id="magazine" class="container pb-12 pt-6">

            <nav class="mb-4 flex flex-wrap items-center gap-1.5 text-sm text-ink-500" aria-label="مسیر">
                <a href="{{ route('index') }}" class="inline-flex items-center gap-1 hover:text-brand-700"><x-icon name="home" class="h-4 w-4"/>شاپینو</a>
                <x-icon name="chevron-left" class="h-4 w-4 text-ink-300"/>
                <span class="line-clamp-1 font-bold text-ink-800">{{ $article->title }}</span>
            </nav>

            <div id="readable" class="sp-card mx-auto max-w-4xl overflow-hidden">
                <div class="content p-5 sm:p-8">

                    <div class="title flex flex-wrap items-start justify-between gap-4">
                        <h1 class="entry-title flex-1 text-2xl font-black leading-10 text-ink-900 sm:text-3xl sm:leading-[3rem]">{{ $article->title }}</h1>
                        <div class="social-act flex items-center gap-2 text-ink-500">
                            <span class="text hidden text-xs sm:block">افزودن به لیست علاقه مندی ها</span>
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-ink-50" title="ذخیره"><x-icon name="book-open" class="save h-5 w-5"/></span>
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-ink-50 hover:text-rose-500" title="علاقه‌مندی"><x-icon name="heart" class="heart h-5 w-5"/></span>
                        </div>
                    </div>

                    <div class="time mt-4 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-ink-500">
                        <div class="date flex items-center gap-2">
                            <x-icon name="calendar" class="h-4 w-4"/>
                            <span>{{ engToPersian(jdate($article->created_at)->format('%Y/%m/%d')) }}</span>
                            <span class="text-ink-300">|</span>
                            <span>{{ engToPersian(jdate($article->created_at)->format('H:i')) }}</span>
                        </div>
                        @if(! $article->is_video)
                            <div class="reading-time flex items-center gap-2">
                                <x-icon name="clock" class="h-4 w-4"/>
                                <span>زمان مورد نیاز برای مطالعه: {{ engToPersian($article->reading_time) }} دقیقه</span>
                            </div>
                        @endif
                    </div>

                    @if($article->is_video)
                        <div class="video mt-6 overflow-hidden rounded-2xl bg-ink-900">
                            <video id="my-video" class="video-js vjs-big-play-centered !h-auto !w-full" controls preload="auto" style="aspect-ratio: 16/9;">
                                {{-- بدون poster: قبل از پخش، یک فریم از خود ویدیو نشان داده می‌شود --}}
                                <source src="{{ $article->video }}#t=1" type="video/mp4" size="1080">
                                @if($article->videos)
                                    @foreach($article->videos as $video)
                                        <source src="{{ $video }}" type="video/mp4"
                                                size="{{ \Illuminate\Support\Facades\File::name($video) }}">
                                    @endforeach
                                @endif
                            </video>
                        </div>
                    @else
                        <div class="image mt-6 overflow-hidden rounded-2xl bg-ink-50">
                            <img src="{{ $article->image }}" alt="{{ $article->title }}" class="h-auto w-full object-cover">
                        </div>
                    @endif

                    @php
                        // متن مقاله با شکست خط‌های سخت ذخیره شده؛ خط‌ها را به هم می‌چسبانیم
                        // و فقط بعد از پایان جمله (یا خط خالی) پاراگراف جدید می‌سازیم.
                        $paragraphs = [];
                        $buffer = '';
                        foreach (preg_split('/\R/u', trim((string) $article->article)) as $line) {
                            $line = trim($line);
                            if ($line === '') {
                                if ($buffer !== '') { $paragraphs[] = $buffer; $buffer = ''; }
                                continue;
                            }
                            $buffer = $buffer === '' ? $line : $buffer . ' ' . $line;
                            if (preg_match('/[.!?؟…:]$/u', $line)) { $paragraphs[] = $buffer; $buffer = ''; }
                        }
                        if ($buffer !== '') { $paragraphs[] = $buffer; }
                    @endphp
                    <article class="mt-6 space-y-4 text-base leading-9 text-ink-800">
                        @foreach($paragraphs as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </article>

                </div>
            </div>

            <div id="same-mag"></div>

        </main>
    </div>

    @if($article->is_video)
        <script>

            var player = videojs('my-video');

            var qualityMenu = player.controlBar.addChild('MenuButton');

            var button = qualityMenu.el().getElementsByTagName('button')[0];
            button.innerHTML = '<span class="vjs-icon-placeholder vjs-icon-hd" aria-hidden="true"></span><span class="vjs-control-text" aria-live="polite"></span>';

            var item = document.createElement('li');
            item.className = 'vjs-menu-title';
            item.innerHTML = 'Quality';
            qualityMenu.menu.contentEl().appendChild(item);

            var videos = [
                @foreach($article->videos ?? [] as $video)
                    {!! json_encode('/'.$video) !!},
                @endforeach
            ];

            var currentTime = 0;
            videos.forEach(function (video) {
                var menuItem = document.createElement('li');
                menuItem.className = 'vjs-menu-item';
                menuItem.innerHTML = video.substring(video.lastIndexOf('/') + 1, video.lastIndexOf('.')) + 'p';
                qualityMenu.menu.contentEl().appendChild(menuItem);

                menuItem.addEventListener('click', function () {
                    currentTime = player.currentTime();
                    player.src(video);
                    player.currentTime(currentTime);
                    player.play();
                });
            });

        </script>
    @endif
@endcomponent
