<div id="sort" class="sp-card flex flex-wrap items-center gap-x-4 gap-y-3 p-3 sm:p-4">

    <label for="sp-filters" class="inline-flex h-10 cursor-pointer items-center gap-2 rounded-xl bg-brand-600 px-4 text-sm font-bold text-white lg:hidden">
        <x-icon name="sliders-horizontal" class="h-4 w-4"/>فیلترها
    </label>

    <div class="flex items-center gap-2">
        <span class="hidden text-sm text-ink-500 sm:inline">مرتب‌سازی بر اساس</span>
        <select class="sp-select" name="filter" onchange="doSearch();" aria-label="مرتب‌سازی">
            <option value="id">جدیدترین</option>
            <option value="views">پربازدیدترین</option>
            <option value="discount">پرتخفیف‌ترین‌ها</option>
            <option value="sold">پرفروش‌ترین</option>
            <option value="price">قیمت</option>
        </select>
        <select class="sp-select" name="order-by" onchange="doSearch();" aria-label="ترتیب">
            <option value="desc">نزولی</option>
            <option value="asc">صعودی</option>
        </select>
    </div>

    <div class="flex items-center gap-2">
        <span class="hidden text-sm text-ink-500 sm:inline">تعداد نمایش</span>
        <select class="sp-select" name="per-page" onchange="doSearch();" aria-label="تعداد نمایش">
            <option value="12">۱۲</option>
            <option value="24">۲۴</option>
            <option value="48">۴۸</option>
        </select>
    </div>

    <label id="available-show" class="flex cursor-pointer items-center gap-2 text-sm font-bold text-ink-700">
        <input type="checkbox" id="available-input" class="peer sr-only" onchange="doSearch();">
        <span class="relative h-6 w-11 rounded-full bg-ink-200 transition peer-checked:bg-brand-600 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400 after:absolute after:right-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-all peer-checked:after:right-[1.375rem]"></span>
        فقط کالاهای موجود
    </label>

    <div id="display-type" class="ms-auto hidden items-center gap-1 rounded-xl bg-ink-50 p-1 sm:flex">
        <button type="button" class="squares grid h-8 w-8 place-items-center rounded-lg bg-brand-600 text-white" onclick="squareDisplay(this);" aria-label="نمایش شبکه‌ای"><x-icon name="grid-2x2" class="h-4 w-4"/></button>
        <button type="button" class="linear grid h-8 w-8 place-items-center rounded-lg text-ink-500" onclick="linearDisplay(this);" aria-label="نمایش لیستی"><x-icon name="list" class="h-4 w-4"/></button>
    </div>

</div>
