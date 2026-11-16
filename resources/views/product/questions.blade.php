<h3 class="mb-4 flex items-center gap-2 text-lg font-black text-ink-900">
    <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="circle-alert" class="h-5 w-5"/></span>
    پرسش خود را مطرح نمایید
</h3>

<form action="{{ route('question.store', $product->id) }}" method="post" id="question-form" class="rounded-2xl bg-ink-50 p-4">
    @csrf
    <textarea name="question" rows="4" required minlength="5" placeholder="متن پرسش خود را اینجا بنویسید..."
              class="w-full resize-y rounded-xl bg-white p-4 text-sm leading-7 ring-1 ring-ink-200 transition placeholder:text-ink-400 focus:ring-2 focus:ring-brand-400"></textarea>
    <p class="mt-1 hidden text-xs font-bold text-rose-600" data-error>متن پرسش باید حداقل ۵ کاراکتر باشد.</p>

    <div class="mt-3 flex items-center justify-between gap-3">
        @if(! auth()->user())
            <p class="text-xs text-ink-500">برای ثبت پرسش لازم است <a href="{{ route('login') }}" class="font-bold text-brand-700">وارد حساب کاربری</a> شوید.</p>
        @else
            <span></span>
        @endif
        <button type="submit" class="sp-btn-primary">ثبت پرسش</button>
    </div>
</form>

<div class="mt-8 space-y-6">
    @if($product->questions()->count() > 0)

        @foreach($questions as $question)

            <div class="space-y-3">

                <div class="user-question rounded-2xl p-4 ring-1 ring-ink-100">
                    <div class="header flex flex-wrap items-center gap-2 text-xs text-ink-500">
                        <span class="rounded-md bg-brand-50 px-2 py-0.5 font-black text-brand-700">پرسش</span>
                        <p>توسط {{ $question->user->first_name.' '.$question->user->last_name }} - {{ engToPersian(jdate($question->created_at)->format('%Y/%m/%d')) }}</p>
                    </div>
                    <div class="content mt-3 text-sm leading-8 text-ink-800">{{ $question->question }}</div>

                    <button type="button" class="reply-to-question mt-3 inline-flex items-center gap-1.5 text-sm font-bold text-brand-700 hover:text-brand-800" onclick="document.getElementById('answer-modal-{{ $question->id }}').showModal();">
                        <x-icon name="pencil" class="h-4 w-4"/>
                        به این پرسش پاسخ دهید
                    </button>
                </div>

                @if($question->answers->count() > 0)
                    <div class="space-y-3 pr-4 sm:pr-8">
                        @foreach($question->answers as $answer)
                            <div class="answer rounded-2xl bg-emerald-50/60 p-4 ring-1 ring-emerald-100">
                                <div class="header flex flex-wrap items-center gap-2 text-xs text-ink-500">
                                    <span class="rounded-md bg-emerald-100 px-2 py-0.5 font-black text-emerald-700">پاسخ</span>
                                    <p>توسط {{ $answer->user->first_name.' '.$answer->user->last_name }} - {{ engToPersian(jdate($answer->created_at)->format('%Y/%m/%d')) }}</p>
                                </div>
                                <div class="content mt-3 text-sm leading-8 text-ink-800"><p>{{ $answer->question }}</p></div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <dialog id="answer-modal-{{ $question->id }}" class="m-auto w-[min(92vw,32rem)] rounded-3xl bg-white p-0 shadow-lift backdrop:bg-ink-900/60">
                <form action="{{ route('question.store', $product->id) }}" method="post" id="answer-form-{{ $question->id }}" class="sp p-5" onsubmit="return checkLength(this);">
                    @csrf
                    <h5 class="mb-3 font-black text-ink-900">پاسخ خود را وارد کنید</h5>
                    <label class="mb-1 block text-xs font-bold text-ink-500">متن پاسخ:</label>
                    <textarea name="question" rows="5" required minlength="5" class="w-full resize-y rounded-xl bg-ink-50 p-4 text-sm leading-7 ring-1 ring-ink-200 focus:bg-white focus:ring-2 focus:ring-brand-400"></textarea>
                    <p class="mt-1 hidden text-xs font-bold text-rose-600" data-error>متن پاسخ باید حداقل ۵ کاراکتر باشد.</p>
                    <input type="hidden" name="parent" value="{{ $question->id }}">

                    <div class="mt-4 flex justify-end gap-2">
                        <button type="button" class="sp-btn bg-ink-100 text-ink-700 hover:bg-ink-200" onclick="this.closest('dialog').close();">انصراف</button>
                        <button type="submit" class="sp-btn-primary">ثبت پاسخ</button>
                    </div>
                </form>
            </dialog>
        @endforeach
    @else
        <div class="flex flex-col items-center gap-3 rounded-2xl bg-ink-50 py-10 text-center">
            <x-icon name="circle-alert" class="h-10 w-10 text-ink-300"/>
            <p class="text-sm font-bold text-ink-500">هنوز پرسشی برای این کالا ثبت نشده است. اولین نفر باشید!</p>
        </div>
    @endif
</div>

<script>

    /* Client side check, so the user sees the problem right away */
    function checkLength(form) {
        var value = $.trim($(form).find('textarea[name="question"]').val());
        var error = $(form).find('[data-error]');

        if (value.length < 5) {
            error.removeClass('hidden');
            return false;
        }

        error.addClass('hidden');
        return true;
    }

    $('#question-form').on('submit', function () {
        return checkLength(this);
    });

    /* Close the answer dialog when clicking on the backdrop */
    $('dialog[id^="answer-modal-"]').on('click', function (e) {
        if (e.target === this) {
            this.close();
        }
    });

</script>
