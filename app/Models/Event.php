<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'type',
        'date',
        'location',
        'description',
        'image',
        'max_participants',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class)
                    ->withPivot('status', 'participated_at')
                    ->withTimestamps();
    }
}
