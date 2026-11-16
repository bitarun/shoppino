@component('layouts.content')

    <div class="sp">
        <main class="container space-y-8 pb-4 pt-6">

            @if(getSetting('banner'))
                <a class="block overflow-hidden rounded-2xl shadow-soft">
                    <img src="{{ getSetting('banner') }}" alt="" class="w-full">
                </a>
            @endif

            @php
                $sidebarPosters = getPosters('sidebar');
            @endphp

            <div class="grid gap-6 lg:grid-cols-12">
                <div class="{{ count($sidebarPosters) ? 'lg:col-span-8 xl:col-span-9' : 'lg:col-span-12' }}">
                    @include('index.slider')
                </div>

                @if(count($sidebarPosters))
                    <div class="grid grid-cols-2 gap-4 lg:col-span-4 lg:grid-cols-1 xl:col-span-3">
                        @foreach($sidebarPosters->take(2) as $poster)
                            <a class="block overflow-hidden rounded-2xl shadow-soft ring-1 ring-ink-100 transition hover:-translate-y-0.5 hover:shadow-lift">
                                <img alt="{{ $poster->alt }}" src="{{ $poster->image }}" class="h-full w-full object-cover">
                            </a>
                        @endforeach
                    </div>
                @endif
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
