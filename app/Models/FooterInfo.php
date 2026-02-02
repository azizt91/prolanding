<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterInfo extends Model
{
    protected $guarded = [];

    protected $casts = [
        'social_media' => 'array',
    ];
}
