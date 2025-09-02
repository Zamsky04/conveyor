<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortofolioImage extends Model
{
    protected $fillable = ['portofolio_id', 'image_path'];

    public function portofolio()
    {
        return $this->belongsTo(Portofolio::class);
    }
}
