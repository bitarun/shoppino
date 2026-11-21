<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Support\PermissionDependencies;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Access management (roles and permissions). Only superusers can open it:
 * letting a normal admin edit permissions would let him give himself everything.
 */
class AccessController extends Controller
{
    private const GROUPS = [
        'user' => 'کاربران',
        'product' => 'محصولات',
        'comment' => 'نظرات',
    ];

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless($request->user() && $request->user()->is_superuser, 403);
            return $next($request);
        });
    }

    /* ---------------------------------------------------------------- users */

    public function index()
    {
        $filter = request('filter') === 'admins' ? 'admins' : 'all';
        $keyword = trim((string) request('user_search'));

        $query = User::query()->with('roles:id,name,label')->withCount('permissions');

        if ($filter === 'admins') {
            $query->where(function ($q) {
                $q->where('is_superuser', 1)->orWhere('is_staff', 1)->orHas('roles')->orHas('permissions');
            });
        }

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'LIKE', "%{$keyword}%")->orWhere('email', 'LIKE', "%{$keyword}%");
            });
        }

        $users = $query->orderByDesc('is_superuser')->orderByDesc('is_staff')->orderBy('id')->paginate(15)->withQueryString();

        $counts = [
            'all' => User::count(),
            'admins' => User::where(function ($q) {
                $q->where('is_superuser', 1)->orWhere('is_staff', 1)->orHas('roles')->orHas('permissions');
            })->count(),
        ];

        return view('admin.access.index', compact('users', 'filter', 'counts'));
    }

    public function editUser(User $user)
    {
        $user->load('roles', 'permissions');

        $roles = Role::query()->with('permissions:id,name,label')->orderBy('id')->get();
        $groups = $this->groupedPermissions();
        $isSelf = $user->id === auth()->id();

        // permission id => labels of the roles that give it (shown as "via role")
        $viaRoles = [];
        foreach ($roles->whereIn('id', $user->roles->pluck('id')) as $role) {
            foreach ($role->permissions as $permission) {
                $viaRoles[$permission->id][] = $role->label ?: $role->name;
            }
        }

        return view('admin.access.user', compact('user', 'roles', 'groups', 'isSelf', 'viaRoles'));
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', 'exists:roles,id'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $roleIds = $data['roles'] ?? [];
        $permissionIds = array_map('intval', $data['permissions'] ?? []);

        // implied "show-..." permissions; skipped when one of the chosen roles already gives them
        $implied = array_diff($this->withImplied($permissionIds), $permissionIds);
        if ($implied && $roleIds) {
            $fromRoles = Permission::query()->whereHas('roles', fn ($q) => $q->whereIn('roles.id', $roleIds))->pluck('id')->all();
            $implied = array_diff($implied, $fromRoles);
        }
        $permissionIds = array_values(array_unique(array_merge($permissionIds, $implied)));

        // you can't change your own panel level (it would be an easy way to lock yourself out)
        if ($user->id !== auth()->id()) {
            $isSuperuser = $request->boolean('is_superuser');
            $isStaff = $isSuperuser || $request->boolean('is_staff') || $roleIds || $permissionIds;

            $user->forceFill(['is_superuser' => $isSuperuser, 'is_staff' => $isStaff])->save();
        }

        $user->roles()->sync($roleIds);
        $user->permissions()->sync($permissionIds);

        alert()->success('حله!', 'دسترسی‌های کاربر ذخیره شد.');
        return redirect(route('admin.access.index'));
    }

    /* ---------------------------------------------------------------- roles */

    public function roles()
    {
        $roles = Role::query()->withCount(['users', 'permissions'])->orderBy('id')->get();

        return view('admin.access.roles', compact('roles'));
    }

    public function createRole()
    {
        return view('admin.access.role-form', ['role' => null, 'groups' => $this->groupedPermissions(), 'checked' => []]);
    }

    public function storeRole(Request $request)
    {
        $data = $this->validateRole($request);

        $role = Role::query()->create(['name' => $data['name'], 'label' => $data['label']]);
        $role->permissions()->sync($this->withImplied($data['permissions'] ?? []));

        alert()->success('حله!', 'نقش جدید ساخته شد.');
        return redirect(route('admin.access.roles'));
    }

    public function editRole(Role $role)
    {
        return view('admin.access.role-form', [
            'role' => $role,
            'groups' => $this->groupedPermissions(),
            'checked' => $role->permissions()->pluck('permissions.id')->all(),
        ]);
    }

    public function updateRole(Request $request, Role $role)
    {
        $data = $this->validateRole($request, $role);

        $role->update(['name' => $data['name'], 'label' => $data['label']]);
        $role->permissions()->sync($this->withImplied($data['permissions'] ?? []));

        alert()->success('حله!', 'نقش ذخیره شد.');
        return redirect(route('admin.access.roles'));
    }

    public function destroyRole(Role $role)
    {
        // the pivot rows (users and permissions of this role) are removed by the foreign keys
        $role->delete();

        alert()->success('حله!', 'نقش حذف شد.');
        return redirect(route('admin.access.roles'));
    }

    /* -------------------------------------------------------------- helpers */

    private function validateRole(Request $request, ?Role $role = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9_-]+$/', Rule::unique('roles', 'name')->ignore($role?->id)],
            'label' => ['required', 'string', 'max:100'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ], [
            'name.required' => 'نام لاتین نقش را وارد کنید.',
            'name.regex' => 'نام لاتین فقط می‌تواند شامل حروف انگلیسی، عدد، خط تیره و زیرخط باشد.',
            'name.unique' => 'این نام قبلاً استفاده شده است.',
            'label.required' => 'عنوان فارسی نقش را وارد کنید.',
        ]);
    }

    /** Permission ids plus the ids of the "show-..." permissions they depend on. */
    private function withImplied(array $ids): array
    {
        $all = Permission::query()->pluck('name', 'id');
        $byName = $all->flip();

        $names = collect($ids)->map(fn ($id) => $all[(int) $id] ?? null)->filter()->all();

        $result = [];
        foreach (PermissionDependencies::expand($names) as $name) {
            if (isset($byName[$name])) {
                $result[] = (int) $byName[$name];
            }
        }

        return array_values(array_unique($result));
    }

    /** Permissions grouped by what they are about: users, products, comments... */
    private function groupedPermissions()
    {
        return Permission::query()->orderBy('id')->get()->groupBy(function ($permission) {
            $subject = Str::singular(Str::after($permission->name, '-'));
            return self::GROUPS[$subject] ?? 'سایر';
        });
    }
}
