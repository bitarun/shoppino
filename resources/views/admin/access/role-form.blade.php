@component('admin.layouts.content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $role ? 'ویرایش نقش: ' . ($role->label ?: $role->name) : 'ساخت نقش جدید' }}</h3>
                    <div class="card-tools d-flex">
                        <a href="{{ route('admin.access.roles') }}" class="btn btn-default btn-sm">بازگشت به نقش‌ها</a>
                    </div>
                </div>

                <form action="{{ $role ? route('admin.access.role.update', $role->id) : route('admin.access.role.store') }}" method="post">
                    @csrf
                    @if($role) @method('PUT') @endif

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="label">عنوان فارسی</label>
                                <input type="text" id="label" name="label" class="form-control @error('label') is-invalid @enderror"
                                       value="{{ old('label', $role->label ?? '') }}" placeholder="مثلاً مدیر محصولات">
                                @error('label') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="name">نام لاتین</label>
                                <input type="text" id="name" name="name" dir="ltr" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $role->name ?? '') }}" placeholder="product-manager">
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        <h5 class="acc-title">دسترسی‌های این نقش</h5>
                        <p class="text-muted">هر کاربری که این نقش را داشته باشد، همه دسترسی‌های تیک‌خورده را دارد.</p>

                        @include('admin.access._permissions', ['groups' => $groups, 'checked' => old('permissions', $checked)])
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-info">ذخیره</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcomponent
