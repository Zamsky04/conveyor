<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Portofolio extends Model
{
    use HasFactory;

    protected $table = 'portofolios';

    protected $fillable = ['title', 'slug', 'description', 'cover_image'];

    // === RELATION ===
    public function images()
    {
        return $this->hasMany(PortofolioImage::class, 'portofolio_id');
    }

    protected static function booted(): void
    {
        static::creating(function (self $m): void {
            if (blank($m->slug) && filled($m->title)) {
                $m->slug = self::uniqueSlug($m->title);
            }
        });
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'item';
        $slug = $base; $i = 1;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
