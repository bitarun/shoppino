<div id="products" class="group is-list-host transition-opacity">
    <ul class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4 group-[.is-list]:grid-cols-1 group-[.is-list]:md:grid-cols-1 group-[.is-list]:xl:grid-cols-1">
    </ul>
</div>

<div id="products-message" class="sp-card hidden p-10 text-center">
    <x-icon name="package" class="mx-auto mb-3 h-10 w-10 text-ink-300"/>
    <p class="text-sm font-bold text-ink-500"></p>
</div>

<div id="pagination" class="flex flex-wrap items-center justify-center gap-2 pt-2">
    <span class="prev-page inline-flex h-10 cursor-pointer items-center gap-1 rounded-xl bg-white px-3 text-sm font-bold text-ink-700 ring-1 ring-ink-100 transition hover:bg-brand-50 hover:text-brand-700" onclick="doSearch(currentPage - 1)">
        <x-icon name="chevron-right" class="h-4 w-4"/>قبلی
    </span>

    <ul class="pagination-list flex flex-wrap items-center gap-2"></ul>

    <span class="next-page inline-flex h-10 cursor-pointer items-center gap-1 rounded-xl bg-white px-3 text-sm font-bold text-ink-700 ring-1 ring-ink-100 transition hover:bg-brand-50 hover:text-brand-700" onclick="doSearch(currentPage + 1)">
        بعدی<x-icon name="chevron-left" class="h-4 w-4"/>
    </span>
</div>
