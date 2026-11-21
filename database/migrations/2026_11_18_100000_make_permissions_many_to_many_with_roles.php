<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Roles <-> permissions become many-to-many (a permission can belong to several roles),
 * which is what the new "مدیریت دسترسی‌ها" admin page works with.
 *
 *  1. creates the permission_role pivot and copies the old permissions.role_id links into it
 *  2. drops permissions.role_id
 *  3. makes sure every permission used in the code exists (inserted only if missing)
 *  4. creates three starter roles, only when the site has no roles at all
 */
return new class extends Migration
{
    private array $catalog = [
        'show-users' => 'مشاهده لیست کاربران',
        'create-user' => 'ایجاد کاربر',
        'edit-user' => 'ویرایش کاربر',
        'details-user' => 'مشاهده جزئیات کاربر',
        'verify-user' => 'تأیید ایمیل کاربر',
        'delete-user' => 'حذف کاربر',
        'show-products' => 'مشاهده لیست محصولات',
        'create-product' => 'ایجاد محصول',
        'edit-product' => 'ویرایش محصول',
        'details-product' => 'مشاهده جزئیات محصول',
        'gallery-product' => 'مدیریت گالری محصول',
        'review-product' => 'مدیریت نقد و بررسی محصول',
        'special-product' => 'پیشنهاد شگفت‌انگیز محصول',
        'delete-product' => 'حذف محصول',
        'show-comments' => 'مشاهده نظرات',
        'approve-comment' => 'تأیید یا لغو انتشار نظر',
        'delete-comment' => 'حذف نظر',
    ];

    private array $starterRoles = [
        'user-manager' => ['مدیر کاربران', '-user'],
        'product-manager' => ['مدیر محصولات', '-product'],
        'comment-moderator' => ['مدیر نظرات', '-comment'],
    ];

    public function up(): void
    {
        Schema::create('permission_role', function (Blueprint $table) {
            $table->unsignedBigInteger('permission_id');
            $table->foreign('permission_id')->references('id')->on('permissions')->onDelete('cascade');
            $table->unsignedBigInteger('role_id');
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
            $table->primary(['permission_id', 'role_id']);
        });

        if (Schema::hasColumn('permissions', 'role_id')) {
            $rows = DB::table('permissions')->whereNotNull('role_id')->get(['id', 'role_id']);
            foreach ($rows as $row) {
                DB::table('permission_role')->insertOrIgnore(['permission_id' => $row->id, 'role_id' => $row->role_id]);
            }

            Schema::table('permissions', function (Blueprint $table) {
                $table->dropForeign(['role_id']);
                $table->dropColumn('role_id');
            });
        }

        foreach ($this->catalog as $name => $label) {
            if (!DB::table('permissions')->where('name', $name)->exists()) {
                DB::table('permissions')->insert(['name' => $name, 'label' => $label, 'created_at' => now(), 'updated_at' => now()]);
            }
        }

        if (DB::table('roles')->count() === 0) {
            foreach ($this->starterRoles as $name => [$label, $suffix]) {
                $roleId = DB::table('roles')->insertGetId(['name' => $name, 'label' => $label, 'created_at' => now(), 'updated_at' => now()]);
                $permissionIds = DB::table('permissions')->where('name', 'like', '%' . $suffix . '%')->pluck('id');
                foreach ($permissionIds as $permissionId) {
                    DB::table('permission_role')->insertOrIgnore(['permission_id' => $permissionId, 'role_id' => $roleId]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id')->nullable()->after('label');
        });

        // keep the first role of every permission
        foreach (DB::table('permission_role')->orderBy('role_id')->get() as $row) {
            DB::table('permissions')->where('id', $row->permission_id)->whereNull('role_id')->update(['role_id' => $row->role_id]);
        }

        Schema::dropIfExists('permission_role');
    }
};
