<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class profile extends Model
{
    protected $fillable = [
        'user_id',
        'avatar',
    ];
    public function skills()
    {
        return $this->belongsToMany(Skill::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
