@php
    $favLiked = auth()->check()
        && \App\Models\Favorite::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('parent', '!=', 0)
            ->exists();
@endphp

{{-- Heart button --}}
<button type="button" id="fav-btn" class="fav-btn {{ $favLiked ? 'is-liked' : '' }}" onclick="openFavorite();"
        title="افزودن به علاقه‌مندی‌ها" aria-label="افزودن به علاقه‌مندی‌ها">
    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5"/>
    </svg>
</button>

{{-- Folder picker --}}
<dialog id="fav-dialog">
    <div class="fav-box">
        <div class="fav-head">
            <h3>افزودن به علاقه‌مندی‌ها</h3>
            <button type="button" class="fav-close" onclick="closeFavorite();" aria-label="بستن"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </div>

        <p class="fav-product">{{ $product->title }}</p>

        <p class="fav-label">پوشه را انتخاب کنید</p>
        <ul id="fav-folders" class="fav-folders"></ul>

        <p class="fav-label">یا پوشه‌ی جدید بسازید</p>
        <input type="text" id="fav-new-folder" class="fav-input" maxlength="50" placeholder="نام پوشه‌ی جدید (اختیاری)">

        <p class="fav-hint">اگر پوشه‌ای انتخاب نکنید، کالا در پوشه‌ی پیش‌فرض ذخیره می‌شود.</p>

        <div class="fav-actions">
            <button type="button" class="fav-save" id="fav-save" onclick="saveFavorite();">افزودن</button>
            <button type="button" class="fav-remove" id="fav-remove" onclick="removeFavorite();" style="display:none;">حذف از علاقه‌مندی‌ها</button>
        </div>
    </div>
</dialog>

<style>
    .fav-btn { display: grid; place-items: center; flex-shrink: 0; width: 2.75rem; height: 2.75rem; border-radius: .875rem; border: 2px solid #e3e6f0; background: #fff; color: #8a91aa; cursor: pointer; transition: all .15s; }
    .fav-btn:hover { border-color: #fda4af; color: #f43f5e; }
    .fav-btn.is-liked { border-color: #fecdd3; background: #fff1f2; color: #f43f5e; }
    .fav-btn svg { fill: none; }
    .fav-btn.is-liked svg { fill: #f43f5e; }

    #fav-dialog { margin: auto; width: min(92vw, 26rem); max-width: none; padding: 0; border: 0; border-radius: 1.25rem; background: #fff; box-shadow: 0 24px 60px -20px rgba(21,24,38,.45); direction: rtl; }
    #fav-dialog::backdrop { background: rgba(21,24,38,.6); }
    .fav-box { padding: 1.25rem; }
    .fav-head { display: flex; align-items: center; justify-content: space-between; gap: .75rem; margin-bottom: .75rem; }
    .fav-head h3 { font-size: 1.05rem; font-weight: 900; color: #151826; margin: 0; }
    .fav-close { display: grid; place-items: center; padding: 0; width: 2.25rem; height: 2.25rem; border: 0; border-radius: .75rem; background: #f6f7fb; color: #4a5068; cursor: pointer; }
    .fav-close:hover { background: #eceef6; }
    .fav-product { margin: 0 0 1rem; font-size: .85rem; font-weight: 700; color: #6c7490; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
    .fav-label { margin: 0 0 .5rem; font-size: .85rem; font-weight: 900; color: #2a2f45; }
    .fav-folders { list-style: none; margin: 0 0 1rem; padding: 0; max-height: 12rem; overflow-y: auto; display: flex; flex-direction: column; gap: .4rem; }
    .fav-folders label { display: flex; align-items: center; gap: .6rem; padding: .6rem .8rem; border: 2px solid #e3e6f0; border-radius: .75rem; cursor: pointer; font-size: .9rem; font-weight: 700; color: #2a2f45; }
    .fav-folders label:hover { border-color: #c9bcff; }
    .fav-folders input { accent-color: #6844f0; width: 1rem; height: 1rem; }
    .fav-folders label.is-checked { border-color: #6844f0; background: #f3f1ff; }
    .fav-folders .fav-has { margin-right: auto; font-size: .75rem; font-weight: 700; color: #059669; }
    .fav-input { width: 100%; box-sizing: border-box; padding: .65rem .8rem; border: 2px solid #e3e6f0; border-radius: .75rem; font-size: .9rem; direction: rtl; outline: none; }
    .fav-input:focus { border-color: #6844f0; }
    .fav-hint { margin: .6rem 0 1rem; font-size: .75rem; color: #8a91aa; }
    .fav-actions { display: flex; flex-wrap: wrap; gap: .5rem; }
    .fav-save { flex: 1; padding: .75rem 1rem; border: 0; border-radius: .75rem; background: #6844f0; color: #fff; font-size: .95rem; font-weight: 900; cursor: pointer; }
    .fav-save:hover { background: #5a35d6; }
    .fav-remove { padding: .75rem 1rem; border: 0; border-radius: .75rem; background: #fff1f2; color: #e11d48; font-size: .85rem; font-weight: 900; cursor: pointer; }
    .fav-remove:hover { background: #ffe4e6; }
</style>

<script>
    (function () {
        var PRODUCT_ID = {{ $product->id }};
        var LOGGED_IN = {{ auth()->check() ? 'true' : 'false' }};
        var LOGIN_URL = '{{ route('login') }}';
        var dialog = document.getElementById('fav-dialog');

        function esc(text) {
            return $('<div>').text(text == null ? '' : text).html();
        }

        function setLiked(liked) {
            $('#fav-btn').toggleClass('is-liked', !!liked);
        }

        function toast(icon, title) {
            Swal.fire({position: 'top-start', icon: icon, title: title, showConfirmButton: false, timer: 2500});
        }

        window.openFavorite = function () {

            if (!LOGGED_IN) {
                Swal.fire({
                    icon: 'info',
                    title: 'ابتدا وارد شوید',
                    text: 'برای افزودن کالا به علاقه‌مندی‌ها باید وارد حساب کاربری خود شوید.',
                    showCancelButton: true,
                    confirmButtonText: 'ورود',
                    cancelButtonText: 'بعداً',
                }).then(function (result) {
                    if (result.isConfirmed) {
                        window.location = LOGIN_URL;
                    }
                });
                return;
            }

            $('#fav-new-folder').val('');

            $.get('/favorites/product/' + PRODUCT_ID, function (state) {

                var html = '';
                var selectedID = null;
                $.each(state.folders, function (i, folder) {
                    if (selectedID === null && folder.has) { selectedID = folder.id; }
                });
                if (selectedID === null) {
                    $.each(state.folders, function (i, folder) {
                        if (folder.is_default) { selectedID = folder.id; }
                    });
                }

                $.each(state.folders, function (i, folder) {
                    var selected = folder.id === selectedID;
                    html += '<li><label class="' + (selected ? 'is-checked' : '') + '">' +
                        '<input type="radio" name="fav-folder" value="' + folder.id + '"' + (selected ? ' checked' : '') + '>' +
                        '<span>' + esc(folder.title) + '</span>' +
                        (folder.has ? '<span class="fav-has">✓ اضافه شده</span>' : '') +
                        '</label></li>';
                });
                $('#fav-folders').html(html);
                $('#fav-remove').toggle(!!state.liked);
                setLiked(state.liked);

                if (!dialog.open) {
                    dialog.showModal();
                }
            }, 'json').fail(function () {
                toast('error', 'خطا در دریافت پوشه‌ها');
            });
        };

        window.closeFavorite = function () {
            if (dialog.open) {
                dialog.close();
            }
        };

        window.saveFavorite = function () {
            var newFolder = $.trim($('#fav-new-folder').val());
            var data = {};

            if (newFolder) {
                data.new_folder = newFolder;
            } else {
                var chosen = $('input[name=fav-folder]:checked').val();
                if (chosen) {
                    data.folder_id = chosen;
                }
            }

            $('#fav-save').prop('disabled', true);

            $.post('/favorites/product/' + PRODUCT_ID, data, function (response) {
                setLiked(true);
                closeFavorite();
                if (response.status === 'exists') {
                    toast('info', 'این کالا قبلاً در «' + response.folder + '» بوده');
                } else {
                    toast('success', 'به «' + response.folder + '» اضافه شد');
                }
            }, 'json').fail(function () {
                toast('error', 'افزودن انجام نشد. دوباره تلاش کنید.');
            }).always(function () {
                $('#fav-save').prop('disabled', false);
            });
        };

        window.removeFavorite = function () {
            $.post('/favorites/product/' + PRODUCT_ID + '/remove', {}, function () {
                setLiked(false);
                closeFavorite();
                toast('success', 'از علاقه‌مندی‌ها حذف شد');
            }, 'json').fail(function () {
                toast('error', 'حذف انجام نشد. دوباره تلاش کنید.');
            });
        };

        // highlight the chosen folder; typing a new folder name overrides the radio choice
        $(document).on('change', 'input[name=fav-folder]', function () {
            $('#fav-folders label').removeClass('is-checked');
            $(this).closest('label').addClass('is-checked');
        });

        // close when clicking the dark backdrop
        dialog.addEventListener('click', function (e) {
            if (e.target === dialog) {
                closeFavorite();
            }
        });
    })();
</script>
