<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use Str;

/**
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string $location
 * @property string|null $description
 * @property string|null $image
 * @property numeric|null $length
 * @property numeric|null $width
 * @property numeric|null $speed
 * @property numeric|null $capacity
 * @property string|null $material
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $installation_date
 * @property \Illuminate\Support\Carbon|null $last_maintenance
 * @property array<array-key, mixed>|null $specifications
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $dimension
 * @property-read mixed $formatted_capacity
 * @property-read mixed $image_url
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor byLocation($location)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor byType($type)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereCapacity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereInstallationDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereLastMaintenance($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereLength($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereMaterial($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereSpecifications($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereSpeed($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereWidth($value)
 * @mixin \Eloquent
 */
class Conveyor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'location',
        'description',
        'image',
        'status'
    ];

    // Accessor untuk mendapatkan URL gambar
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return Storage::url($this->image);
        }
        return asset('images/conveyor-default.png'); // default image
    }

    // Mutator untuk menyimpan gambar
    public function setImageAttribute($value)
    {
        if ($value && is_file($value)) {
            $this->attributes['image'] = $value->store('conveyors', 'public');
        } elseif (is_string($value)) {
            $this->attributes['image'] = $value;
        }
    }

    // Scope untuk filter berdasarkan status
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByLocation($query, $location)
    {
        return $query->where('location', 'like', '%' . $location . '%');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Static method untuk mendapatkan daftar tipe conveyor
    public static function getConveyorTypes()
    {
        return [
            'belt' => 'Conveyor Belt',
            'chain' => 'Conveyor Chain',
            'table_top' => 'Table Top Chain Conveyor',
            'sushi_chain' => 'Sushi Chain Conveyor',
            'heavy_duty' => 'Heavy Duty Conveyor',
            'curve' => 'Curve Conveyor',
            'wiremesh' => 'Wiremesh Conveyor',
            'modular' => 'Modular Conveyor',
            'vertical' => 'Vertical Conveyor',
            'bandara' => 'Bandara Conveyor',
            'transfer' => 'Transfer Conveyor',
            'metal_detector' => 'Metal Detector Conveyor',
            'tambang' => 'Tambang Conveyor',
            'batu_bara' => 'Batu Bara Conveyor',
            'semen' => 'Semen Conveyor',
            'tanah' => 'Conveyor Tanah',
            'pasir' => 'Conveyor Pasir'
        ];
    }

    // Static method untuk mendapatkan daftar lokasi umum
    public static function getCommonLocations()
    {
        return [
            'Bandara Soekarno-Hatta',
            'Bandara Halim Perdanakusuma',
            'Bandara Juanda',
            'Bandara Ngurah Rai',
            'Pelabuhan Tanjung Priok',
            'Pelabuhan Tanjung Perak',
            'Pabrik Semen Gresik',
            'PT. Freeport Indonesia',
            'PT. Kaltim Prima Coal',
            'Mall Taman Anggrek',
            'Mall Grand Indonesia',
            'Gudang Logistik Jakarta',
            'Pabrik Tekstil Bandung',
            'Warehouse Surabaya'
        ];
    }

    // Method untuk format kapasitas
    public function getFormattedCapacityAttribute()
    {
        if ($this->capacity) {
            return number_format($this->capacity, 0) . ' kg';
        }
        return '-';
    }

    // Method untuk format dimensi
    public function getDimensionAttribute()
    {
        $length = $this->length ? $this->length . 'm' : '-';
        $width = $this->width ? $this->width . 'm' : '-';
        return $length . ' x ' . $width;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = self::generateUniqueSlug($model->name);
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty('name')) {
                $model->slug = self::generateUniqueSlug($model->name);
            }
        });
    }

    private static function generateUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $count = static::where('slug', 'LIKE', "{$slug}%")->count();
        return $count ? "{$slug}-{$count}" : $slug;
    }
}
