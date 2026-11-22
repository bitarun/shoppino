{{-- موجودی به تفکیک رنگ (و سایز برای دسته‌های پوشاک). اگر خالی بماند همان «موجودی» کلی استفاده می‌شود. --}}
<div id="variants-section" class="form-group">
    <div id="variant-sizes" style="display:none;" class="mb-3">
        <label>سایزها</label>
        <select id="variant-size-select" class="form-control col-4" multiple>
            @foreach(\App\Models\Size::orderBy('sort_order')->get() as $size)
                <option value="{{ $size->id }}">{{ $size->name }}</option>
            @endforeach
        </select>
        <button type="button" class="btn btn-sm btn-secondary" data-toggle="modal" data-target="#create-size">سایز جدید بسازید</button>
        <div class="text-muted small mt-1">برای لباس فری‌سایز هیچ سایزی انتخاب نکنید؛ موجودی فقط بر اساس رنگ ثبت می‌شود.</div>
    </div>

    <div id="variant-box" style="display:none;">
        <label>موجودی هر رنگ <span id="variant-box-sized">و سایز</span></label>
        <div class="text-muted small mb-2">
            اگر این جدول را پر کنید، «موجودی» کلی خودکار جمع همین خانه‌ها می‌شود. برای حذف یک ترکیب، خانه‌اش را خالی بگذارید یا ۰ بنویسید.
        </div>
        <div style="overflow-x:auto;">
            <table class="table table-bordered table-sm text-center" id="variant-grid" style="width:auto;min-width:300px;"></table>
        </div>
    </div>
    <x-input-error :messages="$errors->get('variants')" class="error"/>
</div>

@php
    $variantValues = [];
    if (isset($product)) {
        foreach ($product->variants as $variant) {
            $variantValues[(int) $variant->color_id][(int) $variant->size_id] = $variant->inventory;
        }
    }
    if (old('variants')) {
        $variantValues = old('variants');
    }
@endphp
<script>
    window.VARIANT_INITIAL = {
        values: {!! json_encode((object) $variantValues) !!},
        sized: {{ isset($product) && $product->usesVariants() ? 'true' : 'false' }}
    };
</script>
