{{-- Grouped permission checkboxes. $groups, $checked (ids), optional $viaRoles (permission id => role labels) --}}
@foreach($groups as $groupName => $permissions)
    <div class="acc-group" data-acc-group>
        <h6>{{ $groupName }}</h6>
        <div class="acc-grid">
            @foreach($permissions as $permission)
                <label class="acc-check">
                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                           {{ str_starts_with($permission->name, 'show-') ? 'data-acc-show' : '' }}
                           {{ in_array($permission->id, $checked) ? 'checked' : '' }}>
                    <span>
                        {{ $permission->label ?: $permission->name }}
                        <small class="dir-ltr">{{ $permission->name }}</small>
                        @if(!empty($viaRoles[$permission->id]))
                            <em>از نقش: {{ implode('، ', $viaRoles[$permission->id]) }}</em>
                        @endif
                    </span>
                </label>
            @endforeach
        </div>
    </div>
@endforeach

<p class="acc-hint">هر دسترسی به یک بخش (ویرایش، حذف، ...) خودکار «مشاهده» همان بخش را هم می‌دهد، چون بدون دیدن لیست قابل استفاده نیست.</p>
<script>
    (function () {
        if (window.__accPermScript) return;
        window.__accPermScript = true;
        document.addEventListener('change', function (e) {
            var box = e.target;
            if (!box.matches || !box.matches('[data-acc-group] input[type=checkbox]')) return;
            var group = box.closest('[data-acc-group]');
            var show = group.querySelector('[data-acc-show]');
            if (!show) return;
            if (box === show && !box.checked) {
                group.querySelectorAll('input[type=checkbox]').forEach(function (b) { b.checked = false; });
            } else if (box !== show && box.checked) {
                show.checked = true;
            }
        });
    })();
</script>
