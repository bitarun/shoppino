<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#5a35d6">

    <title>{{ config('app.name', 'شاپینو') }}</title>
    @include('layouts.favicon')

    <link rel="preload" href="/fonts/vazirmatn/Vazirmatn-var.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/css/shopino.css">
</head>
<body class="bg-ink-50">
<div class="sp flex min-h-screen flex-col items-center justify-center px-4 py-10">

    <a href="/" class="mb-6" aria-label="شاپینو"><x-brand-logo/></a>

    <div class="sp-card w-full max-w-md p-6 sm:p-8">
        {{ $slot }}
    </div>

    <a href="/" class="mt-6 inline-flex items-center gap-1.5 text-sm font-bold text-ink-500 hover:text-brand-700">
        <x-icon name="arrow-right" class="h-4 w-4"/>
        بازگشت به فروشگاه
    </a>
</div>
</body>
</html>
