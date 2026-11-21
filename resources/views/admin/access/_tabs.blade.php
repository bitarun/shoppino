{{-- Top navigation of the access section --}}
<div class="adm-tabs">
    <a href="{{ route('admin.access.index') }}" class="adm-tab {{ ($active ?? '') === 'users' ? 'active' : '' }}">
        <x-icon name="user-round" class="h-4 w-4"/> کاربران و دسترسی‌ها
    </a>
    <a href="{{ route('admin.access.roles') }}" class="adm-tab {{ ($active ?? '') === 'roles' ? 'active' : '' }}">
        <x-icon name="shield-check" class="h-4 w-4"/> نقش‌ها
    </a>
</div>
