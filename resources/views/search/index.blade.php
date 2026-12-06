@component('layouts.content')

    <div class="sp">
        <main class="container pb-6 pt-5">

            <form id="filter-form" method="post" onsubmit="return false;">

                {{-- Breadcrumb --}}
                <nav class="mb-4 flex flex-wrap items-center gap-1.5 text-sm text-ink-500" aria-label="مسیر">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1 hover:text-brand-700"><x-icon name="home" class="h-4 w-4"/>خانه</a>
                    @if($parents)
                        @foreach($parents as $parent)
                            <x-icon name="chevron-left" class="h-4 w-4 text-ink-300"/>
                            <a href="{{ route('category.search', $parent->slug) }}" class="{{ $loop->last ? 'font-bold text-ink-800' : 'hover:text-brand-700' }}">{{ $parent->title }}</a>
                        @endforeach
                    @else
                        <x-icon name="chevron-left" class="h-4 w-4 text-ink-300"/>
                        <span class="font-bold text-ink-800">نتایج جستجو برای «{{ $keyword }}»</span>
                    @endif
                    <span class="ms-auto rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700">{{ $productsNumber }} نتیجه</span>
                </nav>

                <input type="checkbox" id="sp-filters" class="peer hidden">

                <div class="grid gap-6 lg:grid-cols-[17.5rem_minmax(0,1fr)]">

                    {{-- Mobile overlay for the filter drawer --}}
                    <label id="filter-overlay" for="sp-filters" class="invisible fixed inset-0 z-50 bg-ink-900/50 opacity-0 transition peer-checked:visible peer-checked:opacity-100 lg:hidden" aria-hidden="true"></label>

                    <aside id="filter-aside" class="fixed inset-y-0 right-0 z-50 w-[88%] max-w-sm translate-x-full space-y-4 overflow-y-auto bg-ink-50 p-4 transition-transform duration-300 peer-checked:translate-x-0 lg:static lg:z-auto lg:w-auto lg:max-w-none lg:translate-x-0 lg:overflow-visible lg:bg-transparent lg:p-0">
                        <div class="flex items-center justify-between lg:hidden">
                            <p class="text-lg font-black text-ink-900">فیلترها</p>
                            <label for="sp-filters" class="grid h-10 w-10 cursor-pointer place-items-center rounded-xl bg-white text-ink-600" aria-label="بستن"><x-icon name="x" class="h-5 w-5"/></label>
                        </div>
                        @include('search.sidebar')

                        {{-- Mobile: close the drawer and look at the results (filters are applied live as you change them) --}}
                        <div class="lg:hidden" style="position:sticky;bottom:-1rem;padding:.75rem 0 .25rem;background:linear-gradient(to top,#f6f7fb 70%,rgba(246,247,251,0));">
                            <label for="sp-filters" class="sp-btn-primary" style="width:100%;cursor:pointer;">نمایش نتایج</label>
                        </div>
                    </aside>

                    <section class="min-w-0 space-y-4">
                        @if(count($attributes ?: []))
                            @include('search.filter')
                        @endif

                        @include('search.search-nav')
                        @include('search.products')
                    </section>
                </div>
            </form>

        </main>
    </div>

    <style>
        /* The mobile filter drawer is opened with a small script + these rules (the old CSS-only toggle could not reach the drawer) */
        @media (max-width: 1023px) {
            #filter-overlay { transition: opacity .3s, visibility .3s; }
            #filter-form.filters-open #filter-overlay { visibility: visible !important; opacity: 1 !important; }
            #filter-aside { transform: translateX(100%); }
            #filter-form.filters-open #filter-aside { transform: none !important; }
        }
    </style>

    <script>

        /*Mobile filter drawer*/

        $('#sp-filters').on('change', function () {
            $('#filter-form').toggleClass('filters-open', this.checked);
            document.body.style.overflow = this.checked ? 'hidden' : '';
        });

        $(document).on('keydown', function (e) {
            if (e.key === 'Escape' && $('#sp-filters').is(':checked')) {
                $('#sp-filters').prop('checked', false).trigger('change');
            }
        });

        /*Display type (grid / list)*/

        function linearDisplay(tag) {
            $('#products').addClass('is-list');
            $('#display-type button').removeClass('bg-brand-600 text-white').addClass('text-ink-500');
            $(tag).addClass('bg-brand-600 text-white').removeClass('text-ink-500');
        }

        function squareDisplay(tag) {
            $('#products').removeClass('is-list');
            $('#display-type button').removeClass('bg-brand-600 text-white').addClass('text-ink-500');
            $(tag).addClass('bg-brand-600 text-white').removeClass('text-ink-500');
        }

        var currentPage = 1;
        var paginationTag = $('#pagination ul');

        function faDigits(value) {
            return String(value).replace(/\d/g, function (d) {
                return '۰۱۲۳۴۵۶۷۸۹'[d];
            });
        }

        function faMoney(value) {
            return faDigits(Math.round(Number(value)).toLocaleString('en-US'));
        }

        function escapeHtml(text) {
            return $('<div>').text(text == null ? '' : text).html();
        }

        function productCard(value) {

            var id = value['id'];
            var soldOut = parseInt(value['inventory']) < 1;
            var icon = function (name, cls) { return '<svg class="' + cls + '"><use href="/images/icons.svg#i-' + name + '"></use></svg>'; };

            var colors = '';
            $.each(value['colors'] || [], function (index, color) {
                colors += '<span class="h-3.5 w-3.5 rounded-full ring-1 ring-ink-200" style="background-color: #' + String(color['hex']).replace('#', '') + ';"></span>';
            });

            var rating = '';
            if (value['score']) {
                rating = '<div class="mt-1.5 flex items-center gap-1 text-xs text-ink-500"><svg class="h-4 w-4 text-amber-400" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg><b class="text-ink-800">' + faDigits(value['score']) + '</b><span>(' + faDigits(value['comments'].length) + ' رأی)</span></div>';
            }

            var attributes = '';
            $.each(value['attributes'] || [], function (index, attribute) {
                attributes += '<li class="line-clamp-1">' + escapeHtml(attribute['title']) + ': ' + escapeHtml(attribute['value']) + '</li>';
            });

            var price;
            if (soldOut) {
                price = '<p class="text-sm font-bold text-ink-400">ناموجود</p>';
            } else if (value['discount']) {
                price = '<div class="flex items-center gap-2"><del class="text-xs text-ink-400">' + faMoney(value['price']) + '</del><span class="rounded-md bg-sun-500 px-1.5 py-0.5 text-[11px] font-black text-white">' + faDigits(value['discount']) + '٪</span></div>' +
                    '<p class="flex items-baseline gap-1 text-base font-black text-ink-900">' + faMoney(value['discounted_price']) + '<span class="text-xs font-medium text-ink-500">تومان</span></p>';
            } else {
                price = '<p class="flex items-baseline gap-1 pt-4 text-base font-black text-ink-900 group-[.is-list]:pt-0">' + faMoney(value['price']) + '<span class="text-xs font-medium text-ink-500">تومان</span></p>';
            }

            var amazing = !soldOut && value['special_time'] && Number(value['special_time']) > Math.floor(Date.now() / 1000);

            var image = '/images/products/' + id + '/product-' + id;

            return '<li class="min-w-0"><a href="/product/' + id + '" class="group/card relative flex h-full flex-col rounded-2xl bg-white p-3 shadow-soft ring-1 ring-ink-100 transition duration-300 hover:-translate-y-1 hover:shadow-lift group-[.is-list]:flex-row group-[.is-list]:gap-5 group-[.is-list]:p-4">' +
                '<div class="relative aspect-square overflow-hidden rounded-xl bg-ink-50 group-[.is-list]:aspect-auto group-[.is-list]:h-44 group-[.is-list]:w-44 group-[.is-list]:shrink-0">' +
                '<img src="' + image + '_220.jpg" onerror="this.onerror=function(){this.style.opacity=0};this.src=\'' + image + '.jpg\'" alt="' + escapeHtml(value['title']) + '" loading="lazy" class="h-full w-full object-contain p-3 transition duration-500 group-hover/card:scale-105' + (soldOut ? ' opacity-50 grayscale' : '') + '">' +
                (soldOut ? '<span class="absolute inset-x-0 top-1/2 -translate-y-1/2 bg-ink-800/80 py-1 text-center text-xs font-bold text-white">ناموجود</span>' : '') +
                (amazing ? '<span class="absolute inset-x-0 top-0 flex items-center justify-center gap-1 bg-gradient-to-l from-rose-500 to-orange-500 py-1 text-[11px] font-black text-white">' + icon('zap', 'h-3.5 w-3.5') + 'شگفت‌انگیز</span>' : '') +
                '</div>' +
                '<div class="flex min-w-0 flex-1 flex-col">' +
                (colors ? '<div class="mt-3 flex items-center gap-1 group-[.is-list]:mt-0">' + colors + '</div>' : '') +
                (value['en_title'] ? '<p class="mt-2 line-clamp-1 text-xs text-ink-400 dir-ltr group-[.is-list]:mt-1">' + escapeHtml(value['en_title']) + '</p>' : '') +
                '<h3 class="mt-1.5 line-clamp-2 min-h-[3.2rem] text-sm font-bold leading-[1.6rem] text-ink-800 group-hover/card:text-brand-700 group-[.is-list]:min-h-0 group-[.is-list]:text-base">' + escapeHtml(value['title']) + '</h3>' +
                rating +
                (attributes ? '<ul class="mt-3 hidden space-y-1 text-xs text-ink-500 group-[.is-list]:block">' + attributes + '</ul>' : '') +
                '<div class="mt-auto pt-3">' + price + '</div>' +
                '</div></a></li>';
        }

        function doSearch(page) {

            var userPaged = typeof (page) != 'undefined';

            if (!userPaged) {
                currentPage = 1;
            } else {
                currentPage = page;
            }

            if (currentPage <= 1) {
                currentPage = 1;
            }

            var lastPage = paginationTag.find('li:last').data('value');
            if (lastPage && currentPage >= lastPage) {
                currentPage = lastPage;
            }

            var available = $('#available-input').is(':checked') ? 1 : 0;

            var url = '/search/doSearch/' @if(request()->route()->getName() == 'category.search') + {{ $category->id }} @endif;
            var data = $('#filter-form').serializeArray();

            data.push({'name': 'currentPage', 'value': currentPage});
            data.push({'name': 'available', 'value': available});
            data.push({'name': 'keyword', 'value': {!! json_encode($keyword) !!}});

            $('#products').addClass('opacity-40 pointer-events-none');
            $('#products-message').addClass('hidden');

            $.post(url, data, function (msg) {

                var productsUl = $('#products').find('ul');
                productsUl.html('');

                $.each(msg[0], function (key, value) {
                    productsUl.append(productCard(value));
                });

                if ($.isEmptyObject(msg[0])) {
                    $('#products-message').removeClass('hidden').find('p').text('کالایی با این فیلترها پیدا نشد. فیلترها را تغییر دهید.');
                }

                paginationTag.html('');
                pagination(msg[1], currentPage);

                if (userPaged) {
                    $('html, body').animate({scrollTop: Math.max(0, $('#products').offset().top - 150)}, 200);
                }

            }, 'json').fail(function () {
                $('#products-message').removeClass('hidden').find('p').text('دریافت لیست کالاها با مشکل مواجه شد. لطفاً دوباره تلاش کنید.');
            }).always(function () {
                $('#products').removeClass('opacity-40 pointer-events-none');
            });
        }

        function appendPageNumber(number) {
            var base = 'pagination-item grid h-10 min-w-[2.5rem] cursor-pointer place-items-center rounded-xl px-3 text-sm font-bold transition ';
            var cls = number === currentPage ? 'active bg-brand-600 text-white' : 'bg-white text-ink-700 ring-1 ring-ink-100 hover:bg-brand-50 hover:text-brand-700';
            paginationTag.append('<li class="' + base + cls + '" data-value="' + number + '" onclick="doSearch(' + number + ');">' + faDigits(number) + '</li>');
        }

        function appendDots() {
            paginationTag.append('<li class="grid h-10 place-items-center px-1 text-ink-400">…</li>');
        }

        function pagination(number, currentPage) {

            $('.prev-page').toggleClass('opacity-40 pointer-events-none', currentPage <= 1);
            $('.next-page').toggleClass('opacity-40 pointer-events-none', currentPage >= number);
            $('#pagination').toggleClass('hidden', number <= 1);

            if (number <= 4) {
                for (var i = 1; i <= number; i++) {
                    appendPageNumber(i);
                }
            } else {
                if (currentPage <= 3) {
                    for (var i = 1; i <= currentPage + 1; i++) {
                        appendPageNumber(i);
                    }
                    appendDots();
                    appendPageNumber(number);
                } else if (currentPage >= (number - 2)) {
                    appendPageNumber(1);
                    appendDots();
                    for (var i = currentPage - 1; i <= number; i++) {
                        appendPageNumber(i);
                    }
                } else {
                    appendPageNumber(1);
                    appendDots();
                    for (var i = currentPage - 1; i <= currentPage + 1; i++) {
                        appendPageNumber(i);
                    }
                    appendDots();
                    appendPageNumber(number);
                }
            }
        }

        doSearch();

    </script>
@endcomponent
