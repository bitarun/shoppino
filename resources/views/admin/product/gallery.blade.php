@component('admin.layouts.content')
    <link rel="stylesheet" href="{{ asset('vendor/file-manager/css/file-manager.css') }}">
    <script src="{{ asset('vendor/file-manager/js/file-manager.js') }}"></script>

    <link rel="stylesheet" href="/cropperjs/cropper.css">
    <script src="/cropperjs/cropper.min.js"></script>
    <script src="/cropperjs/jquery-cropper.js"></script>



    <p class="title">گالری تصاویر {{ $product->title }}</p>

    <div id="gallery">
        <ul>
            @foreach($product->images as $image)
                <li>
                    <a class="delete-image" onclick="deleteImage({{ $product->id }}, {{ $image->id }});"></a>
                    <img src="/images/products/{{ $product->id }}/gallery/{{ $image->image }}.jpg">
                </li>
            @endforeach
        </ul>
    </div>

    <form action="" method="post" enctype="multipart/form-data" id="gallery-form">
        @csrf
        <div class="form-group">
            <a onclick="openImageField();" class="btn btn-sm btn-warning">افزودن تصویر</a>
            <a onclick="openImageField(5);" class="btn btn-sm btn-outline-warning mr-1">افزودن ۵ تصویر</a>
        </div>

        <div id="imagesSection"></div>
        <div class="form-group text-center">
            <button type="submit" class="btn btn-md btn-primary">ثبت تصاویر</button>
        </div>
    </form>

    <script>

        var imageFieldIndex = 0;

        function openImageField(count) {
            count = count || 1;
            for (var i = 0; i < count; i++) {
                appendImageField();
            }
        }

        function appendImageField() {
            var imageSection = $('#imagesSection');
            var childrenNum = imageFieldIndex++;
            var imageField = '<div class="image-field"><div class="form-group d-flex"><label for="image_label" class="ml-2 mt-3 control-label">تصویر</label><div class="input-group"><input type="text" class="form-control image_label" aria-label="Image" aria-describedby="button-image" dir="ltr"><div class="input-group-append"><button class="btn btn-outline-secondary button-image" type="button" onclick="fileInputClick(this);">انتخاب</button></div></div><input type="file" name="images[' + childrenNum + ']" id="file-input" style="display:none" onchange="setValue(this);"><button class="btn btn-sm btn-warning mr-2" onclick="deleteImageField(this);">حذف</button></div></div>';

            imageSection.append(imageField);
        }

        openImageField();

        function fileInputClick(tag) {
            $(tag).parents('.image-field').find('input[type=file]').click();
        }

        function setValue(input) {
            $(input).parents('.image-field').find('.image_label').val($(input).val().split('\\').pop().split('/').pop());
        }

        function deleteImageField(button) {
            $(button).closest('.image-field').remove();
        }

        function deleteImage(productID, imageID) {

            $.ajax({
                type: 'DELETE',
                url: '/admin/product/' + productID + '/productImage/' + imageID,
                data: {},
                success: function (msg) {
                    var imageTag = '';
                    $.each(msg, function (index, image) {
                        imageTag += '<li><a class="delete-image" onclick="deleteImage(' + productID + ', ' + image['id'] + ');"></a><img src="/images/products/' + productID + '/gallery/' + image['image'] + '.jpg"></li>';
                    })

                    $('#gallery ul').html(imageTag);
                }
            });
        }


    </script>
@endcomponent
