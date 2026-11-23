<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class RegenerateProductThumbs extends Command
{
    protected $signature = 'products:regenerate-thumbs {--width=440}';

    protected $description = 'Rebuild the product-ID_220.jpg thumbnails (home page / listings) from the main product image, sharper (default 440px wide)';

    public function handle()
    {
        $width = max(100, (int) $this->option('width'));
        $count = 0;

        foreach (File::directories(public_path('images/products')) as $dir) {
            $id = basename($dir);
            $main = $dir . '/product-' . $id . '.jpg';

            if (!File::exists($main)) {
                continue;
            }

            Image::make($main)->resize($width, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($dir . '/product-' . $id . '_220.jpg', 90);

            $count++;
        }

        $this->info($count . ' thumbnails regenerated.');
    }
}
