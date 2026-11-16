<h3 class="mb-5 flex items-center gap-2 text-lg font-black text-ink-900">
    <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="award" class="h-5 w-5"/></span>
    نقد و بررسی متخصصین شاپینو
</h3>

<div class="space-y-3">
    @if($reviews)
        @foreach($reviews as $review)
            <details class="group rounded-2xl ring-1 ring-ink-100 open:bg-ink-50/60" {{ $loop->first ? 'open' : '' }}>
                <summary class="flex cursor-pointer items-center justify-between gap-3 p-4">
                    <h4 class="font-black text-ink-900">{{ $review->title }}</h4>
                    <x-icon name="chevron-down" class="h-5 w-5 text-ink-400 transition group-open:rotate-180"/>
                </summary>
                <div class="px-4 pb-4 text-sm leading-8 text-ink-700">
                    <p>{{ $review->review }}</p>
                </div>
            </details>
        @endforeach
    @endif
</div>
