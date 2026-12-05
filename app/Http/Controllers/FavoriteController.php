<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /** The user's folders (rows with parent = 0); the default folder is created on demand. */
    private function folders()
    {
        $user = auth()->user();

        if (! $user->favorites()->where('parent', 0)->where('is_default', true)->exists()) {
            $user->favorites()->create([
                'product_id' => 0,
                'parent' => 0,
                'title' => Favorite::DEFAULT_FOLDER_TITLE,
                'is_default' => true,
            ]);
        }

        return $user->favorites()->where('parent', 0)->whereNotNull('title')
            ->orderByDesc('is_default')->orderBy('id')->get();
    }

    /** Folders + in which of them this product already is. */
    public function state(Product $product)
    {
        $folders = $this->folders();

        $has = auth()->user()->favorites()
            ->where('product_id', $product->id)
            ->whereIn('parent', $folders->pluck('id'))
            ->pluck('parent')->all();

        return response()->json([
            'liked' => count($has) > 0,
            'folders' => $folders->map(fn ($folder) => [
                'id' => $folder->id,
                'title' => $folder->title,
                'is_default' => (bool) $folder->is_default,
                'has' => in_array($folder->id, $has),
            ])->values(),
        ]);
    }

    /** Add the product to a chosen folder, a new folder, or (nothing chosen) the default folder. */
    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'folder_id' => 'nullable|integer',
            'new_folder' => 'nullable|string|max:50',
        ]);

        $user = auth()->user();
        $folders = $this->folders();
        $newTitle = trim((string) ($data['new_folder'] ?? ''));

        if ($newTitle !== '') {
            $folder = $folders->firstWhere('title', $newTitle)
                ?: $user->favorites()->create(['product_id' => 0, 'parent' => 0, 'title' => $newTitle]);
        } elseif (! empty($data['folder_id'])) {
            $folder = $folders->firstWhere('id', (int) $data['folder_id']);
            abort_unless($folder, 404);
        } else {
            $folder = $folders->firstWhere('is_default', true);
        }

        $item = $user->favorites()->firstOrCreate([
            'parent' => $folder->id,
            'product_id' => $product->id,
        ]);

        return response()->json([
            'status' => $item->wasRecentlyCreated ? 'added' : 'exists',
            'folder' => $folder->title,
        ]);
    }

    /** Remove the product from all of the user's folders. */
    public function destroy(Product $product)
    {
        auth()->user()->favorites()
            ->where('product_id', $product->id)
            ->where('parent', '!=', 0)
            ->delete();

        return response()->json(['status' => 'removed']);
    }
}
