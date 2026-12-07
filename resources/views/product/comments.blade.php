@php
    // Width (in %) of the i-th (0..4) segment of a 5-segment score bar
    $segment = function ($score, $i) {
        return max(0, min(1, $score - $i)) * 100;
    };
@endphp

{{-- Users' scores --}}
<div id="score">

    <h3 class="mb-5 flex flex-wrap items-center gap-2 text-lg font-black text-ink-900">
        <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="star" class="h-5 w-5"/></span>
        امتیاز کاربران به:
        <span class="text-base font-bold text-ink-500">{{ $product->title }}</span>
    </h3>

    @php
        $hasPropertyList = !empty($properties) && count($properties) > 0;
        $avgOverallScore = ($comments->count() > 0 && !$hasPropertyList)
            ? round((float) $comments->pluck('overall_score')->filter(fn ($v) => !is_null($v))->avg(), 1)
            : null;
    @endphp

    @if($comments->count() > 0 && $hasPropertyList)
        <ul class="grid gap-3 sm:grid-cols-2">
            @foreach($properties as $property)
                <li class="flex items-center justify-between gap-4 rounded-xl bg-ink-50 px-4 py-3">
                    <p class="text-sm font-bold text-ink-700">{{ $property->title }}</p>
                    <div class="flex items-center gap-2">
                        <div class="flex gap-1" dir="ltr">
                            @for($i = 0; $i < 5; $i++)
                                <span class="h-2 w-6 overflow-hidden rounded-full bg-ink-200"><span class="block h-full rounded-full bg-emerald-500" style="width: {{ $segment($property->score, $i) }}%;"></span></span>
                            @endfor
                        </div>
                        <span class="w-8 text-xs font-black text-ink-600">{{ engToPersian($property->score) }}</span>
                    </div>
                </li>
            @endforeach
        </ul>
    @elseif($comments->count() > 0 && !is_null($avgOverallScore))
        <div class="rounded-xl bg-ink-50 px-4 py-3.5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <p class="text-sm font-bold text-ink-700">میانگین امتیاز کلی کاربران به این محصول</p>
                <div class="flex items-center gap-2">
                    <div class="flex gap-1" dir="ltr">
                        @for($i = 0; $i < 5; $i++)
                            <span class="h-2 w-6 overflow-hidden rounded-full bg-ink-200"><span class="block h-full rounded-full bg-emerald-500" style="width: {{ $segment($avgOverallScore, $i) }}%;"></span></span>
                        @endfor
                    </div>
                    <span class="w-10 text-xs font-black text-ink-700">{{ engToPersian($avgOverallScore) }} از ۵</span>
                </div>
            </div>
        </div>
    @else
        <div class="no-comment flex flex-col items-center gap-3 rounded-2xl bg-ink-50 py-10 text-center">
            <x-icon name="message-circle" class="h-10 w-10 text-ink-300"/>
            <p class="text-sm font-bold text-ink-500">هنوز برای این محصول نظری ثبت نشده است.</p>
        </div>
    @endif
</div>

<div id="send-comment" class="mt-6 rounded-2xl bg-gradient-to-l from-brand-50 to-white p-5 ring-1 ring-brand-100">
    <h3 class="font-black text-ink-900">شما هم می‌توانید در مورد این کالا نظر بدهید.</h3>
    <p class="mt-2 text-sm leading-7 text-ink-600">
        برای ثبت نظرات، نقد و بررسی شما لازم است ابتدا وارد حساب کاربری خود شوید. اگر این محصول را قبلاً
        از شاپینو خریده باشید، نظر شما به عنوان مالک محصول ثبت خواهد شد.
    </p>

    <a class="sp-btn-primary mt-4" href="{{ route('comment.create', $product->id) }}">
        <x-icon name="pencil" class="h-4 w-4"/>
        نظر خود را بنویسید
    </a>
</div>

@if($comments->count() > 0)
    <div id="user-comments" class="mt-8">

        <div class="sort mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-ink-100 pb-3">

            <p class="flex items-center gap-2 font-black text-ink-900">
                نظرات کاربران
                <span class="text-sm font-bold text-ink-400">({{ engToPersian($comments->count()) }} نظر)</span>
            </p>

            <div class="flex items-center gap-2 text-sm">
                <b class="hidden font-bold text-ink-500 sm:inline">مرتب‌سازی بر اساس:</b>
                <ul class="flex gap-1 rounded-xl bg-ink-50 p-1">
                    <li class="sort-item active cursor-pointer rounded-lg px-3 py-1.5 font-bold transition" onclick="sortComments(this, 'new');">جدیدترین نظرات</li>
                    <li class="sort-item cursor-pointer rounded-lg px-3 py-1.5 font-bold transition" onclick="sortComments(this, 'useful');">مفیدترین نظرات</li>
                </ul>
            </div>
        </div>

        <ul class="space-y-4">
            @foreach($comments as $comment)
                @php
                    $userOrdersProducts = $comment->user->orders()->get()->map(function ($item) {
                        return $item->products->pluck('id');
                    });
                    $positives = json_decode($comment->positive);
                    $negatives = json_decode($comment->negative);
                @endphp
                <li class="comment rounded-2xl p-4 ring-1 ring-ink-100 sm:p-5" id="comment{{ $comment->id }}">

                    <div class="header flex flex-wrap items-center justify-between gap-3">
                        <div class="user-name flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-full bg-brand-100 font-black text-brand-700">{{ mb_substr($comment->user->first_name, 0, 1) }}</span>
                            <div>
                                <p class="name text-sm font-black text-ink-900" style="display:flex;flex-wrap:wrap;align-items:center;gap:.25rem .5rem;">
                                    <span>{{ $comment->user->first_name.' '.$comment->user->last_name }}</span>
                                    @if($userOrdersProducts->has($product->id))
                                        <span class="rounded-md bg-emerald-50 px-1.5 py-0.5 text-[11px] font-bold text-emerald-700" style="white-space:nowrap;">خریدار این محصول</span>
                                    @endif
                                </p>
                                <span class="date text-xs text-ink-400">{{ engToPersian(jdate($comment->created_at)->format('%Y/%m/%d')) }}</span>
                            </div>
                        </div>

                        <div class="like comment-react-{{ $comment->id }} flex items-center gap-2 text-xs text-ink-500">
                            <p class="hidden sm:block">آیا این نظر برایتان مفید بود؟</p>
                            <button type="button" onclick="commentReaction({{ $comment->id }}, 1);"
                                    class="like-btn react-btn inline-flex items-center gap-1 rounded-lg bg-ink-50 px-2.5 py-1.5 font-bold transition hover:bg-emerald-50 hover:text-emerald-700 {{ $comment->user_like ? 'active' : '' }}">
                                <x-icon name="thumbs-up" class="h-4 w-4"/><span class="count">{{ engToPersian($comment->likes) }}</span>
                            </button>
                            <button type="button" onclick="commentReaction({{ $comment->id }}, 0);"
                                    class="dislike-btn react-btn inline-flex items-center gap-1 rounded-lg bg-ink-50 px-2.5 py-1.5 font-bold transition hover:bg-rose-50 hover:text-rose-700 {{ $comment->user_dislike ? 'active' : '' }}">
                                <x-icon name="thumbs-down" class="h-4 w-4"/><span class="count">{{ engToPersian($comment->dislikes) }}</span>
                            </button>
                        </div>
                    </div>

                    <div class="content mt-4 grid gap-4 md:grid-cols-3">

                        @php
                            $cScores = commentScores($comment->id);
                        @endphp
                        <div class="rate">
                            @if($cScores->count() > 0)
                                <ul class="space-y-2">
                                    @foreach($cScores as $score)
                                        <li class="flex items-center justify-between gap-3 text-xs">
                                            <p class="text-ink-500">{{ $score->title }}</p>
                                            <div class="flex gap-0.5" dir="ltr">
                                                @for($i = 0; $i < 5; $i++)
                                                    <span class="h-1.5 w-4 rounded-full {{ $i < $score->score ? 'bg-emerald-500' : 'bg-ink-200' }}"></span>
                                                @endfor
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @elseif(!is_null($comment->overall_score))
                                <div class="rounded-xl bg-ink-50 p-3">
                                    <div class="mb-1.5 flex items-center justify-between gap-2 text-xs">
                                        <span class="font-bold text-ink-600">امتیاز کاربر به محصول</span>
                                        <span class="rounded-md bg-brand-50 px-2 py-0.5 font-black text-brand-700">{{ engToPersian($comment->overall_score) }} از ۵</span>
                                    </div>
                                    <div class="flex gap-0.5" dir="ltr">
                                        @for($i = 0; $i < 5; $i++)
                                            <span class="h-1.5 flex-1 rounded-full {{ $i < (int) $comment->overall_score ? 'bg-emerald-500' : 'bg-ink-200' }}"></span>
                                        @endfor
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="description md:col-span-2">
                            <h3 class="font-black text-ink-900">{{ $comment->title }}</h3>

                            @if($positives)
                                <ul class="strong mt-3 space-y-1">
                                    @foreach($positives as $positive)
                                        <li class="flex items-start gap-2 text-sm text-emerald-700"><x-icon name="plus" class="mt-1 h-4 w-4"/>{{ $positive }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            @if($negatives)
                                <ul class="weak mt-2 space-y-1">
                                    @foreach($negatives as $negative)
                                        <li class="flex items-start gap-2 text-sm text-rose-700"><x-icon name="minus" class="mt-1 h-4 w-4"/>{{ $negative }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            <p class="mt-3 text-sm leading-8 text-ink-700">{{ $comment->comment }}</p>
                        </div>

                    </div>

                </li>
            @endforeach
        </ul>
    </div>

    <style>
        .sp .sort-item { color: #6c7490; }
        .sp .sort-item.active { background: #fff; color: #5a35d6; box-shadow: 0 1px 3px rgba(21,24,38,.12); }
        .sp .react-btn.active { background: #f3f1ff; color: #5a35d6; }
    </style>

    <script>

        $(document).ready(function () {
            var hash = window.location.hash;
            if (hash && /^#comment\d+$/.test(hash) && $(hash).length) {
                $('html, body').animate({
                    scrollTop: $(hash).offset().top - 140
                }, 600);
            }
        });

        function escapeHtml(text) {
            return $('<div>').text(text == null ? '' : text).html();
        }

        function faDigits(value) {
            return String(value).replace(/\d/g, function (d) {
                return '۰۱۲۳۴۵۶۷۸۹'[d];
            });
        }

        function icon(name, cls) {
            return '<svg class="' + cls + '"><use href="/images/icons.svg#i-' + name + '"></use></svg>';
        }

        function commentCard(value) {

            var buyer = value['buyer'] === 1 ? '<span class="rounded-md bg-emerald-50 px-1.5 py-0.5 text-[11px] font-bold text-emerald-700" style="white-space:nowrap;">خریدار این محصول</span>' : '';
            var userName = String(value['user_name'] || '');

            var rates = '';
            if (value['scores'] && value['scores'].length > 0) {
                $.each(value['scores'], function (index, score) {
                    var bars = '';
                    for (var j = 0; j < 5; j++) {
                        bars += '<span class="h-1.5 w-4 rounded-full ' + (j < score['score'] ? 'bg-emerald-500' : 'bg-ink-200') + '"></span>';
                    }
                    rates += '<li class="flex items-center justify-between gap-3 text-xs"><p class="text-ink-500">' + escapeHtml(score['title']) + '</p><div class="flex gap-0.5" dir="ltr">' + bars + '</div></li>';
                });
            } else if (value['overall_score'] !== null && value['overall_score'] !== undefined) {
                var oScore = parseInt(value['overall_score'], 10) || 0;
                var oBars = '';
                for (var j = 0; j < 5; j++) {
                    oBars += '<span class="h-1.5 flex-1 rounded-full ' + (j < oScore ? 'bg-emerald-500' : 'bg-ink-200') + '"></span>';
                }
                rates = '<div class="rounded-xl bg-ink-50 p-3"><div class="mb-1.5 flex items-center justify-between gap-2 text-xs"><span class="font-bold text-ink-600">امتیاز کاربر به محصول</span><span class="rounded-md bg-brand-50 px-2 py-0.5 font-black text-brand-700">' + faDigits(oScore) + ' از ۵</span></div><div class="flex gap-0.5" dir="ltr">' + oBars + '</div></div>';
            }

            var positives = '';
            $.each(safeJson(value['positive']), function (index, positive) {
                positives += '<li class="flex items-start gap-2 text-sm text-emerald-700">' + icon('plus', 'mt-1 h-4 w-4') + escapeHtml(positive) + '</li>';
            });

            var negatives = '';
            $.each(safeJson(value['negative']), function (index, negative) {
                negatives += '<li class="flex items-start gap-2 text-sm text-rose-700">' + icon('minus', 'mt-1 h-4 w-4') + escapeHtml(negative) + '</li>';
            });

            var id = value['id'];

            return '<li class="comment rounded-2xl p-4 ring-1 ring-ink-100 sm:p-5" id="comment' + id + '">' +
                '<div class="header flex flex-wrap items-center justify-between gap-3">' +
                '<div class="user-name flex items-center gap-3"><span class="grid h-10 w-10 place-items-center rounded-full bg-brand-100 font-black text-brand-700">' + escapeHtml(userName.charAt(0)) + '</span>' +
                '<div><p class="name text-sm font-black text-ink-900" style="display:flex;flex-wrap:wrap;align-items:center;gap:.25rem .5rem;"><span>' + escapeHtml(userName) + '</span>' + buyer + '</p><span class="date text-xs text-ink-400">' + faDigits(escapeHtml(value['date'])) + '</span></div></div>' +
                '<div class="like comment-react-' + id + ' flex items-center gap-2 text-xs text-ink-500"><p class="hidden sm:block">آیا این نظر برایتان مفید بود؟</p>' +
                '<button type="button" onclick="commentReaction(' + id + ', 1);" class="like-btn react-btn inline-flex items-center gap-1 rounded-lg bg-ink-50 px-2.5 py-1.5 font-bold transition hover:bg-emerald-50 hover:text-emerald-700 ' + (value['user_like'] === true ? 'active' : '') + '">' + icon('thumbs-up', 'h-4 w-4') + '<span class="count">' + faDigits(value['likes']) + '</span></button>' +
                '<button type="button" onclick="commentReaction(' + id + ', 0);" class="dislike-btn react-btn inline-flex items-center gap-1 rounded-lg bg-ink-50 px-2.5 py-1.5 font-bold transition hover:bg-rose-50 hover:text-rose-700 ' + (value['user_dislike'] === true ? 'active' : '') + '">' + icon('thumbs-down', 'h-4 w-4') + '<span class="count">' + faDigits(value['dislikes']) + '</span></button>' +
                '</div></div>' +
                '<div class="content mt-4 grid gap-4 md:grid-cols-3"><div class="rate"><ul class="space-y-2">' + rates + '</ul></div>' +
                '<div class="description md:col-span-2"><h3 class="font-black text-ink-900">' + escapeHtml(value['title']) + '</h3>' +
                (positives ? '<ul class="strong mt-3 space-y-1">' + positives + '</ul>' : '') +
                (negatives ? '<ul class="weak mt-2 space-y-1">' + negatives + '</ul>' : '') +
                '<p class="mt-3 text-sm leading-8 text-ink-700">' + escapeHtml(value['comment']) + '</p></div></div></li>';
        }

        function safeJson(text) {
            try {
                var parsed = JSON.parse(text);
                return Array.isArray(parsed) ? parsed : [];
            } catch (e) {
                return [];
            }
        }

        function sortComments(tag, type) {
            $('.sort').find('li').removeClass('active');
            $(tag).addClass('active');

            $.ajax({
                type: 'POST',
                url: '{{ route('comment.sort', $product->id) }}',
                data: {type: type},
                success: function (msg) {

                    var list = $('#user-comments > ul');
                    list.html('');

                    $.each(msg, function (index, value) {
                        list.append(commentCard(value));
                    });
                },
                error: function () {
                    Swal.fire({icon: 'error', title: 'خطا', text: 'مرتب‌سازی نظرات انجام نشد. لطفاً دوباره تلاش کنید.', confirmButtonText: 'باشه'});
                }
            });
        }

        function commentReaction(commentID, type) {

            var reaction = type === 1 ? 'like' : 'dislike';

            $.ajax({
                type: 'POST',
                url: '/comment/' + commentID + '/reaction',
                data: {'type': type},
                success: function (msg) {
                    Swal.fire({
                        position: 'top-start',
                        icon: 'success',
                        title: 'انجام شد.',
                        showConfirmButton: false,
                        timer: 1200,
                    })

                    var box = $('.comment-react-' + commentID);
                    var button = box.find('.' + reaction + '-btn');

                    box.find('.count').text(faDigits(msg.oldReact));
                    button.find('.count').text(faDigits(msg.reaction));

                    if (button.hasClass('active')) {
                        button.removeClass('active');
                    } else {
                        box.find('.react-btn').removeClass('active');
                        button.addClass('active');
                    }
                },
                error: function (xhr) {
                    var needLogin = xhr.status === 401 || xhr.status === 419 || xhr.status === 302;
                    Swal.fire({
                        icon: 'warning',
                        title: needLogin ? 'ابتدا وارد شوید' : 'خطا',
                        text: needLogin ? 'برای ثبت نظر خود درباره این دیدگاه، لازم است وارد حساب کاربری شوید.' : 'ثبت واکنش انجام نشد. لطفاً دوباره تلاش کنید.',
                        confirmButtonText: 'باشه',
                    });
                },
            });
        }

    </script>
@endif
