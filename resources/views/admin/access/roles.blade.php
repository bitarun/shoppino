@component('admin.layouts.content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">مدیریت دسترسی‌ها</h3>
                    <div class="card-tools d-flex">
                        <a href="{{ route('admin.access.role.create') }}" class="btn btn-info btn-sm">+ نقش جدید</a>
                    </div>
                </div>

                @include('admin.access._tabs', ['active' => 'roles'])

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover">
                        <tbody>
                        <tr>
                            <td>ID</td>
                            <td>عنوان نقش</td>
                            <td>نام لاتین</td>
                            <td>تعداد دسترسی</td>
                            <td>تعداد کاربران</td>
                            <td>عملیات‌ها</td>
                        </tr>
                        @forelse($roles as $role)
                            <tr>
                                <td>{{ $role->id }}</td>
                                <td class="font-weight-bold">{{ $role->label ?: '—' }}</td>
                                <td><span class="dir-ltr d-inline-block text-muted">{{ $role->name }}</span></td>
                                <td>{{ engToPersian($role->permissions_count) }}</td>
                                <td>{{ engToPersian($role->users_count) }}</td>
                                <td class="d-flex">
                                    <a class="btn btn-sm btn-warning" href="{{ route('admin.access.role.edit', $role->id) }}">ویرایش</a>
                                    <form action="{{ route('admin.access.role.destroy', $role->id) }}" method="post" class="delete-role-form"
                                          data-users="{{ $role->users_count }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted" style="padding: 40px 0 !important;">هنوز نقشی ساخته نشده است.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).on('submit', '.delete-role-form', function (e) {
            var form = this, users = parseInt($(form).attr('data-users'), 10) || 0;
            e.preventDefault();
            Swal.fire({
                title: 'حذف نقش',
                text: users > 0 ? 'این نقش از ' + users + ' کاربر گرفته می‌شود و حذف می‌شود. مطمئنی؟' : 'این نقش حذف می‌شود. مطمئنی؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف شود',
                cancelButtonText: 'انصراف',
            }).then(function (result) {
                if (result.isConfirmed) { form.submit(); }
            });
        });
    </script>
@endcomponent
