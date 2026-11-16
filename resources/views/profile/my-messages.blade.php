<section id="my-messages" class="hidden">

    @if(count($messages))
        <ul class="space-y-3">
            @foreach($messages as $message)
                <li class="rounded-2xl p-4 ring-1 ring-ink-100">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h4 class="font-black text-ink-900">{{ $message->title }}</h4>
                        <span class="rounded-md px-2 py-0.5 text-xs font-bold {{ $message->status ? 'bg-ink-100 text-ink-500' : 'bg-brand-50 text-brand-700' }}">{{ $message->status ? 'خوانده شده' : 'خوانده نشده' }}</span>
                    </div>
                    <p class="mt-2 text-sm leading-7 text-ink-600">{{ $message->message }}</p>
                </li>
            @endforeach
        </ul>
    @else
        <p class="py-10 text-center text-sm font-bold text-ink-400">پیغامی برای نمایش وجود ندارد.</p>
    @endif

</section>
