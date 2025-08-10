<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'name',
        'role',
        'bio',
        'image',
    ];

    public function projects()
    {
        return $this->hasMany(\App\Models\Project::class, 'team_member_id');
    }
}
