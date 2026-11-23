{{-- ویژگی‌های دلخواه: عنوان + مقدار، مستقل از ویژگی‌های دسته‌بندی --}}
@php
    $customRows = [];
    if (old('custom_attributes')) {
        $customRows = collect(old('custom_attributes'))->map(fn ($row) => [
            'title' => $row['title'] ?? '', 'value' => $row['value'] ?? '',
        ])->values()->all();
    } elseif (isset($product)) {
        $customRows = $product->customAttributes->map(fn ($row) => ['title' => $row->title, 'value' => $row->value])->all();
    }
@endphp

<div class="form-group" id="custom-attributes">
    <label>ویژگی‌های دلخواه</label>
    <div class="text-muted small mb-2">اگر دسته‌بندی ویژگی ندارد (یا ویژگی دیگری می‌خواهید)، عنوان و مقدار را خودتان بنویسید؛ مثلاً «جنس» ← «نخ پنبه». ردیف‌های خالی ذخیره نمی‌شوند.</div>
    <div id="custom-attr-rows"></div>
    <button type="button" class="btn btn-sm btn-secondary" id="add-custom-attr">+ افزودن ویژگی دلخواه</button>
</div>

<script>
    (function () {
        var box = document.getElementById('custom-attr-rows');
        var index = 0;

        function addRow(title, value) {
            var row = document.createElement('div');
            row.className = 'd-flex align-items-center mb-2';
            row.style.gap = '12px';

            var t = document.createElement('input');
            t.type = 'text'; t.className = 'form-control'; t.style.maxWidth = '220px';
            t.name = 'custom_attributes[' + index + '][title]'; t.placeholder = 'عنوان (مثلاً جنس)'; t.maxLength = 100; t.value = title || '';

            var v = document.createElement('input');
            v.type = 'text'; v.className = 'form-control'; v.style.maxWidth = '360px';
            v.name = 'custom_attributes[' + index + '][value]'; v.placeholder = 'مقدار (مثلاً نخ پنبه)'; v.maxLength = 500; v.value = value || '';

            var del = document.createElement('button');
            del.type = 'button'; del.className = 'btn btn-sm btn-outline-danger'; del.textContent = 'حذف';
            del.onclick = function () { row.remove(); };

            row.appendChild(t); row.appendChild(v); row.appendChild(del);
            box.appendChild(row);
            index++;
        }

        // Enter در هر کادر: به کادر بعدی برو (عنوان ← مقدار ← عنوان ردیف بعد)؛ فرم ارسال نمی‌شود.
        // در آخرین کادر مقدار، اگر پر باشد، ردیف تازه ساخته می‌شود.
        box.addEventListener('keydown', function (e) {
            if (e.key !== 'Enter' || e.isComposing || !e.target.matches('input[type="text"]')) { return; }
            e.preventDefault();

            var fields = Array.prototype.slice.call(box.querySelectorAll('input[type="text"]'));
            var i = fields.indexOf(e.target);

            if (i < fields.length - 1) {
                fields[i + 1].focus();
            } else if (e.target.value.trim() !== '') {
                addRow('', '');
                var created = box.querySelectorAll('input[type="text"]');
                created[created.length - 2].focus();
            }
        });

        document.getElementById('add-custom-attr').addEventListener('click', function () { addRow('', ''); });

        var initial = {!! json_encode($customRows, JSON_UNESCAPED_UNICODE) !!};
        initial.forEach(function (r) { addRow(r.title, r.value); });
    })();
</script>
