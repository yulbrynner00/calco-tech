<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'technologies',
        'team_member_id',
    ];

    public function teamMember()
    {
        return $this->belongsTo(\App\Models\TeamMember::class, 'team_member_id');
    }
}
