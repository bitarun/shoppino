<section id="favorite-list" class="hidden">

    <ul class="sp-scroll flex gap-2 overflow-x-auto px-1 pb-2 pt-1">
        <li class="all-folders folder-item active" onclick="showFavorites(0);">
            <a class="folder-link">
                <x-icon name="list" class="h-4 w-4"/>
                <p>همه پوشه ها</p>
            </a>
        </li>

        @foreach($folders as $folder)
            <li class="custom-folders folder-item" onclick="showFavorites({{ $folder->id }});">
                <a class="folder-link">
                    <x-icon name="heart" class="h-4 w-4"/>
                    <p>{{ $folder->title }}</p>
                    @unless($folder->is_default)
                    <i class="edit-icon grid h-6 w-6 place-items-center rounded-md hover:bg-white/60" onclick="editFolder(this);" title="ویرایش نام پوشه"><x-icon name="pencil" class="h-3.5 w-3.5"/></i>
                    <span class="save-name hidden rounded-md bg-emerald-500 px-2 py-0.5 text-xs font-bold text-white" onclick="saveFolderName(this , {{ $folder->id }});">ذخیره</span>
                    <span class="delete-folder hidden rounded-md bg-rose-500 px-2 py-0.5 text-xs font-bold text-white" onclick="deleteFavorite({{ $folder->id }}, this);">حذف</span>
                    @endunless
                </a>
            </li>
        @endforeach
    </ul>

    <div class="items mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3"></div>

    <p id="favorites-empty" class="hidden py-10 text-center text-sm font-bold text-ink-400">آیتمی در این پوشه وجود ندارد.</p>

</section>

<style>
    @media (max-width: 1023px) { .sp #favorite-list > ul { flex-wrap: wrap; overflow: visible; } }
    .sp .folder-item { cursor: pointer; flex-shrink: 0; }
    .sp .folder-link { display: flex; align-items: center; gap: .5rem; border-radius: .75rem; background: #f6f7fb; padding: .5rem .9rem; font-size: .875rem; font-weight: 700; color: #4a5068; transition: background .15s, color .15s; }
    .sp .folder-item.active .folder-link { background: #f3f1ff; color: #5a35d6; box-shadow: 0 0 0 2px #6844f0; }
    .sp .folder-link input { width: 8rem; border-radius: .375rem; background: #fff; padding: .125rem .5rem; box-shadow: 0 0 0 1px #d0d4e4; }
    .sp .edit-icon { cursor: pointer; }
</style>

<script>

    function escapeHtml(text) {
        return $('<div>').text(text == null ? '' : text).html();
    }

    /*Favorite List*/

    var favListFolder = $('#favorite-list').find('ul li');

    favListFolder.click(function () {
        favListFolder.removeClass('active');
        $(this).addClass('active');
    });

    /*Show the Favorite List By click on the Folders*/

    var currentFavFolder = 0;

    function showFavorites(folderID) {

        currentFavFolder = folderID;
        var url = '/profile/favorites/' + folderID;
        $('.items').html('');
        $('#favorites-empty').addClass('hidden');

        $.post(url, {}, function (msg) {

            $('#favorites-empty').toggleClass('hidden', msg.length > 0);

            $.each(msg, function (index, val) {

                var pid = parseInt(val['product_id'], 10);
                var fid = parseInt(val['id'], 10);

                var likedItem = '<div class="liked-item relative flex gap-3 rounded-2xl p-3 ring-1 ring-ink-100">' +
                    '<a href="/product/' + pid + '" class="grid h-20 w-20 shrink-0 place-items-center overflow-hidden rounded-xl bg-ink-50"><span class="image"><img src="/images/products/' + pid + '/product-' + pid + '.jpg" alt="" class="h-20 w-20 object-contain p-1" onerror="this.style.opacity=0"></span></a>' +
                    '<h4 class="min-w-0 flex-1 text-sm font-bold leading-7 text-ink-800"><a href="/product/' + pid + '" class="line-clamp-3 hover:text-brand-700">' + escapeHtml(val['product_title']) + '</a></h4>' +
                    '<button type="button" class="delete grid h-8 w-8 shrink-0 place-items-center rounded-lg text-ink-400 hover:bg-rose-50 hover:text-rose-600" title="حذف از علاقه مندی ها" onclick="deleteFavorite(' + fid + ', this);"><svg class="h-4 w-4"><use href="/images/icons.svg#i-trash-2"></use></svg></button></div>';

                $('.items').append(likedItem);
            });

        }, 'json');
    }

    $('.all-folders').trigger('click');

    /*Edit Favorite's Folder Name*/

    function editFolder(tag) {

        var folder = $(tag).closest('.custom-folders');
        var title = folder.find('p').text();

        folder.find('p').html('<input type="text">').find('input').val(title);
        folder.find('.save-name').removeClass('hidden');
        folder.find('.delete-folder').removeClass('hidden');
        $(tag).addClass('hidden');

        folder.find('input').on('click', function (e) {
            e.stopPropagation();
        }).trigger('focus');
    }

    $('.edit-icon, .save-name, .delete-folder').on('click', function (e) {
        e.stopPropagation();
    });

    /*Save Changes of Folder Name*/

    function saveFolderName(tag, folderID) {

        var folder = $(tag).closest('.custom-folders');
        var title = $.trim(folder.find('input').val());

        if (!title) {
            return;
        }

        folder.find('p').text(title);
        folder.find('.save-name, .delete-folder').addClass('hidden');
        folder.find('.edit-icon').removeClass('hidden');

        $.post('/profile/favorites/change-folder/' + folderID, {'title': title}, function (msg) {
            if (msg !== '') {
                Swal.fire({icon: 'info', text: msg, confirmButtonText: 'باشه'});
            }
        });
    }

    function deleteFavorite(favoriteID, tag) {

        var item = $(tag).closest('.liked-item');
        var folder = $(tag).closest('.custom-folders');

        function send() {
            $.post('/profile/favorites/delete/' + favoriteID, {all: (!folder.length && currentFavFolder == 0) ? 1 : 0}, function (msg) {
                if (msg === 'folder') {
                    folder.remove();
                    window.location = '/profile?activeTab=favorites#tab';
                } else if (msg === '') {
                    item.remove();
                }
            });
        }

        if (folder.length) {
            Swal.fire({
                icon: 'warning',
                title: 'حذف پوشه',
                text: 'این پوشه حذف شود؟',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف شود',
                cancelButtonText: 'انصراف',
            }).then(function (result) {
                if (result.isConfirmed) {
                    send();
                }
            });
        } else {
            send();
        }
    }

</script>
