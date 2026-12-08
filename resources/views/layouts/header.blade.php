<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta name="csrf-token" content="{{ Session::token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="theme-color" content="#5a35d6">
    <title>فروشگاه اینترنتی شاپینو</title>
    @include('layouts.favicon')

    <link rel="preload" href="/fonts/vazirmatn/Vazirmatn-var.woff2" as="font" type="font/woff2" crossorigin>
    {{-- Legacy styles: still needed by pages that are not redesigned yet --}}
    <link href="/css/style.css" rel="stylesheet">
    <link href="/css/legacy-shared.css" rel="stylesheet">
    {{-- New design system --}}
    <link href="/css/shopino.css" rel="stylesheet">
    {{-- Responsive guards (compiled Tailwind can't be rebuilt, so these live here) --}}
    <style>
        /* grid children must be allowed to shrink, otherwise a wide child (thumbnail strip, chips...) stretches the whole column past the screen */
        .sp .grid > * { min-width: 0; }
        /* safety net: never let the page scroll sideways (clip, unlike hidden, keeps the sticky header working) */
        .sp { overflow-x: clip; }
        /* tab bars (product page + profile): wrap instead of hiding tabs off-screen on small screens */
        @media (max-width: 1023px) {
            .sp #tab { flex-wrap: wrap; overflow: visible; }
            .sp #tab > li { flex: 1 1 auto; justify-content: center; }
        }
    </style>
    @include('layouts.dynamic_theme')

    <script src="/js/methods.js"></script>
    <script src="/js/jquery-3.6.4.min.js"></script>
    <script src="https://kit.fontawesome.com/0b80c696f5.js" crossorigin="anonymous"></script>
    <script src="/js/toPersianNum/persianumber.min.js"></script>
    <script src="/js/persian.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body style="background-color: #f5f6fb; margin: 0;" class="fa-num">

@php
    $menuCategories = \App\Models\Category::with(['image', 'children.image', 'children.children.children'])->where('parent', 0)->get();
@endphp

<div class="sp">
<header class="sticky top-0 z-40 bg-white shadow-[0_1px_0_#eef0f6,0_8px_24px_-18px_rgba(21,24,38,.25)]">

    <input type="checkbox" id="sp-drawer" class="peer hidden">

    <div class="container flex flex-wrap items-center gap-x-3 gap-y-2 py-3 lg:flex-nowrap lg:gap-x-6">

        {{-- Mobile menu button --}}
        <label for="sp-drawer" class="grid h-11 w-11 cursor-pointer place-items-center rounded-xl bg-ink-50 text-ink-700 lg:hidden" aria-label="منو">
            <x-icon name="menu" class="h-6 w-6"/>
        </label>

        <a href="{{ route('home') }}" class="shrink-0" aria-label="شاپینو">
            <x-brand-logo/>
        </a>

        {{-- Search --}}
        <form action="{{ route('keyword.search') }}" method="get" id="search-form"
              class="order-last flex w-full items-center rounded-xl bg-ink-50 ring-1 ring-transparent transition focus-within:bg-white focus-within:ring-brand-400 lg:order-none lg:flex-1">
            <button type="submit" class="grid h-11 w-11 shrink-0 place-items-center text-ink-400" aria-label="جستجو"><x-icon name="search" class="h-5 w-5"/></button>
            <input type="text" name="keyword" value="{{ request('keyword') }}" autocomplete="off"
                   placeholder="محصول، دسته یا برند مورد نظرتان را جستجو کنید..."
                   class="h-11 w-full min-w-0 pe-4 text-sm placeholder:text-ink-400">
        </form>

        <div class="ms-auto flex items-center gap-2 lg:ms-0">

            {{-- Account --}}
            @if(! auth()->user())
                <a href="{{ route('login') }}" class="hidden h-11 items-center gap-2 rounded-xl border border-ink-200 px-4 text-sm font-bold text-ink-700 transition hover:border-brand-400 hover:text-brand-700 sm:inline-flex">
                    <x-icon name="log-in" class="h-5 w-5"/>
                    ورود | ثبت‌نام
                </a>
                <a href="{{ route('login') }}" class="grid h-11 w-11 place-items-center rounded-xl bg-ink-50 text-ink-700 sm:hidden" aria-label="ورود"><x-icon name="user" class="h-5 w-5"/></a>
            @else
                <div class="group relative">
                    {{-- The trigger only opens the menu (hover, or focus when clicked / tapped); it doesn't navigate anywhere --}}
                    <button type="button" id="account-trigger" aria-haspopup="true" onclick="this.focus()" style="max-width:13rem"
                            class="inline-flex h-11 items-center gap-2 rounded-xl bg-ink-50 px-3 text-sm font-bold text-ink-700 transition group-hover:bg-brand-50 group-hover:text-brand-700">
                        <x-icon name="user-round" class="h-5 w-5 shrink-0"/>
                        <span class="hidden truncate sm:inline">{{ \Illuminate\Support\Str::limit(trim(auth()->user()->first_name . ' ' . auth()->user()->last_name) ?: auth()->user()->name, 18) }}</span>
                        <x-icon name="chevron-down" class="hidden h-4 w-4 shrink-0 sm:block"/>
                    </button>
                    <div class="invisible absolute end-0 top-full z-50 w-56 pt-2 opacity-0 transition group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
                        <div class="rounded-2xl bg-white p-2 shadow-lift ring-1 ring-ink-100" style="box-sizing:border-box">
                            <a href="{{ route('profile') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-sm font-bold text-ink-700 hover:bg-brand-50 hover:text-brand-700"><x-icon name="user" class="h-5 w-5"/>پروفایل من</a>
                            @if(auth()->user()->is_superuser || auth()->user()->is_staff)
                                <a href="{{ route('admin.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-sm font-bold text-ink-700 hover:bg-brand-50 hover:text-brand-700"><x-icon name="layout-dashboard" class="h-5 w-5"/>پنل مدیریت</a>
                            @endif
                            <form id="logout" action="{{ route('logout') }}" method="POST" style="margin:0">
                                @csrf
                                <button type="submit" style="box-sizing:border-box;width:100%;max-width:100%;border:0;margin:0" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-sm font-bold text-rose-600 hover:bg-rose-50"><x-icon name="log-out" class="h-5 w-5"/>خروج از حساب کاربری</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Cart --}}
            <a href="{{ route('cart') }}" class="shopping-basket relative inline-flex h-11 items-center gap-2 rounded-xl bg-brand-600 px-3.5 text-sm font-bold text-white transition hover:bg-brand-700 sm:px-4" aria-label="سبد خرید">
                <x-icon name="shopping-cart" class="h-5 w-5"/>
                <span class="hidden sm:inline">سبد خرید</span>
                <span class="circle grid h-6 min-w-[1.5rem] place-items-center rounded-full bg-white px-1.5 text-xs font-black text-brand-700">{{ engToPersian(\Cart::count()) }}</span>
            </a>
        </div>
    </div>

    {{-- Desktop category bar with mega menu --}}
    <nav id="category-bar" class="relative hidden border-t border-ink-100 lg:block" aria-label="دسته‌بندی‌ها">
        <ul class="container flex items-center gap-0.5 whitespace-nowrap">
            @foreach($menuCategories as $category)
                <li class="cat-item group static shrink-0">
                    <a href="{{ route('category.search', $category->slug) }}"
                       class="flex items-center gap-1 px-2.5 py-3 text-sm font-bold text-ink-700 transition hover:text-brand-700 group-hover:text-brand-700">
                        {{ $category->title }}
                        @if(count($category->children) > 0)
                            <x-icon name="chevron-down" class="h-4 w-4 text-ink-400 transition group-hover:rotate-180 group-hover:text-brand-600"/>
                        @endif
                    </a>

                    @if(count($category->children) > 0)
                        <div class="invisible absolute inset-x-0 top-full z-40 opacity-0 transition duration-150 group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
                            <div class="container">
                                <div class="grid max-h-[70vh] grid-cols-4 gap-x-8 gap-y-6 overflow-y-auto rounded-b-2xl bg-white p-6 shadow-lift ring-1 ring-ink-100">
                                    @foreach($category->children as $subCategory)
                                        <div>
                                            <a href="{{ route('category.search', $subCategory->slug) }}" class="mb-2 block border-r-4 border-brand-500 pr-2 text-sm font-black text-ink-900 hover:text-brand-700">{{ $subCategory->title }}</a>
                                            <ul class="space-y-1">
                                                @foreach($subCategory->children as $subsub)
                                                    <li>
                                                        <a href="{{ route('category.search', $subsub->slug) }}" class="block py-0.5 text-sm text-ink-600 hover:text-brand-700">{{ $subsub->title }}</a>
                                                        @if(count($subsub->children) > 0)
                                                            <ul class="pr-3">
                                                                @foreach($subsub->children as $finalSub)
                                                                    <li><a href="{{ route('category.search', $finalSub->slug) }}" class="block py-0.5 text-xs text-ink-400 hover:text-brand-700">{{ $finalSub->title }}</a></li>
                                                                @endforeach
                                                            </ul>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </li>
            @endforeach
            {{-- Categories that do not fit in one line are moved here by JS --}}
            <li id="cat-more" class="group relative hidden shrink-0">
                <button type="button" class="flex items-center gap-1 px-2.5 py-3 text-sm font-bold text-ink-700 transition group-hover:text-brand-700 group-focus-within:text-brand-700">
                    بیشتر
                    <x-icon name="chevron-down" class="h-4 w-4 text-ink-400 transition group-hover:rotate-180"/>
                </button>
                <div class="invisible absolute end-0 top-full z-40 w-60 pt-0 opacity-0 transition group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
                    <div class="rounded-b-2xl bg-white p-2 shadow-lift ring-1 ring-ink-100">
                        @foreach($menuCategories as $category)
                            <a data-more-for="{{ $loop->index }}" href="{{ route('category.search', $category->slug) }}" class="hidden rounded-xl px-3 py-2 text-sm font-bold text-ink-700 hover:bg-brand-50 hover:text-brand-700">{{ $category->title }}</a>
                        @endforeach
                    </div>
                </div>
            </li>
        </ul>
    </nav>

    {{-- Mobile drawer --}}
    <label for="sp-drawer" class="invisible fixed inset-0 z-50 bg-ink-900/50 opacity-0 transition peer-checked:visible peer-checked:opacity-100 lg:hidden" aria-hidden="true"></label>
    <aside class="fixed inset-y-0 right-0 z-50 flex w-[85%] max-w-sm translate-x-full flex-col bg-white shadow-lift transition-transform duration-300 peer-checked:translate-x-0 lg:hidden">
        <div class="flex items-center justify-between border-b border-ink-100 p-4">
            <x-brand-logo/>
            <label for="sp-drawer" class="grid h-10 w-10 cursor-pointer place-items-center rounded-xl bg-ink-50 text-ink-600" aria-label="بستن"><x-icon name="x" class="h-5 w-5"/></label>
        </div>
        <div class="flex-1 overflow-y-auto p-3">
            @foreach($menuCategories as $category)
                <details class="group rounded-xl">
                    <summary class="flex cursor-pointer items-center justify-between rounded-xl px-3 py-3 text-sm font-bold text-ink-800 hover:bg-ink-50">
                        {{ $category->title }}
                        @if(count($category->children) > 0)
                            <x-icon name="chevron-down" class="h-4 w-4 text-ink-400 transition group-open:rotate-180"/>
                        @endif
                    </summary>
                    <div class="pb-2 pr-3">
                        <a href="{{ route('category.search', $category->slug) }}" class="block rounded-lg px-3 py-2 text-sm font-bold text-brand-700">همه‌ی {{ $category->title }}</a>
                        @foreach($category->children as $subCategory)
                            <a href="{{ route('category.search', $subCategory->slug) }}" class="block rounded-lg px-3 py-2 text-sm text-ink-600 hover:bg-ink-50">{{ $subCategory->title }}</a>
                        @endforeach
                    </div>
                </details>
            @endforeach
        </div>
        @if(! auth()->user())
            <div class="grid grid-cols-2 gap-2 border-t border-ink-100 p-4">
                <a href="{{ route('login') }}" class="sp-btn-primary">ورود</a>
                <a href="{{ route('register') }}" class="sp-btn-ghost">ثبت‌نام</a>
            </div>
        @endif
    </aside>
</header>
</div>

<script>
    /* Keep the category bar on one line: whatever does not fit goes into the "بیشتر" menu */
    (function () {
        var nav = document.getElementById('category-bar');
        if (!nav) return;
        var list = nav.querySelector('ul');
        var items = Array.prototype.slice.call(list.querySelectorAll('.cat-item'));
        var more = document.getElementById('cat-more');
        var links = more.querySelectorAll('[data-more-for]');

        function fit() {
            if (!nav.offsetWidth) return;
            items.forEach(function (li) { li.style.display = ''; });
            more.style.display = 'none';
            more.classList.remove('hidden');
            more.style.display = '';
            var style = getComputedStyle(list);
            var available = list.clientWidth - parseFloat(style.paddingLeft) - parseFloat(style.paddingRight);
            var moreWidth = more.offsetWidth + 4;
            more.style.display = 'none';

            var total = 0, firstHidden = items.length;
            items.forEach(function (li) { total += li.offsetWidth + 2; });

            if (total > available) {
                var used = 0;
                firstHidden = 0;
                for (var i = 0; i < items.length; i++) {
                    var w = items[i].offsetWidth + 2;
                    if (used + w + moreWidth > available) break;
                    used += w;
                    firstHidden = i + 1;
                }
            }

            items.forEach(function (li, i) { li.style.display = i >= firstHidden ? 'none' : ''; });
            links.forEach(function (a) { a.classList.toggle('hidden', parseInt(a.getAttribute('data-more-for'), 10) < firstHidden); });
            more.style.display = firstHidden < items.length ? '' : 'none';
        }

        fit();
        window.addEventListener('resize', fit);
        window.addEventListener('load', fit);
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(fit);
    })();

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]').content,
        }
    });
</script>

