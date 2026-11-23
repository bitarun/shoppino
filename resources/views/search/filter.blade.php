<div class="sp-card p-4">
    <div class="mb-3 flex items-center gap-2 text-sm font-black text-ink-900">
        <x-icon name="sliders-horizontal" class="h-4 w-4 text-brand-600"/>
        فیلتر بر اساس ویژگی
    </div>

    <div id="filter" class="flex flex-wrap gap-2">
        @foreach($attributes as $attribute)
            <details class="sp-dd relative" data-attr-id="{{ $attribute->id }}">
                <summary class="flex cursor-pointer items-center gap-1.5 rounded-xl bg-ink-50 px-4 py-2 text-sm font-bold text-ink-700 transition hover:bg-brand-50 hover:text-brand-700">
                    <span class="title">{{ $attribute->title }}</span>
                    <x-icon name="chevron-down" class="h-4 w-4 text-ink-400"/>
                </summary>

                <div class="values absolute start-0 top-full z-30 mt-2 max-h-72 w-64 overflow-y-auto rounded-2xl bg-white p-2 shadow-lift ring-1 ring-ink-100">
                    <ul>
                        <li>
                            <p class="cursor-pointer rounded-xl px-3 py-2 text-sm font-bold text-brand-700 hover:bg-brand-50" onclick="showAllAttributes(this); doSearch();">نمایش همه</p>
                        </li>
                        @foreach($attribute->values as $value)
                            <li data-id="{{ $value->id }}" data-attr-id="{{ $attribute->id }}"
                                class="flex cursor-pointer items-center gap-2 rounded-xl px-3 py-2 text-sm text-ink-700 transition hover:bg-ink-50">
                                <span class="square grid h-5 w-5 shrink-0 place-items-center rounded-md border-2 border-ink-300 text-white transition"><x-icon name="circle-check" class="hidden h-3.5 w-3.5"/></span>
                                <span class="val">{{ $value->value }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </details>
        @endforeach
    </div>

    <div id="filters-selected" class="mt-3 flex flex-wrap gap-2 empty:mt-0"></div>
</div>

<script>

    /*Attribute filters*/

    // Only one dropdown open at a time + close when clicking outside
    $(document).on('click', function (e) {
        $('details.sp-dd[open]').each(function () {
            if (!$.contains(this, e.target) && this !== e.target) {
                this.removeAttribute('open');
            }
        });
    });

    function markValue(li, selected) {
        $(li).toggleClass('bg-brand-50 text-brand-700', selected);
        $(li).find('.square').toggleClass('border-brand-600 bg-brand-600', selected).toggleClass('border-ink-300', !selected);
        $(li).find('.square svg').toggleClass('hidden', !selected);
    }

    $('#filter .values li[data-id]').on('click', function () {

        var title = $(this).parents('details').find('.title').text();
        var value = $(this).find('.val').text();
        var id = $(this).attr('data-id');
        var attrID = $(this).attr('data-attr-id');

        var filtersSelected = $('#filters-selected');
        var filterBoxSame = filtersSelected.find('.filter-show[data-id="' + id + '"]');

        if (filterBoxSame.length > 0) {
            filterBoxSame.remove();
            markValue(this, false);
        } else {
            var chip = $('<span class="filter-show inline-flex items-center gap-1.5 rounded-full bg-brand-50 py-1.5 pe-3 ps-2 text-xs font-bold text-brand-700"></span>')
                .attr({'data-attr-id': attrID, 'data-id': id});
            chip.append($('<button type="button" class="grid h-5 w-5 place-items-center rounded-full bg-brand-100 text-brand-700 hover:bg-brand-600 hover:text-white" aria-label="حذف فیلتر" onclick="removeSelected(this)">×</button>'));
            chip.append(document.createTextNode(title + ': ' + value));
            chip.append($('<input type="hidden">').attr({'name': 'attr-' + attrID + '[]', 'value': id}));
            filtersSelected.append(chip);
            markValue(this, true);
        }

        doSearch();
    });

    function showAllAttributes(tag) {
        var attrID = $(tag).parents('details').attr('data-attr-id');
        $('#filters-selected').find('.filter-show[data-attr-id="' + attrID + '"]').remove();
        $(tag).parents('details').find('li[data-id]').each(function () {
            markValue(this, false);
        });
    }

    function removeSelected(tag) {
        var filterBox = $(tag).parents('.filter-show');

        var id = filterBox.attr('data-id');
        filterBox.remove();
        markValue($('#filter .values li[data-id="' + id + '"]'), false);

        doSearch();
    }

</script>
