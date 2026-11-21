@component('admin.layouts.content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">مدیریت دسترسی‌ها</h3>

                    <div class="card-tools d-flex">
                        <form action="">
                            @if($filter !== 'all')
                                <input type="hidden" name="filter" value="{{ $filter }}">
                            @endif
                            <div class="input-group input-group-sm" style="width: 250px;">
                                <input type="text" name="user_search" class="form-control float-right"
                                       placeholder="جستجوی نام یا ایمیل" value="{{ request()->user_search }}">
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-default"><x-icon name="search" class="h-4 w-4"/></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                @include('admin.access._tabs', ['active' => 'users'])

                <div class="adm-tabs adm-tabs-sub">
                    @foreach(['all' => 'همه کاربران', 'admins' => 'مدیران و دارندگان نقش'] as $key => $label)
                        <a href="{{ route('admin.access.index', array_filter(['filter' => $key === 'all' ? null : $key, 'user_search' => request('user_search')])) }}"
                           class="adm-tab {{ $filter === $key ? 'active' : '' }}">
                            {{ $label }} <em>{{ engToPersian($counts[$key]) }}</em>
                        </a>
                    @endforeach
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover">
                        <tbody>
                        <tr>
                            <td>ID</td>
                            <td>کاربر</td>
                            <td>سطح دسترسی</td>
                            <td>نقش‌ها</td>
                            <td>دسترسی مستقیم</td>
                            <td>عملیات‌ها</td>
                        </tr>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>
                                    <div class="font-weight-bold">{{ trim($user->first_name . ' ' . $user->last_name) }}
                                        @if($user->id === auth()->id()) <span class="badge badge-info">شما</span> @endif
                                    </div>
                                    <small class="text-muted dir-ltr d-inline-block">{{ $user->email }}</small>
                                </td>
                                <td>
                                    @if($user->is_superuser)
                                        <span class="badge badge-danger">مدیر اصلی</span>
                                    @elseif($user->is_staff)
                                        <span class="badge badge-primary">مدیر</span>
                                    @else
                                        <span class="badge badge-secondary">کاربر عادی</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->is_superuser)
                                        <span class="text-muted">همه دسترسی‌ها</span>
                                    @else
                                        @forelse($user->roles as $role)
                                            <span class="badge badge-warning-soft">{{ $role->label ?: $role->name }}</span>
                                        @empty
                                            <span class="text-muted">—</span>
                                        @endforelse
                                    @endif
                                </td>
                                <td>{{ $user->is_superuser ? '—' : ($user->permissions_count ? engToPersian($user->permissions_count) . ' مورد' : '—') }}</td>
                                <td>
                                    <a class="btn btn-sm btn-warning" href="{{ route('admin.access.user.edit', $user->id) }}">مدیریت دسترسی</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted" style="padding: 40px 0 !important;">کاربری پیدا نشد.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    @include('admin.layouts.pagination', ['paginated' => $users])
                </div>
            </div>
        </div>
    </div>
@endcomponent
