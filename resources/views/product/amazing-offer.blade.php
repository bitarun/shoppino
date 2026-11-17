<div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-gradient-to-l from-sun-500 to-sun-600 px-4 py-3 text-white">
    <div class="flex items-center gap-2 font-black">
        <x-icon name="zap" class="h-5 w-5"/>
        پیشنهاد ویژه شاپینو
        <span class="rounded-lg bg-white/25 px-2 py-0.5 text-xs">{{ engToPersian(number_format($product->discount_amount)) }} تومان تخفیف</span>
    </div>
    @if($product->inventory > 0)
        <div class="flex items-center gap-2 text-sm font-bold" data-countdown="{{ $product->special_time }}">
            <x-icon name="timer" class="h-4 w-4"/>
            <span class="text-xs font-semibold" style="opacity:.9">زمان باقی‌مانده:</span>
            <span data-countdown-days class="hidden rounded-lg bg-white/25 px-2 py-0.5 text-xs font-black"></span>
            <span dir="ltr" class="rounded-lg bg-white/25 px-2 py-0.5 font-black tabular-nums" style="unicode-bidi:isolate" data-countdown-text>۰۰:۰۰:۰۰</span>
        </div>
    @endif
</div>

<script>
    (function () {
        var node = document.querySelector('[data-countdown]');
        if (!node) return;
        var text = node.querySelector('[data-countdown-text]');
        var days = node.querySelector('[data-countdown-days]');
        var end = parseInt(node.getAttribute('data-countdown'), 10);

        function fa(str) { return String(str).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[d]; }); }
        function pad(n) { return n < 10 ? '0' + n : String(n); }

        function tick() {
            var left = end - Math.floor(Date.now() / 1000);
            if (left <= 0) { days.classList.add('hidden'); text.textContent = 'پایان یافت'; return; }
            var d = Math.floor(left / 86400), h = Math.floor((left % 86400) / 3600), m = Math.floor((left % 3600) / 60), s = left % 60;
            days.textContent = fa(d) + ' روز';
            days.classList.toggle('hidden', d < 1);
            text.textContent = fa(pad(h) + ':' + pad(m) + ':' + pad(s));
        }

        tick();
        setInterval(tick, 1000);
    })();
</script>
