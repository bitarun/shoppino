<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#5a35d6">
    <title>@yield('title') | شاپینو</title>
    @include('layouts.favicon')
    <link rel="stylesheet" href="/css/shopino.css">
</head>
<body class="bg-ink-50">
<div class="sp flex min-h-screen flex-col items-center justify-center px-4 py-10 text-center">

    <a href="/" class="mb-8" aria-label="شاپینو"><x-brand-logo/></a>

    <div class="sp-card w-full max-w-lg px-6 py-10 sm:px-10">
        <p class="bg-gradient-to-l from-brand-500 to-brand-800 bg-clip-text text-7xl font-black leading-tight text-transparent">@yield('code')</p>
        <h1 class="mt-3 text-xl font-black text-ink-900">@yield('title')</h1>
        <p class="mt-3 text-sm leading-8 text-ink-500">@yield('message')</p>

        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="/" class="sp-btn-primary">بازگشت به فروشگاه</a>
            @hasSection('retry')
                <a href="javascript:location.reload()" class="sp-btn-ghost">تلاش دوباره</a>
            @else
                <a href="javascript:history.back()" class="sp-btn-ghost">صفحه قبل</a>
            @endif
        </div>
    </div>

</div>
</body>
</html>
