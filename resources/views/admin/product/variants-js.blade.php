<script>
    // موجودی به تفکیک رنگ / رنگ×سایز
    var variantSized = false;

    function currentVariantValues() {
        var values = {};
        $('#variant-grid input[data-c]').each(function () {
            var c = $(this).data('c'), s = $(this).data('s'), v = $(this).val();
            if (v === '') { return; }
            values[c] = values[c] || {};
            values[c][s] = v;
        });
        return values;
    }

    function setSizedMode(on) {
        variantSized = !!on;
        $('#variant-sizes').toggle(variantSized);
        rebuildVariantGrid();
    }

    function rebuildVariantGrid(initialValues) {
        var values = initialValues || $.extend(true, {}, window.VARIANT_INITIAL.values, currentVariantValues());
        if (!initialValues && $('#variant-grid input[data-c]').length) {
            values = currentVariantValues();
        }

        var colors = [];
        $('#color-select select option:selected').each(function () {
            colors.push({id: parseInt($(this).val(), 10), name: $(this).text(), hex: String($(this).data('hex') || '').replace(/^#/, '')});
        });
        var sizes = [];
        if (variantSized) {
            $('#variant-size-select option:selected').each(function () {
                sizes.push({id: parseInt($(this).val(), 10), name: $(this).text()});
            });
        }
        // بدون سایز (غیرپوشاک یا لباس فری‌سایز): فقط موجودی هر رنگ
        var hasSizes = sizes.length > 0;
        if (!hasSizes) {
            sizes.push({id: 0, name: 'موجودی'});
        }
        $('#variant-box-sized').toggle(hasSizes);

        if (colors.length === 0 && hasSizes) {
            colors.push({id: 0, name: 'بدون رنگ', hex: ''});
        }

        var grid = $('#variant-grid').empty();
        if (colors.length === 0 || sizes.length === 0) {
            $('#variant-box').hide();
            syncPlainInventory();
            return;
        }

        var head = $('<tr>').append($('<th>').text('رنگ'));
        $.each(sizes, function (i, size) { head.append($('<th>').text(size.name)); });
        grid.append($('<thead>').append(head));

        var body = $('<tbody>');
        $.each(colors, function (i, color) {
            var row = $('<tr>');
            var label = $('<td class="text-right">');
            if (/^[0-9a-fA-F]{3,8}$/.test(color.hex)) {
                label.append($('<span class="color-span">').css('background-color', '#' + color.hex));
            }
            label.append(document.createTextNode(color.name));
            row.append(label);
            $.each(sizes, function (j, size) {
                var val = (values[color.id] && values[color.id][size.id] !== undefined) ? values[color.id][size.id] : '';
                var input = $('<input type="number" min="0" class="form-control form-control-sm" style="width:90px;margin:auto;">')
                    .attr('name', 'variants[' + color.id + '][' + size.id + ']')
                    .attr('data-c', color.id).attr('data-s', size.id).val(val);
                row.append($('<td>').append(input));
            });
            body.append(row);
        });
        grid.append(body);
        $('#variant-box').show();
        syncPlainInventory();
    }

    // اگر جدول پر شده باشد، «موجودی» کلی فقط‌خواندنی و برابر جمع جدول است
    function syncPlainInventory() {
        var total = 0, any = false;
        $('#variant-grid input[data-c]').each(function () {
            var v = $(this).val();
            if (v !== '' && !isNaN(v)) { any = true; total += parseInt(v, 10) || 0; }
        });
        var inv = $('#inventory');
        if (any) {
            inv.prop('readonly', true).val(String(total).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
        } else {
            inv.prop('readonly', false);
        }
    }

    $(document).on('input', '#variant-grid input[data-c]', syncPlainInventory);
    $('#color-select select').on('change', function () { rebuildVariantGrid(); });
    $('#variant-size-select').select2({placeholder: 'سایزها را انتخاب کنید'}).on('change', function () { rebuildVariantGrid(); });

    (function initVariants() {
        var initial = window.VARIANT_INITIAL || {values: {}, sized: false};
        var usedSizes = {};
        $.each(initial.values, function (c, bySize) {
            $.each(bySize, function (s) { if (parseInt(s, 10) !== 0) { usedSizes[s] = true; } });
        });
        $('#variant-size-select').val(Object.keys(usedSizes)).trigger('change.select2');
        variantSized = !!initial.sized;
        $('#variant-sizes').toggle(variantSized);
        rebuildVariantGrid(initial.values);
    })();

    function createSize() {
        $.ajax({
            type: 'POST',
            url: '{{ route('admin.create.size') }}',
            data: $('#create-size').find('form').serializeArray(),
            success: function (msg) {
                if (msg[0] === 'error') {
                    Swal.fire({icon: 'error', text: msg[1]['name'][0], showConfirmButton: false, timer: 1500});
                    return;
                }
                $('#create-size').modal('hide');
                Swal.fire({icon: 'success', text: 'سایز مورد نظر ایجاد شد.', showConfirmButton: false, timer: 1500});

                var select = $('#variant-size-select');
                select.append('<option value="' + msg[1]['id'] + '">' + $('<div>').text(msg[1]['name']).html() + '</option>');
                var selected = select.val() || [];
                selected.push(String(msg[1]['id']));
                select.val(selected).trigger('change');
            }
        });
    }

    $('#create-size').on('hidden.bs.modal', function () {
        $(this).find('input[name=name]').val('');
    });
</script>
