<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    // Champs modifiables en masse
    protected $fillable = [
        'name',
        'description',
        'technologies',
    ];
}
