@component('layouts.content')

    @php
        $allProperties = isset($properties) ? $properties->get() : collect();
        $hasProps = isset($hasProperties) ? $hasProperties : ($allProperties->count() > 0);
        $editing = isset($comment);
    @endphp

    <div class="sp">
        <main id="main" class="container pb-12 pt-6">

            <nav class="mb-4 flex flex-wrap items-center gap-1.5 text-sm text-ink-500" aria-label="مسیر">
                <a href="{{ route('index') }}" class="inline-flex items-center gap-1 hover:text-brand-700"><x-icon name="home" class="h-4 w-4"/>فروشگاه اینترنتی شاپینو</a>
                <x-icon name="chevron-left" class="h-4 w-4 text-ink-300"/>
                <a href="{{ route('product', $product->id) }}" class="line-clamp-1 hover:text-brand-700">{{ $product->title }}</a>
                <x-icon name="chevron-left" class="h-4 w-4 text-ink-300"/>
                <span class="font-bold text-ink-800">نظرات کاربران</span>
            </nav>

            <form
                action="@if($editing) {{ route('comment.update', $comment->id) }} @else {{ route('comment.store', $product->id) }} @endif"
                method="post" id="comment-form">
                @csrf
                @if($editing)
                    @method('PATCH')
                    <input type="hidden" name="from" value="{{ old('from', request('from')) }}">
                @endif

                <div id="add-score" class="grid items-start gap-6 lg:grid-cols-12">

                    {{-- Product + scores --}}
                    <aside class="sp-card p-5 lg:sticky lg:top-40 lg:col-span-4">
                        <div class="image text-center">
                            <div class="mx-auto grid h-40 w-40 place-items-center overflow-hidden rounded-2xl bg-ink-50">
                                <img src="/images/products/{{ $product->id }}/product-{{ $product->id }}.jpg" alt="{{ $product->title }}" class="h-full w-full object-contain p-2" onerror="this.style.opacity=0">
                            </div>
                            <p class="fa-title mt-3 text-sm font-bold leading-7 text-ink-900">{{ $product->title }}</p>
                            <p class="en-title dir-ltr mt-0.5 text-xs text-ink-400">{{ $product->en_title }}</p>
                        </div>

                        <div class="score mt-5 border-t border-ink-100 pt-4">
                            <p class="title mb-3 font-black text-ink-900">امتیاز شما به این محصول</p>

                            <div class="space-y-4">
                                @if($hasProps)
                                    @foreach($allProperties as $property)
                                        @php
                                            $savedScore = $editing
                                                ? (optional(DB::table('product_scores')->where('property_id', $property->id)->where('comment_id', $comment->id)->first())->score ?? 3)
                                                : 3;
                                        @endphp
                                        <div class="score-one">
                                            <div class="mb-1 flex items-center justify-between text-sm">
                                                <p class="text-ink-700">{{ $property->title }}</p>
                                                <span class="score-value rounded-md bg-brand-50 px-2 py-0.5 text-xs font-black text-brand-700" id="value-{{ $property->id }}">{{ engToPersian($savedScore) }}</span>
                                            </div>

                                            @if($editing)
                                                {{-- Scores of an existing comment can not be changed --}}
                                                <input type="hidden" id="property-{{ $property->id }}" name="property-{{ $property->id }}" value="{{ $savedScore }}">
                                                <div class="flex gap-1" dir="ltr">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <span class="h-2 flex-1 rounded-full {{ $i <= $savedScore ? 'bg-emerald-500' : 'bg-ink-200' }}"></span>
                                                    @endfor
                                                </div>
                                            @else
                                                <input type="range" min="1" max="5" step="1" value="{{ $savedScore }}" id="property-{{ $property->id }}" name="property-{{ $property->id }}"
                                                       class="h-2 w-full cursor-pointer accent-brand-600" oninput="document.getElementById('value-{{ $property->id }}').textContent = faDigits(this.value);">
                                                <div class="mt-1 flex justify-between text-[11px] text-ink-400"><span>خیلی بد</span><span>عالی</span></div>
                                            @endif
                                        </div>
                                    @endforeach
                                @else
                                    @php
                                        $savedOverall = $editing
                                            ? ($comment->overall_score ?? 4)
                                            : (old('overall_score') ?? 4);
                                    @endphp
                                    <div class="score-one">
                                        <div class="mb-1 flex items-center justify-between text-sm">
                                            <p class="text-ink-700">امتیاز کلی به محصول (از ۱ تا ۵)</p>
                                            <span class="score-value rounded-md bg-brand-50 px-2 py-0.5 text-xs font-black text-brand-700" id="value-overall-score">{{ engToPersian($savedOverall) }}</span>
                                        </div>

                                        @if($editing)
                                            <input type="hidden" id="overall_score" name="overall_score" value="{{ $savedOverall }}">
                                            <div class="flex gap-1" dir="ltr">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <span class="h-2 flex-1 rounded-full {{ $i <= $savedOverall ? 'bg-emerald-500' : 'bg-ink-200' }}"></span>
                                                @endfor
                                            </div>
                                        @else
                                            <input type="range" min="1" max="5" step="1" value="{{ $savedOverall }}" id="overall_score" name="overall_score"
                                                   class="h-2 w-full cursor-pointer accent-brand-600" oninput="document.getElementById('value-overall-score').textContent = faDigits(this.value);">
                                            <div class="mt-1 flex justify-between text-[11px] text-ink-400"><span>۱ (خیلی بد)</span><span>۵ (عالی)</span></div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </aside>

                    {{-- Comment form --}}
                    <section id="add-comment" class="sp-card p-5 sm:p-6 lg:col-span-8">

                        @include('layouts.errors')

                        <p class="title mb-5 font-black leading-8 text-ink-900">دیگران را با نوشتن نقد، بررسی و نظرات خود، برای انتخاب این محصول راهنمایی کنید.</p>

                        <div class="row1">
                            <label class="sp-label" for="comment-title">عنوان نقد و بررسی شما <b class="sp-req">* (اجباری)</b></label>
                            <input id="comment-title" class="sp-input" type="text" name="title" value="{{ $editing ? old('title', $comment->title) : old('title') }}">
                        </div>

                        <div class="row2 mt-5 grid gap-5 sm:grid-cols-2">
                            <div class="positive">
                                <p class="mb-2 flex items-center gap-1.5 text-sm font-black text-emerald-700"><x-icon name="plus" class="h-4 w-4"/>نقاط قوت</p>
                                <div class="space-y-2" data-list="positive">
                                    @if($editing && $comment->positive != null)
                                        @foreach(json_decode($comment->positive) as $positive)
                                            <input class="sp-input" name="positive[]" value="{{ $positive }}">
                                        @endforeach
                                    @else
                                        <input class="sp-input" name="positive[]" value="">
                                    @endif
                                </div>
                                <button type="button" class="add-more mt-2 inline-flex items-center gap-1 text-xs font-bold text-brand-700" onclick="addInputBox(this, 'positive');"><x-icon name="plus" class="h-4 w-4"/>افزودن مورد</button>
                            </div>

                            <div class="negative">
                                <p class="mb-2 flex items-center gap-1.5 text-sm font-black text-rose-700"><x-icon name="minus" class="h-4 w-4"/>نقاط ضعف</p>
                                <div class="space-y-2" data-list="negative">
                                    @if($editing && $comment->negative != null)
                                        @foreach(json_decode($comment->negative) as $negative)
                                            <input class="sp-input" name="negative[]" value="{{ $negative }}">
                                        @endforeach
                                    @else
                                        <input class="sp-input" name="negative[]" value="">
                                    @endif
                                </div>
                                <button type="button" class="add-more mt-2 inline-flex items-center gap-1 text-xs font-bold text-brand-700" onclick="addInputBox(this, 'negative');"><x-icon name="plus" class="h-4 w-4"/>افزودن مورد</button>
                            </div>
                        </div>

                        <div class="row3 mt-5">
                            <label class="sp-label" for="comment-text">متن نقد و بررسی شما <b class="sp-req">* (اجباری)</b></label>
                            <textarea id="comment-text" name="comment" rows="6" class="sp-input resize-y">{{ $editing ? old('comment', $comment->comment) : old('comment') }}</textarea>
                        </div>

                        <div class="mt-6 flex justify-end gap-2">
                            <a href="{{ request('from') === 'profile' ? url('/profile?activeTab=comments#tab') : route('product', $product->id) }}" class="sp-btn bg-ink-100 text-ink-700 hover:bg-ink-200">انصراف</a>
                            <button type="submit" class="sp-btn-primary">ثبت نقد و بررسی</button>
                        </div>

                    </section>

                </div>

            </form>

        </main>
    </div>

    <script>
        function faDigits(value) {
            return String(value).replace(/\d/g, function (d) {
                return '۰۱۲۳۴۵۶۷۸۹'[d];
            });
        }

        function addInputBox(tag, name) {
            var list = $(tag).parent().find('[data-list="' + name + '"]');
            list.append($('<input class="sp-input">').attr('name', name + '[]').val(''));
        }
    </script>

@endcomponent
