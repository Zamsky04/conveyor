<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portofolio extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'cover_image'];

    public function images()
    {
        return $this->hasMany(PortofolioImage::class, 'portofolio_id');
    }

}

