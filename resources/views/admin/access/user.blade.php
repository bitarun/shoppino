@component('admin.layouts.content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">دسترسی‌های {{ trim($user->first_name . ' ' . $user->last_name) }}
                        <small class="text-muted dir-ltr d-inline-block mr-2">{{ $user->email }}</small>
                    </h3>
                    <div class="card-tools d-flex">
                        <a href="{{ route('admin.access.index') }}" class="btn btn-default btn-sm">بازگشت به لیست</a>
                    </div>
                </div>

                <form action="{{ route('admin.access.user.update', $user->id) }}" method="post">
                    @csrf
                    @method('PUT')

                    <div class="card-body">

                        {{-- panel level --}}
                        <h5 class="acc-title">سطح کاربر</h5>
                        @if($isSelf)
                            <div class="acc-note">این حساب خودِ شماست؛ برای جلوگیری از قفل شدن، سطح خودتان را نمی‌توانید تغییر دهید. نقش‌ها را می‌توانید ویرایش کنید.</div>
                        @endif
                        <div class="acc-levels">
                            <label class="acc-check">
                                <input type="checkbox" name="is_staff" value="1" {{ $user->is_staff ? 'checked' : '' }} {{ $isSelf ? 'disabled' : '' }}>
                                <span>مدیر (اجازه ورود به پنل مدیریت)
                                    <small>با دادن نقش یا دسترسی، این گزینه خودکار فعال می‌شود.</small></span>
                            </label>
                            <label class="acc-check acc-danger">
                                <input type="checkbox" name="is_superuser" value="1" {{ $user->is_superuser ? 'checked' : '' }} {{ $isSelf ? 'disabled' : '' }}>
                                <span>مدیر اصلی (همه دسترسی‌ها + مدیریت دسترسی‌ها)
                                    <small>فقط به افراد کاملاً مورد اعتماد بدهید.</small></span>
                            </label>
                        </div>

                        {{-- roles --}}
                        <h5 class="acc-title">نقش‌ها</h5>
                        @if($user->is_superuser)
                            <div class="acc-note">مدیر اصلی همه دسترسی‌ها را دارد؛ نقش‌ها و دسترسی‌های زیر تأثیری ندارند مگر سطح او کاهش یابد.</div>
                        @endif
                        @if($roles->isEmpty())
                            <p class="text-muted">هنوز نقشی ساخته نشده است. <a href="{{ route('admin.access.role.create') }}">یک نقش بسازید</a>.</p>
                        @endif
                        <div class="acc-grid">
                            @foreach($roles as $role)
                                <label class="acc-check">
                                    <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                                           {{ in_array($role->id, old('roles', $user->roles->pluck('id')->all())) ? 'checked' : '' }}>
                                    <span>{{ $role->label ?: $role->name }}
                                        <small>{{ engToPersian($role->permissions->count()) }} دسترسی</small></span>
                                </label>
                            @endforeach
                        </div>

                        {{-- direct permissions --}}
                        <h5 class="acc-title">دسترسی‌های مستقیم</h5>
                        <p class="text-muted">دسترسی‌هایی که جدا از نقش‌ها، فقط به همین کاربر داده می‌شود.</p>
                        @include('admin.access._permissions', [
                            'groups' => $groups,
                            'checked' => old('permissions', $user->permissions->pluck('id')->all()),
                            'viaRoles' => $viaRoles,
                        ])
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-info">ذخیره دسترسی‌ها</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        // giving a role or a permission makes the user an admin (he needs to enter the panel)
        $(document).on('change', 'input[name="roles[]"], input[name="permissions[]"]', function () {
            if ($('input[name="roles[]"]:checked, input[name="permissions[]"]:checked').length) {
                $('input[name=is_staff]:not(:disabled)').prop('checked', true);
            }
        });
    </script>
@endcomponent
