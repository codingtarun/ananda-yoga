<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UserRole;
use App\Enums\ExperienceLevel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'uuid', 'name', 'slug', 'email', 'phone', 'role', 'password',
        'avatar', 'country', 'city', 'date_of_birth',
        'experience_level', 'goals', 'preferred_styles', 'health_notes',
        'is_active', 'referral_code', 'referred_by',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'role'              => UserRole::class,
            'experience_level'  => ExperienceLevel::class,
            'date_of_birth'     => 'date',
            'goals'             => 'array',
            'preferred_styles'  => 'array',
            'is_active'         => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (User $user): void {
            $user->uuid          ??= (string) Str::uuid();
            $user->referral_code ??= strtoupper(Str::random(8));
            if (empty($user->slug)) {
                $base = Str::slug($user->name);
                $slug = $base;
                $i    = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = "{$base}-{$i}";
                    $i++;
                }
                $user->slug = $slug;
            }
        });
    }

    // ─── Relationships ─────────────────────────────────────────────────────

    public function instructorProfile(): HasOne
    {
        return $this->hasOne(InstructorProfile::class);
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }

    public function activeMembership(): HasOne
    {
        return $this->hasOne(Membership::class)
            ->where('status', 'active')
            ->latest('starts_at');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function journalEntries(): HasMany
    {
        return $this->hasMany(JournalEntry::class);
    }

    public function referredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(Referral::class, 'referrer_id');
    }

    public function privateSessionsAsStudent(): HasMany
    {
        return $this->hasMany(PrivateSession::class, 'student_id');
    }

    public function privateSessionsAsInstructor(): HasMany
    {
        return $this->hasMany(PrivateSession::class, 'instructor_id');
    }

    public function favorites(): BelongsToMany
    {
        return $this->belongsToMany(Video::class, 'favorites')
            ->withPivot(['progress_seconds', 'last_watched_at', 'user_rating', 'rated_at'])
            ->withTimestamps();
    }

    public function trainingApplications(): HasMany
    {
        return $this->hasMany(TrainingApplication::class);
    }

    public function blogPosts(): HasMany
    {
        return $this->hasMany(BlogPost::class, 'author_id');
    }

    // ─── Scopes ────────────────────────────────────────────────────────────

    public function scopeStudents($query)
    {
        return $query->where('role', UserRole::Student->value);
    }

    public function scopeInstructors($query)
    {
        return $query->where('role', UserRole::Instructor->value);
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', UserRole::Admin->value);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ─── Helpers ───────────────────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isInstructor(): bool
    {
        return $this->role === UserRole::Instructor;
    }

    public function isStudent(): bool
    {
        return $this->role === UserRole::Student;
    }

    public function hasActiveMembership(): bool
    {
        return $this->memberships()
            ->where('status', 'active')
            ->where('expires_at', '>=', now()->toDateString())
            ->exists();
    }

    public function hasClassCredits(): bool
    {
        return $this->memberships()
            ->where('status', 'active')
            ->whereNotNull('credits_remaining')
            ->where('credits_remaining', '>', 0)
            ->exists();
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        $name    = urlencode($this->name);
        $bgColor = substr(md5($this->email), 0, 6);
        return "https://ui-avatars.com/api/?name={$name}&background={$bgColor}&color=fff&bold=true";
    }

    public function getFirstNameAttribute(): string
    {
        return explode(' ', $this->name)[0];
    }
}
