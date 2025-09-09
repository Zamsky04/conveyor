<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Conveyor extends Model
{
    use HasFactory;

    // Sesuaikan kolom yang ada di tabelmu. Minimal: name, slug
    protected $fillable = [
        'name',
        'slug',
        'type',
        'location',
        'description',
        'image'
    ];

    protected $casts = [];

    protected static function booted(): void
    {
        // Generate slug saat create (jika belum diisi)
        static::creating(function (self $model): void {
            if (blank($model->slug) && filled($model->name)) {
                $model->slug = self::uniqueSlug($model->name);
            }
        });

        // Jika nama berubah dan slug kosong, isi ulang (opsional)
        static::updating(function (self $model): void {
            if ($model->isDirty('name') && blank($model->slug)) {
                $model->slug = self::uniqueSlug($model->name, $model->getKey());
            }
        });
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'item';
        $slug = $base;
        $i = 1;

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
