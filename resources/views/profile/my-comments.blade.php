<section id="my-comments" class="hidden">

    @if(count($comments))
        <ul class="space-y-3">
            @foreach($comments as $comment)
                <li class="value flex flex-wrap items-center justify-between gap-3 rounded-2xl p-4 ring-1 ring-ink-100">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs text-ink-400">نظر برای</p>
                        <p class="truncate font-bold text-ink-900">{{ $comment->commentable?->title ?? 'این کالا دیگر وجود ندارد' }}</p>
                        <div class="mt-1 flex flex-wrap items-center gap-3 text-xs text-ink-500">
                            <span class="inline-flex items-center gap-1"><x-icon name="thumbs-up" class="h-4 w-4"/>{{ engToPersian($comment->likes) }} می پسندم</span>
                            <span class="rounded-md px-2 py-0.5 font-bold {{ $comment->approved ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $comment->approved ? 'منتشر شده' : 'منتشر نشده' }}</span>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        {{-- Only published comments exist on the product page, so only they can be viewed there --}}
                        @if($comment->approved && $comment->commentable)
                            <a href="{{ url('/product/'.$comment->commentable->id.'#comment'.$comment->id) }}" class="grid h-9 w-9 place-items-center rounded-lg bg-ink-50 text-ink-600 hover:bg-brand-50 hover:text-brand-700" title="مشاهده نظر"><x-icon name="eye" class="h-4 w-4"/></a>
                        @else
                            <span class="grid h-9 w-9 cursor-not-allowed place-items-center rounded-lg bg-ink-50 text-ink-300" title="این نظر در صفحه‌ی محصول دیده نمی‌شود"><x-icon name="eye-off" class="h-4 w-4"/></span>
                        @endif
                        @if($comment->commentable)
                            <a href="{{ route('comment.edit', ['comment' => $comment->id, 'from' => 'profile']) }}" class="grid h-9 w-9 place-items-center rounded-lg bg-ink-50 text-ink-600 hover:bg-brand-50 hover:text-brand-700" title="ویرایش نظر"><x-icon name="pencil" class="h-4 w-4"/></a>
                        @endif
                        <button type="button" class="grid h-9 w-9 place-items-center rounded-lg bg-ink-50 text-ink-600 hover:bg-rose-50 hover:text-rose-600" title="حذف نظر" onclick="deleteComment({{ $comment->id }}, this);"><x-icon name="trash-2" class="h-4 w-4"/></button>
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p class="py-10 text-center text-sm font-bold text-ink-400">هنوز نظری ثبت نکرده‌اید.</p>
    @endif

</section>

<script>

    function deleteComment(commentID, tag) {

        var comment = $(tag).closest('li.value');

        Swal.fire({
            icon: 'warning',
            title: 'حذف نظر',
            text: 'این نظر حذف شود؟',
            showCancelButton: true,
            confirmButtonText: 'بله، حذف شود',
            cancelButtonText: 'انصراف',
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            $.ajax({
                type: 'DELETE',
                url: '/comment/' + commentID,
                data: {},
                success: function () {
                    comment.remove();
                },
                error: function () {
                    Swal.fire({icon: 'error', title: 'خطا', text: 'حذف نظر انجام نشد. لطفاً دوباره تلاش کنید.', confirmButtonText: 'باشه'});
                }
            });
        });
    }

</script>
