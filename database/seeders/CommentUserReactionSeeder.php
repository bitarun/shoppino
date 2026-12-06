<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommentUserReactionSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = User::query()->pluck('id')->all();
        $commentIds = Comment::query()->pluck('id')->all();

        if (empty($userIds) || empty($commentIds)) {
            $this->command?->warn('ابتدا کاربران و نظرات باید در دیتابیس وجود داشته باشند.');
            return;
        }

        $totalUsers = count($userIds);

        foreach ($commentIds as $commentId) {
            if (random_int(1, 100) <= 20) {
                continue;
            }

            $maxLikes = min(12, $totalUsers);
            $likesCount = random_int(0, $maxLikes);

            $remainingUsers = max(0, $totalUsers - $likesCount);
            $maxDislikes = min(2, $remainingUsers);
            $dislikesCount = random_int(0, 100) <= 35 ? random_int(0, $maxDislikes) : 0;

            $totalReactions = $likesCount + $dislikesCount;
            if ($totalReactions === 0) {
                continue;
            }

            $shuffledUsers = $userIds;
            shuffle($shuffledUsers);
            $selectedUsers = array_slice($shuffledUsers, 0, $totalReactions);

            $likeUsers = array_slice($selectedUsers, 0, $likesCount);
            $dislikeUsers = array_slice($selectedUsers, $likesCount, $dislikesCount);

            $rows = [];
            foreach ($likeUsers as $uid) {
                $rows[] = [
                    'comment_id' => $commentId,
                    'user_id' => $uid,
                    'type' => 1,
                ];
            }

            foreach ($dislikeUsers as $uid) {
                $rows[] = [
                    'comment_id' => $commentId,
                    'user_id' => $uid,
                    'type' => 0,
                ];
            }

            DB::table('comment_user_reaction')->insertOrIgnore($rows);
        }
    }
}
