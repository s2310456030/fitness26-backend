<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Difficulty extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'sort_order',
    ];

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
