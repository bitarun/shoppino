{{-- Admin navigation. Styles live in public/css/admin.css (.adm-side / .adm-nav) --}}
<aside class="adm-side">
    @php($adminUser = auth()->user())
    <div class="adm-side-head">
        <span class="adm-avatar">{{ $adminUser ? mb_substr($adminUser->first_name ?: 'م', 0, 1) : 'م' }}</span>
        <div>
            <b>{{ $adminUser ? trim($adminUser->first_name . ' ' . $adminUser->last_name) : 'مدیر' }}</b>
            <small>پنل مدیریت شاپینو</small>
        </div>
    </div>

    <ul class="adm-nav">
        <li class="{{ makeActive('admin.index') }}">
            <a href="{{ route('admin.index') }}">
                <x-icon name="layout-dashboard"/>
                <span>داشبورد</span>
            </a>
        </li>

        @can('show-users')
            <li class="{{ makeActive('admin.user') }}">
                <a href="{{ route('admin.user.index') }}">
                    <x-icon name="user-round"/>
                    <span>اعضا</span>
                </a>
            </li>
        @endcan
        @can('show-products')
            <li class="{{ makeActive('admin.product') }}">
                <a href="{{ route('admin.product.index') }}">
                    <x-icon name="package"/>
                    <span>محصولات</span>
                </a>
            </li>
        @endcan

        @can('show-comments')
            <li class="{{ makeActive('admin.comment') }}">
                <a href="{{ route('admin.comment.index') }}">
                    <x-icon name="message-circle"/>
                    <span>نظرات و دیدگاه‌ها</span>
                    @php($pendingComments = \App\Models\Comment::query()->where('approved', 0)->count())
                    @if($pendingComments)
                        <em class="adm-count">{{ engToPersian($pendingComments) }}</em>
                    @endif
                </a>
            </li>
        @endcan
        @if($adminUser && $adminUser->is_superuser)
            <li class="{{ makeActive('admin.access') }}">
                <a href="{{ route('admin.access.index') }}">
                    <x-icon name="shield-check"/>
                    <span>مدیریت دسترسی‌ها</span>
                </a>
            </li>
        @endif
        <li class="{{ makeActive('admin.setting') }}">
            <a href="{{ route('admin.setting.index') }}">
                <x-icon name="settings"/>
                <span>تنظیمات سایت</span>
            </a>
        </li>

        {{-- These sections have no pages yet (their old links pointed to nowhere). --}}
        <li><span class="adm-soon"><x-icon name="receipt"/><span>سفارشات</span><em>به‌زودی</em></span></li>
        <li><span class="adm-soon"><x-icon name="grid-2x2"/><span>دسته‌بندی‌ها</span><em>به‌زودی</em></span></li>
        <li><span class="adm-soon"><x-icon name="trending-up"/><span>آمار و گزارشات</span><em>به‌زودی</em></span></li>

        <li><hr></li>
        <li>
            <a href="{{ url('/') }}">
                <x-icon name="store"/>
                <span>بازگشت به فروشگاه</span>
            </a>
        </li>
    </ul>
</aside>
