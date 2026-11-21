<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The earlier "comments page" migration attached the three comment permissions to the same role as "show-products",
 * so every product manager could also approve and delete comments. This detaches them again, but only from roles that
 * look exactly like that (they have show-products AND all three comment permissions), and gives the comment permissions
 * their own role "comment-moderator" instead.
 */
return new class extends Migration
{
    private array $commentPermissions = ['show-comments', 'approve-comment', 'delete-comment'];

    public function up(): void
    {
        $commentIds = DB::table('permissions')->whereIn('name', $this->commentPermissions)->pluck('id')->all();
        $showProductsId = DB::table('permissions')->where('name', 'show-products')->value('id');

        if (count($commentIds) !== count($this->commentPermissions) || !$showProductsId) {
            return;
        }

        $roleIds = DB::table('permission_role')->where('permission_id', $showProductsId)->pluck('role_id');

        foreach ($roleIds as $roleId) {
            $has = DB::table('permission_role')->where('role_id', $roleId)->whereIn('permission_id', $commentIds)->count();
            if ($has === count($commentIds)) {
                DB::table('permission_role')->where('role_id', $roleId)->whereIn('permission_id', $commentIds)->delete();
            }
        }

        $moderator = DB::table('roles')->where('name', 'comment-moderator')->value('id')
            ?? DB::table('roles')->insertGetId(['name' => 'comment-moderator', 'label' => 'مدیر نظرات', 'created_at' => now(), 'updated_at' => now()]);

        foreach ($commentIds as $id) {
            DB::table('permission_role')->insertOrIgnore(['permission_id' => $id, 'role_id' => $moderator]);
        }
    }

    public function down(): void
    {
        // nothing to restore: the old state was a mistake
    }
};
