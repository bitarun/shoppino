<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug' , 'article', 'reading_time', 'image', 'resize_image', 'video', 'is_news', 'is_video',
    ];

    public static function articles($limit = 5)
    {
        return Article::query()->where('is_video', 0)->where('is_news', 0)->orderBy('id', 'desc')->limit($limit)->get();

    }

    public static function videos($limit = 5)
    {
        return Article::query()->where('is_video', 1)->where('is_news', 0)->orderBy('id', 'desc')->limit($limit)->get();
    }

    public static function news($limit = 5)
    {
        return Article::query()->where('is_news' , 1)->where('is_video' , 0)->orderBy('id' , 'desc')->limit($limit)->get();
    }

    /**
     * Light-weight video used only to show a frame as the card thumbnail:
     * the smallest quality in the article's videos folder, or the main video.
     */
    public function getVideoThumbAttribute(): ?string
    {
        if (! $this->is_video) {
            return null;
        }

        $dir = 'images/articles/' . $this->created_at->year . '/' . $this->created_at->month . '/'
            . $this->created_at->day . '/' . $this->id . '/videos/';

        $files = glob(public_path($dir) . '*.mp4') ?: [];
        if ($files) {
            usort($files, fn ($a, $b) => filesize($a) <=> filesize($b));
            return '/' . $dir . basename($files[0]);
        }

        return $this->video ?: null;
    }
}
