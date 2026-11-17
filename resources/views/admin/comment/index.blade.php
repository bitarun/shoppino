@component('admin.layouts.content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">نظرات و دیدگاه‌ها</h3>

                    <div class="card-tools d-flex">
                        <form action="">
                            @if($status !== 'all')
                                <input type="hidden" name="status" value="{{ $status }}">
                            @endif
                            <div class="input-group input-group-sm" style="width: 250px;">
                                <input type="text" name="comment_search" class="form-control float-right"
                                       placeholder="جستجو در نظر، کاربر یا محصول" value="{{ request()->comment_search }}">

                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-default"><x-icon name="search" class="h-4 w-4"/></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Status filter --}}
                <div class="adm-tabs">
                    @foreach(['all' => 'همه', 'pending' => 'در انتظار تأیید', 'published' => 'منتشر شده'] as $key => $label)
                        <a href="{{ route('admin.comment.index', array_filter(['status' => $key === 'all' ? null : $key, 'comment_search' => request('comment_search')])) }}"
                           class="adm-tab {{ $status === $key ? 'active' : '' }}">
                            {{ $label }}
                            <em>{{ engToPersian($counts[$key]) }}</em>
                        </a>
                    @endforeach
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover">
                        <tbody>
                        <tr>
                            <td>ID</td>
                            <td>کاربر</td>
                            <td>محصول</td>
                            <td>نظر</td>
                            <td>تاریخ</td>
                            <td>عملیات‌ها</td>
                        </tr>
                        @forelse($comments as $comment)
                            @php
                                $positive = array_values(array_filter((array) json_decode($comment->positive, true)));
                                $negative = array_values(array_filter((array) json_decode($comment->negative, true)));
                                $product = $comment->commentable;
                                $userName = $comment->user ? trim($comment->user->first_name . ' ' . $comment->user->last_name) : 'کاربر حذف شده';
                            @endphp
                            <tr>
                                <td>{{ $comment->id }}</td>
                                <td>
                                    <div class="font-weight-bold">{{ $userName }}</div>
                                    @if($comment->user)
                                        <small class="text-muted dir-ltr d-inline-block">{{ $comment->user->email }}</small>
                                    @endif
                                </td>
                                <td class="adm-cell-product">
                                    @if($product)
                                        <a href="{{ url('/product/' . $product->id) }}" target="_blank">{{ \Illuminate\Support\Str::limit($product->title, 40) }}</a>
                                    @else
                                        <span class="text-muted">محصول حذف شده</span>
                                    @endif
                                </td>
                                <td class="adm-cell-comment">
                                    @if($comment->title)
                                        <div class="font-weight-bold">{{ $comment->title }}</div>
                                    @endif
                                    <div class="text-muted">{{ \Illuminate\Support\Str::limit($comment->comment, 90) }}</div>
                                </td>
                                <td>{{ jdate($comment->created_at)->format('%Y/%m/%d') }}</td>
                                <td class="d-flex">
                                    <button type="button" class="btn btn-sm btn-secondary comment-view"
                                            data-toggle="modal" data-target="#comment-modal"
                                            data-user="{{ $userName }}"
                                            data-product="{{ $product->title ?? '' }}"
                                            data-title="{{ $comment->title }}"
                                            data-comment="{{ $comment->comment }}"
                                            data-positive="{{ json_encode($positive, JSON_UNESCAPED_UNICODE) }}"
                                            data-negative="{{ json_encode($negative, JSON_UNESCAPED_UNICODE) }}">مشاهده
                                    </button>

                                    @can('approve-comment')
                                        <form action="{{ route('admin.comment.approve', $comment->id) }}" method="post">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $comment->approved ? 'btn-warning' : 'btn-success' }}">
                                                {{ $comment->approved ? 'لغو انتشار' : 'تأیید و انتشار' }}
                                            </button>
                                        </form>
                                    @endcan

                                    @can('delete-comment')
                                        <form action="{{ route('admin.comment.destroy', $comment->id) }}" method="post" class="delete-comment-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted" style="padding: 40px 0 !important;">نظری پیدا نشد.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    @include('admin.layouts.pagination', ['paginated' => $comments])
                </div>
            </div>
        </div>
    </div>

    {{-- Full comment --}}
    <div class="modal fade" id="comment-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">متن کامل نظر</h5>
                    <button type="button" class="close ml-0 mr-auto" data-dismiss="modal" aria-label="بستن">&times;</button>
                </div>
                <div class="modal-body">
                    <p class="cm-meta"><b>کاربر:</b> <span id="cm-user"></span></p>
                    <p class="cm-meta"><b>محصول:</b> <span id="cm-product"></span></p>
                    <h6 id="cm-title" class="cm-title"></h6>
                    <p id="cm-comment" class="cm-comment"></p>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="cm-points cm-pos" id="cm-pos-box"><b>نقاط قوت</b>
                                <ul id="cm-positive"></ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="cm-points cm-neg" id="cm-neg-box"><b>نقاط ضعف</b>
                                <ul id="cm-negative"></ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // fill the modal with plain text only (never HTML) so user-written comments can't inject markup
        $(document).on('click', '.comment-view', function () {
            var b = $(this);
            $('#cm-user').text(b.attr('data-user'));
            $('#cm-product').text(b.attr('data-product') || '—');
            $('#cm-title').text(b.attr('data-title') || '').toggle(!!b.attr('data-title'));
            $('#cm-comment').text(b.attr('data-comment'));

            [['positive', '#cm-positive', '#cm-pos-box'], ['negative', '#cm-negative', '#cm-neg-box']].forEach(function (cfg) {
                var items = [];
                try { items = JSON.parse(b.attr('data-' + cfg[0])) || []; } catch (e) {}
                var list = $(cfg[1]).empty();
                items.forEach(function (text) { list.append($('<li>').text(text)); });
                $(cfg[2]).toggle(items.length > 0);
            });
        });

        // confirm before deleting
        $(document).on('submit', '.delete-comment-form', function (e) {
            var form = this;
            e.preventDefault();
            Swal.fire({
                title: 'حذف نظر',
                text: 'این نظر برای همیشه حذف می‌شود. مطمئنی؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف شود',
                cancelButtonText: 'انصراف',
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    </script>
@endcomponent
