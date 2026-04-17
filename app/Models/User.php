<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property int $id
 * @property string $name
 * @property string $institution
 * @property string $email
 * @property string $password
 * @property bool $is_default_password
 * @property bool $is_paid
 * @property string|null $registration_step
 * @property string|null $phone
 * @property string|null $city
 * @property string|null $membership_type
 * @property string|null $education
 * @property string|null $experience
 * @property string|null $portfolio_link
 * @property string|null $doc_link
 * @property string|null $extra_message
 * @property string|null $ska_status
 * @property string|null $ska_application_date
 * @property bool $is_sponsor
 * @property string|null $company_name
 * @property bool $is_admin
 * @property string|null $member_number
 * @property string|null $sponsor_package
 * @property string|null $sponsor_logo_path
 * @property string|null $sponsor_promo_link
 * @property \Illuminate\Support\Carbon|null $sponsor_active_until
 * @property bool $is_guest
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // --- Committee Role Constants ---
    public const ROLE_KETUA = 'Ketua Panitia';
    public const ROLE_INTI = 'Panitia Inti';
    public const ROLE_BIASA = 'Panitia Biasa';
    public const ROLE_PESERTA = 'Peserta';

    /**
     * Get points allocated for a specific committee role.
     */
    public static function getPointsForRole(string $role): int
    {
        return match ($role) {
            self::ROLE_KETUA => 20,
            self::ROLE_INTI => 15,
            self::ROLE_BIASA => 10,
            default => 5, // Includes ROLE_PESERTA
        };
    }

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
        'sponsor_package',
        'sponsor_logo_path',
        'sponsor_promo_link',
        'sponsor_active_until',
        'is_guest',
        'is_active',
        'is_pengurus',
    ];

    protected $appends = ['sponsor_logo_url'];

    public function getSponsorLogoUrlAttribute()
    {
        if (!$this->sponsor_logo_path) {
            return null;
        }

        // Handle full URLs
        if (str_starts_with($this->sponsor_logo_path, 'http')) {
            return $this->sponsor_logo_path;
        }

        // Handle stored paths (stored in storage/app/public/sponsor_logos)
        return asset('storage/' . $this->sponsor_logo_path);
    }

    /**
     * Get the events the user has participated in.
     */
    public function events()
    {
        return $this->belongsToMany(Event::class)
            ->withPivot('status', 'participated_at', 'committee_role', 'points_earned')
            ->withTimestamps();
    }

    /**
     * Get the events the user has sponsored.
     */
    public function sponsoredEvents()
    {
        return $this->belongsToMany(Event::class, 'event_sponsor')
            ->withPivot('status', 'registered_at', 'is_package_claim')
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

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'sponsor_active_until' => 'datetime',
            'is_guest' => 'boolean',
            'is_active' => 'boolean',
            'is_pengurus' => 'boolean',
        ];
    }
}
