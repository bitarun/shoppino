<section id="introduction" class="sp-card mt-6 p-4 sm:p-6">

    <h3 class="mb-1 flex items-center gap-2 text-lg font-black text-ink-900">
        <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="file-text" class="h-5 w-5"/></span>
        معرفی اجمالی محصول
    </h3>
    <p class="mb-4 text-sm font-bold text-ink-500">{{ $product->title }}</p>

    <div class="relative">
        <div class="text sp-prose max-h-[24rem] overflow-hidden transition-[max-height] duration-500">
            {!! $product->introduction !!}
        </div>
        <div class="fade pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-white to-transparent"></div>
    </div>

    <button type="button" class="show-more mt-3 hidden items-center gap-1 text-sm font-bold text-brand-700 hover:text-brand-800">
        <span>نمایش بیشتر</span>
        <x-icon name="chevron-down" class="h-4 w-4"/>
    </button>
</section>

<script>

    /*Introduction*/

    (function () {
        var introduction = $('#introduction');
        var text = introduction.find('.text');
        var fade = introduction.find('.fade');
        var button = introduction.find('.show-more');

        if (text[0].scrollHeight > text[0].clientHeight + 24) {
            button.removeClass('hidden').addClass('inline-flex');
        } else {
            fade.remove();
            text.removeClass('max-h-[24rem] overflow-hidden');
        }

        button.on('click', function () {
            var open = !text.data('open');
            text.data('open', open);
            text.css('max-height', open ? text[0].scrollHeight + 'px' : '');
            fade.toggleClass('hidden', open);
            button.find('span').text(open ? 'نمایش کمتر' : 'نمایش بیشتر');
            button.find('svg').toggleClass('rotate-180', open);
        });
    })();

</script>
