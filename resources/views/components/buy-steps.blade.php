@props(['step' => 1])
@php
    $labels = ['ورود به شاپینو', 'اطلاعات ارسال سفارش', 'بازبینی سفارش', 'اطلاعات پرداخت'];
@endphp

<ol class="sp-steps mb-6 flex items-start justify-between gap-1 sm:mb-8" aria-label="مراحل خرید">
    @foreach($labels as $label)
        @php $n = $loop->iteration; @endphp
        <li class="relative flex flex-1 flex-col items-center gap-2 text-center">
            @if(! $loop->last)
                <span class="absolute start-1/2 top-4 -z-0 hidden h-0.5 w-full sm:block {{ $n < $step ? 'bg-brand-500' : 'bg-ink-200' }}" aria-hidden="true"></span>
            @endif
            <span class="relative z-10 grid h-8 w-8 place-items-center rounded-full text-sm font-black ring-4 ring-ink-50
                {{ $n < $step ? 'bg-brand-600 text-white' : ($n == $step ? 'bg-brand-600 text-white shadow-lift' : 'bg-ink-200 text-ink-500') }}">
                @if($n < $step)
                    <x-icon name="circle-check" class="h-5 w-5"/>
                @else
                    {{ engToPersian($n) }}
                @endif
            </span>
            <p class="text-[11px] font-bold leading-5 sm:text-sm {{ $n <= $step ? 'text-ink-900' : 'text-ink-400' }}">{{ $label }}</p>
        </li>
    @endforeach
</ol>
