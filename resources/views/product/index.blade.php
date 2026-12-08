@component('layouts.content')

    <div class="sp">
        <main class="container pb-28 pt-5 lg:pb-10">

            {{-- Breadcrumb --}}
            <nav class="mb-4 flex flex-wrap items-center gap-1.5 text-sm text-ink-500" aria-label="مسیر">
                <a href="{{ route('index') }}" class="inline-flex items-center gap-1 hover:text-brand-700"><x-icon name="home" class="h-4 w-4"/>شاپینو</a>
                @foreach($product->category->allParents() as $category)
                    <x-icon name="chevron-left" class="h-4 w-4 text-ink-300"/>
                    <a href="{{ route('category.search', $category->slug) }}" class="hover:text-brand-700">{{ $category->title }}</a>
                @endforeach
                <x-icon name="chevron-left" class="h-4 w-4 text-ink-300"/>
                <span class="line-clamp-1 font-bold text-ink-800">{{ $product->title }}</span>
            </nav>

            <section id="details" class="sp-card p-4 sm:p-6">
                <div class="grid gap-8 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        @include('product.gallery')
                    </div>
                    <div class="lg:col-span-7">
                        @include('product.features')
                    </div>
                </div>
            </section>

            @if($product->introduction)
                @include('product.introduction')
            @endif

            <section id="tab-section" class="sp-card mt-6 overflow-hidden">

                <ul id="tab" class="sp-scroll flex overflow-x-auto border-b border-ink-100 bg-white px-2 sm:px-4">
                    @if($product->reviews()->count() > 0)
                        <li class="review tab-item" data-index="0">
                            <x-icon name="award" class="h-5 w-5"/>
                            <p>نقد و بررسی تخصصی</p>
                        </li>
                    @endif

                    <li class="technical tab-item" data-index="1">
                        <x-icon name="list" class="h-5 w-5"/>
                        <p>مشخصات</p>
                    </li>

                    <li class="comments tab-item" data-index="2">
                        <x-icon name="message-circle" class="h-5 w-5"/>
                        <p>نظرات کاربران</p>
                    </li>

                    <li class="questions tab-item" data-index="3">
                        <x-icon name="circle-alert" class="h-5 w-5"/>
                        <p>پرسش و پاسخ</p>
                    </li>
                </ul>

                <div id="tab-window" class="p-4 sm:p-6">
                    @if($product->reviews()->count() > 0)
                        <section id="review" data-index="0" class="hidden"></section>
                    @endif
                    <section id="technical" data-index="1" class="hidden"></section>
                    <section id="comments" data-index="2" class="hidden"></section>
                    <section id="questions" data-index="3" class="hidden"></section>
                </div>
            </section>

        </main>
    </div>

    <style>
        .sp .tab-item { display: flex; flex-shrink: 0; cursor: pointer; align-items: center; gap: .5rem; white-space: nowrap; border-bottom: 3px solid transparent; padding: 1rem .9rem; font-size: .875rem; font-weight: 700; color: #6c7490; transition: color .15s, border-color .15s; }
        .sp .tab-item:hover { color: #5a35d6; }
        .sp .tab-item.active { border-bottom-color: #6844f0; color: #5a35d6; }
    </style>

    <script>

        /*Tab*/

        var tabItems = $('#tab').find('li');
        var tabWindows = $('#tab-window').find('section');

        function openTab(tag) {

            var index = parseInt(tag.attr('data-index'), 10);
            var selectedSection = tabWindows.filter('[data-index="' + index + '"]');

            tabWindows.addClass('hidden');
            selectedSection.removeClass('hidden');

            tabItems.removeClass('active');
            tag.addClass('active');

            selectedSection.html('<div class="flex items-center justify-center gap-3 py-16 text-sm font-bold text-ink-400"><span class="h-5 w-5 animate-spin rounded-full border-2 border-brand-200 border-t-brand-600"></span>در حال بارگذاری...</div>');

            $.ajax({
                type: 'POST',
                url: '/product/activeTab/' + {{ $product->id }},
                data: {'index': index},
                success: function (msg) {
                    selectedSection.html(msg);
                },
                error: function () {
                    selectedSection.html('<p class="py-16 text-center text-sm font-bold text-rose-600">بارگذاری این بخش با مشکل مواجه شد. لطفاً دوباره تلاش کنید.</p>');
                }
            });
        }

        tabItems.click(function () {
            openTab($(this));
        });

        var configuredTab = {!! json_encode($activeTab) !!};
        var tabMapByKey = {
            'review': 0,
            'technical': 1,
            'comments': 2,
            'questions': 3,
            '0': 0,
            '1': 1,
            '2': 2,
            '3': 3
        };
        var firstTab = $();
        if (configuredTab !== null && configuredTab !== undefined && String(configuredTab).trim() !== '') {
            var cleanKey = String(configuredTab).trim().toLowerCase();
            if (Object.prototype.hasOwnProperty.call(tabMapByKey, cleanKey)) {
                firstTab = tabItems.filter('[data-index="' + tabMapByKey[cleanKey] + '"]').first();
            }
            if (!firstTab.length) {
                firstTab = $('#tab').find('li.' + cleanKey.replace(/[^\w-]/g, '')).first();
            }
        }
        if (!firstTab.length) {
            firstTab = tabItems.filter('[data-index="1"]').first();
        }
        if (!firstTab.length) {
            firstTab = tabItems.first();
        }
        firstTab.trigger('click');

    </script>
@endcomponent
