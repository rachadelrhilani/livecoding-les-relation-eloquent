<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class joboffre extends Model
{
    protected $fillable = [
        'user_id',
        'title',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
