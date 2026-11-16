@php
    $features = [
        ['rotate-ccw', '۷ روز ضمانت بازگشت'],
        ['banknote', 'پرداخت در محل'],
        ['shield-check', 'ضمانت اصل بودن کالا'],
        ['truck', 'تحویل اکسپرس'],
        ['badge-percent', 'تضمین بهترین قیمت'],
    ];
@endphp

<section class="sp-card">
    <ul class="grid grid-cols-2 divide-ink-100 sm:grid-cols-3 lg:grid-cols-5 lg:divide-x lg:divide-x-reverse">
        @foreach($features as $feature)
            <li class="flex items-center justify-center gap-3 px-4 py-4 {{ $loop->last ? 'col-span-2 sm:col-span-1' : '' }}">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon :name="$feature[0]" class="h-6 w-6"/></span>
                <span class="text-sm font-bold text-ink-700">{{ $feature[1] }}</span>
            </li>
        @endforeach
    </ul>
</section>
