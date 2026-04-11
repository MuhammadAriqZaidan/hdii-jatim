<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'institution',
        'email',
        'password',
        'is_default_password',
        'is_paid',
        'registration_step',
        'phone',
        'city',
        'membership_type',
        'education',
        'experience',
        'portfolio_link',
        'doc_link',
        'extra_message',
        'ska_status',
        'ska_application_date',
        'is_sponsor',
        'company_name',
        'is_admin',
        'member_number',
    ];

    /**
     * Get the events the user has participated in.
     */
    public function events()
    {
        return $this->belongsToMany(Event::class)
                    ->withPivot('status', 'participated_at')
                    ->withTimestamps();
    }

    /**
     * Get the events the user has sponsored.
     */
    public function sponsoredEvents()
    {
        return $this->belongsToMany(Event::class, 'event_sponsor')
                    ->withPivot('status', 'registered_at')
                    ->withTimestamps();
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
