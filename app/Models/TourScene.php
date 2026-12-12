<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One 360° panorama (equirectangular image) in the 360 View tour. */
class TourScene extends Model
{
    protected $guarded = [];

    protected $casts = ['is_published' => 'boolean'];
}
