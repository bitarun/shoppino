@php
    $statusLabels = [
        'paid' => ['پرداخت شده', 'bg-emerald-50 text-emerald-700'],
        'processing' => ['در حال پردازش', 'bg-sky-50 text-sky-700'],
        'posted' => ['ارسال شده', 'bg-indigo-50 text-indigo-700'],
        'received' => ['دریافت شده', 'bg-emerald-50 text-emerald-700'],
        'canceled' => ['کنسل شده', 'bg-rose-50 text-rose-700'],
        'unpaid' => ['در انتظار پرداخت', 'bg-amber-50 text-amber-700'],
    ];
@endphp

<section id="my-orders" class="hidden">

    @if(count($orders))
        <div id="orders-table" class="space-y-3">

            @foreach($orders as $order)
                @php
                    $label = $statusLabels[$order->status] ?? [$order->status, 'bg-ink-100 text-ink-600'];

                    // Tracking steps: 2 = done, 1 = in progress, 0 = not reached
                    $trackSteps = [
                        ['پرداخت', in_array($order->status, ['unpaid', 'canceled']) ? 1 : 2],
                        ['پردازش انبار', in_array($order->status, ['posted', 'received']) ? 2 : (in_array($order->status, ['processing', 'paid']) ? 1 : 0)],
                        ['ارسال شده', in_array($order->status, ['posted', 'received']) ? 2 : ($order->status == 'prepared' ? 1 : 0)],
                        ['تحویل شده', $order->status == 'received' ? 2 : ($order->status == 'posted' ? 1 : 0)],
                    ];
                @endphp

                <details class="group rounded-2xl ring-1 ring-ink-100 open:bg-ink-50/50">
                    <summary class="value grid cursor-pointer grid-cols-2 items-center gap-3 p-4 sm:grid-cols-6">
                        <div>
                            <p class="text-xs text-ink-400">کد سفارش</p>
                            <p class="font-black text-ink-900">SHP-{{ $order->id }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-ink-400">تاریخ</p>
                            <p class="text-sm font-bold text-ink-700">{{ engToPersian(jdate($order->created_at)->format('Y/m/d')) }} <span class="text-ink-400">{{ engToPersian(jdate($order->created_at)->format('H:i')) }}</span></p>
                        </div>
                        <div>
                            <p class="text-xs text-ink-400">مبلغ کل</p>
                            <p class="text-sm font-bold text-ink-900">{{ engToPersian(number_format($order->amount)) }} <span class="text-xs font-normal">تومان</span></p>
                        </div>
                        <div>
                            <span class="status-{{ $order->status }} rounded-md px-2 py-1 text-xs font-bold {{ $label[1] }}">{{ $label[0] }}</span>
                        </div>
                        <div class="text-sm font-bold">
                            @if($order->pay_gateway != 'cash')
                                @if($order->status == 'unpaid')
                                    <form action="{{ route('profile.payment.order', $order->id) }}" method="post" onclick="event.stopPropagation();">
                                        @csrf
                                        <button type="submit" class="sp-btn-primary !px-3 !py-1.5 !text-xs"><x-icon name="wallet" class="h-4 w-4"/>پرداخت</button>
                                    </form>
                                    <form action="{{ route('profile.order.cancel', $order->id) }}" method="post" class="mt-1.5" onclick="event.stopPropagation();"
                                          onsubmit="return confirm('سفارش لغو شود؟');">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-100"><x-icon name="x" class="h-4 w-4"/>لغو سفارش</button>
                                    </form>
                                @elseif ($order->status == 'canceled')
                                    <span class="status-unpaid text-ink-400">-</span>
                                @else
                                    <span class="pay-success text-emerald-700">پرداخت شده</span>
                                @endif
                            @else
                                <span class="pay-success text-emerald-700">پرداخت در محل</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-end gap-1 text-sm font-bold text-brand-700">
                            جزئیات
                            <x-icon name="chevron-down" class="h-4 w-4 transition group-open:rotate-180"/>
                        </div>
                    </summary>

                    <div class="details orders-sub-table space-y-6 border-t border-ink-100 p-4">

                        <div class="overflow-x-auto">
                            <table class="product w-full min-w-[34rem] text-sm">
                                <thead>
                                <tr class="product-title text-xs text-ink-500">
                                    <th class="p-2 text-start font-bold">کالا</th>
                                    <th class="p-2 text-start font-bold">تعداد</th>
                                    <th class="p-2 text-start font-bold">قیمت واحد</th>
                                    <th class="p-2 text-start font-bold">قیمت کل</th>
                                    <th class="p-2 text-start font-bold">تخفیف کل</th>
                                    <th class="p-2 text-start font-bold">مبلغ کل</th>
                                </tr>
                                </thead>
                                <tbody class="divide-y divide-ink-100">
                                @foreach($order->products as $product)
                                    @php
                                        $price = $product->pivot->price;
                                        $number = $product->pivot->number;
                                        $discount = $product->pivot->discount;
                                        $discountPrice = ($discount * $price / 100) * $number;
                                        $finalPrice = ($price * $number) - $discountPrice;
                                    @endphp
                                    <tr class="product-value">
                                        @php
                                            $itemColor = $product->pivot->color_id ? \App\Models\Color::query()->find($product->pivot->color_id) : null;
                                            $itemSize = $product->pivot->size_id ? \App\Models\Size::query()->find($product->pivot->size_id) : null;
                                        @endphp
                                        <td class="p-2 font-bold text-ink-800">{{ $product->title }}
                                            @if($itemColor || $itemSize)
                                                <span class="block text-xs font-medium text-ink-500">
                                                    @if($itemColor)رنگ: {{ $itemColor->name }}@endif
                                                    @if($itemColor && $itemSize) | @endif
                                                    @if($itemSize)سایز: {{ $itemSize->name }}@endif
                                                </span>
                                            @endif
                                        </td>
                                        <td class="p-2">{{ engToPersian($number) }} عدد</td>
                                        <td class="p-2">{{ engToPersian(number_format($price)) }}</td>
                                        <td class="p-2">{{ engToPersian(number_format($price * $number)) }}</td>
                                        <td class="p-2 text-rose-600">{{ engToPersian(number_format($discountPrice)) }}</td>
                                        <td class="p-2 font-black text-ink-900">{{ engToPersian(number_format($finalPrice)) }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div>
                            <h4 class="mb-4 font-black text-ink-900">رهگیری سفارش</h4>

                            <ol class="order-steps flex items-start justify-between gap-1">
                                @foreach($trackSteps as $step)
                                    <li class="steps relative flex flex-1 flex-col items-center gap-2 text-center">
                                        @if(! $loop->last)
                                            <span class="absolute start-1/2 top-3.5 h-0.5 w-full {{ $step[1] == 2 ? 'bg-brand-500' : 'bg-ink-200' }}" aria-hidden="true"></span>
                                        @endif
                                        <span class="relative z-10 grid h-7 w-7 place-items-center rounded-full ring-4 ring-white {{ $step[1] == 2 ? 'bg-brand-600 text-white' : ($step[1] == 1 ? 'bg-brand-100 text-brand-700' : 'bg-ink-200 text-ink-400') }}">
                                            @if($step[1] == 2)
                                                <x-icon name="circle-check" class="h-4 w-4"/>
                                            @else
                                                <span class="h-2 w-2 rounded-full bg-current"></span>
                                            @endif
                                        </span>
                                        <p class="text-xs font-bold {{ $step[1] ? 'text-ink-900' : 'text-ink-400' }}">{{ $step[0] }}</p>
                                    </li>
                                @endforeach
                            </ol>
                        </div>

                        <dl class="information grid gap-3 text-sm sm:grid-cols-3">
                            <div>
                                <dt class="info-property text-xs text-ink-400">روش ارسال:</dt>
                                <dd class="info-value leading-7 text-ink-700">تحویل اکسپرس شاپینو (هزینه ارسال: {{ engToPersian(number_format((int) getSetting('post_price'))) }} تومان ثابت)</dd>
                            </div>
                            <div>
                                <dt class="info-property text-xs text-ink-400">زمان ارسال:</dt>
                                <dd class="info-value leading-7 text-ink-700">
                                    @if($order->status == 'unpaid')
                                        در انتظار پرداخت
                                    @else
                                        بازه ۱۲ - ۱۵ تاریخ: {{ engToPersian(jdate($order->created_at)->addDays(5)->format('Y/m/d')) }}
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="info-property text-xs text-ink-400">کد مرسوله:</dt>
                                <dd class="info-value leading-7 text-ink-700">نامشخص</dd>
                            </div>

                            @if($order->address)
                                <div>
                                    <dt class="info-property text-xs text-ink-400">آدرس تحویل:</dt>
                                    <dd class="info-value leading-7 text-ink-700">{{ engToPersian($order->address->address) }}</dd>
                                </div>
                                <div>
                                    <dt class="info-property text-xs text-ink-400">تحویل گیرنده:</dt>
                                    <dd class="info-value leading-7 text-ink-700">{{ $order->address->name }}</dd>
                                </div>
                                <div>
                                    <dt class="info-property text-xs text-ink-400">شماره تماس:</dt>
                                    <dd class="info-value leading-7 text-ink-700">{{ engToPersian($order->address->mobile) }}@if($order->address->phone) - {{ engToPersian($order->address->area_code . $order->address->phone) }}@endif</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </details>
            @endforeach
        </div>
    @else
        <p class="py-10 text-center text-sm font-bold text-ink-400">هنوز سفارشی ثبت نکرده‌اید.</p>
    @endif

</section>
