<h3 class="mb-1 text-lg font-black text-ink-900">مشخصات</h3>
<p class="name mb-5 text-sm font-bold text-ink-500">{{ $product->title }}</p>

@php
    $specAll = $product->specItems();
@endphp

@if($specAll->count())
    <dl class="overflow-hidden rounded-2xl ring-1 ring-ink-100">
        @foreach($specAll as $spec)
            <div class="grid grid-cols-3 gap-4 px-4 py-3 text-sm {{ $loop->odd ? 'bg-ink-50' : 'bg-white' }}">
                <dt class="property font-bold text-ink-500">{{ $spec['title'] }}</dt>
                <dd class="value col-span-2 font-bold text-ink-800">{{ $spec['value'] ?: '-' }}</dd>
            </div>
        @endforeach
    </dl>
@else
    <p class="py-10 text-center text-sm font-bold text-ink-400">مشخصاتی برای این کالا ثبت نشده است.</p>
@endif
