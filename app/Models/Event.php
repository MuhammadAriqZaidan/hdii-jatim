<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $type
 * @property string $date
 * @property string $location
 * @property string|null $description
 * @property string|null $image
 * @property int|null $max_participants
 * @property int $price
 * @property int $sponsor_price
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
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
        'price',
        'max_participants',
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }

        // Handle old paths (pre-defined in public/images)
        if (str_starts_with($this->image, '/images/') || str_starts_with($this->image, 'images/')) {
            return str_starts_with($this->image, '/') ? $this->image : '/' . $this->image;
        }

        // Handle full URLs
        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }

        // Handle new paths (stored in storage/app/public/events)
        return asset('storage/' . $this->image);
    }

    public function users()
    {
        return $this->belongsToMany(User::class)
                    ->withPivot('status', 'participated_at', 'committee_role', 'points_earned')
                    ->withTimestamps();
    }
}
