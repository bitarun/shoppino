<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * A permission about something (edit-user, delete-comment, gallery-product ...) is useless without being able to
 * open that section at all, so it implies the matching "show-..." permission (show-users, show-comments ...).
 * Used both when saving roles/users in the access page and when the gates are evaluated.
 */
class PermissionDependencies
{
    /** The "show-..." permission a permission depends on (null for the show permissions themselves). */
    public static function showFor(string $name): ?string
    {
        if (str_starts_with($name, 'show-') || !str_contains($name, '-')) {
            return null;
        }

        return 'show-' . Str::plural(Str::after($name, '-'));
    }

    /** The given permission names plus everything they imply. */
    public static function expand(array $names): array
    {
        $result = $names;

        foreach ($names as $name) {
            if ($show = self::showFor($name)) {
                $result[] = $show;
            }
        }

        return array_values(array_unique($result));
    }
}
