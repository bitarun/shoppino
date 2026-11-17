<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Permissions for the new admin "comments" page.
 * They are attached to the same role as "show-products" so whoever manages products also manages comments.
 * Superusers always pass (Gate::before), and you can change the role of these rows in the permissions table.
 */
return new class extends Migration
{
    private array $permissions = [
        'show-comments' => 'مشاهده نظرات',
        'approve-comment' => 'تأیید یا لغو انتشار نظر',
        'delete-comment' => 'حذف نظر',
    ];

    public function up(): void
    {
        $roleId = DB::table('permissions')->where('name', 'show-products')->value('role_id')
            ?? DB::table('roles')->orderBy('id')->value('id');

        // role_id is required (foreign key): with no roles at all there is nothing to attach to, superusers still pass
        if (!$roleId) {
            return;
        }

        foreach ($this->permissions as $name => $label) {
            if (DB::table('permissions')->where('name', $name)->exists()) {
                continue;
            }
            DB::table('permissions')->insert([
                'name' => $name,
                'label' => $label,
                'role_id' => $roleId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('permissions')->whereIn('name', array_keys($this->permissions))->delete();
    }
};
