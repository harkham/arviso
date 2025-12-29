<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

use Laravel\Cashier\Billable;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, Billable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'company_name',
        'company_logo',
        'company_description',
        'showroom_slug',
        'showroom_enabled',
        'showroom_visibility',
        'showroom_private_token',
        'showroom_password',
        'showroom_banner',
        'theme_color',
        'plan',
        'custom_domain',
        'domain_verified',
        'showroom_theme',
        'showroom_intro_enabled',
        'showroom_studio_enabled',
        'showroom_contact_enabled',
        'showroom_contact_email',
        'allowed_embed_domains',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'showroom_password',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var list<string>
     */
    protected $appends = [
        'company_logo_url',
        'showroom_banner_url',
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
            'showroom_enabled' => 'boolean',
            'showroom_intro_enabled' => 'boolean',
            'showroom_studio_enabled' => 'boolean',
            'showroom_contact_enabled' => 'boolean',
            'allowed_embed_domains' => 'array',
        ];
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    protected function storageDisk(): string
    {
        return config('filesystems.default');
    }

    public function getCompanyLogoUrlAttribute(): ?string
    {
        if (!$this->company_logo) {
            return null;
        }
        return Storage::disk($this->storageDisk())->url($this->company_logo);
    }

    public function getShowroomBannerUrlAttribute(): ?string
    {
        if (!$this->showroom_banner) {
            return null;
        }
        return Storage::disk($this->storageDisk())->url($this->showroom_banner);
    }

    public function models3d()
    {
        return $this->hasMany(\App\Models\Model3D::class);
    }

    public function leads()
    {
        return $this->hasMany(\App\Models\Lead::class);
    }

    public function collections()
    {
        return $this->hasMany(\App\Models\Collection::class);
    }

    // Plan helpers
    public function getPlanLimits(): array
    {
        $plan = $this->plan ?? 'free';
        $planConfig = config("plans.{$plan}", config('plans.free'));

        // Return limits with plan name for compatibility
        $limits = $planConfig['limits'] ?? [];
        $limits['name'] = $planConfig['name_key'] ?? $plan;

        return $limits;
    }

    public function canUploadModel(): bool
    {
        $limits = $this->getPlanLimits();
        if ($limits['models'] === -1) return true;
        return $this->models3d()->count() < $limits['models'];
    }

    public function canCreateCollection(): bool
    {
        $limits = $this->getPlanLimits();
        if ($limits['collections'] === -1) return true;
        return $this->collections()->count() < $limits['collections'];
    }

    public function getUsage(): array
    {
        $limits = $this->getPlanLimits();
        return [
            'models' => [
                'used' => $this->models3d()->count(),
                'limit' => $limits['models'],
            ],
            'collections' => [
                'used' => $this->collections()->count(),
                'limit' => $limits['collections'],
            ],
            'views' => [
                'used' => $this->getMonthlyViewsUsage(),
                'limit' => $limits['views'],
                'reset_date' => $this->getResetDate()->format('d/m/Y'),
            ],
            'plan' => $this->plan ?? 'free',
            'plan_name' => $limits['name'],
            'max_file_size_mb' => $limits['max_file_size_mb'] ?? 5,
        ];
    }

    /**
     * Count public/featured models
     */
    public function countPublicModels(): int
    {
        return $this->models3d()->whereIn('visibility', ['public', 'featured'])->count();
    }

    /**
     * Check if user can make a model public (based on plan limit)
     */
    public function canMakeModelPublic(): bool
    {
        $limits = $this->getPlanLimits();
        $limit = $limits['models'] ?? 3;
        if ($limit === -1) return true; // Unlimited
        return $this->countPublicModels() < $limit;
    }

    /**
     * Enforce public model limit by setting excess models to private
     * Call this when a user downgrades their plan
     */
    public function enforcePublicModelLimit(): int
    {
        $limits = $this->getPlanLimits();
        $limit = $limits['models'] ?? 3;
        
        if ($limit === -1) return 0; // Unlimited
        
        $publicModels = $this->models3d()
            ->whereIn('visibility', ['public', 'featured'])
            ->orderBy('updated_at', 'desc')
            ->get();
        
        $downgraded = 0;
        foreach ($publicModels as $index => $model) {
            if ($index >= $limit) {
                $model->update(['visibility' => 'private']);
                $downgraded++;
            }
        }
        return $downgraded;
    }

    /**
     * Generate a new private token for the showroom
     */
    public function generateShowroomToken(): string
    {
        $token = (string) \Illuminate\Support\Str::uuid();
        $this->update(['showroom_private_token' => $token]);
        return $token;
    }

    /**
     * Verify showroom password
     */
    public function verifyShowroomPassword(string $password): bool
    {
        if (!$this->showroom_password) {
            return true;
        }
        return \Illuminate\Support\Facades\Hash::check($password, $this->showroom_password);
    }

    /**
     * Check if showroom requires password
     */
    public function showroomRequiresPassword(): bool
    {
        return $this->showroom_visibility === 'password' && !empty($this->showroom_password);
    }

    /**
     * Get the next reset date for basic monthly interactions
     */
    public function getResetDate(): \Carbon\Carbon
    {
        // Simple logic: Reset on the "created_at" day of the current/next month
        $day = $this->created_at->day;
        $now = now();
        
        // If today is past the reset day, next reset is next month
        // If today is before, next reset is this month
        $resetDate = $now->copy()->day($day);
        
        if ($now->day >= $day) {
            $resetDate->addMonth();
        }

        // Handle edge case (e.g. created on 31st, next month is Feb)
        // Carbon handles this (e.g. 31 Jan + 1 month -> 3 March), but let's be safe and snap to last day if overflow
        if ($resetDate->day !== $day) {
            $resetDate->day(1); // Reset to start of overflow month? 
            // More accurately, billing usually snaps to last day of month
            // Let's stick to simple: +1 month from "last reset"
        }
        
        return $resetDate; 
    }

    /**
     * Get Views Used in current period
     */
    public function getMonthlyViewsUsage(): int
    {
        $resetDate = $this->getResetDate();
        $startDate = $resetDate->copy()->subMonth(); // Period started 1 month ago

        // Count "Showroom Visits" (AnalyticsEvent) for this user
        return \App\Models\AnalyticsEvent::where('user_id', $this->id)
            ->where('event_type', 'showroom_visit')
            ->whereBetween('created_at', [$startDate, $resetDate])
            ->count();
    }

    /**
     * Check if showroom is accessible via public slug
     */
    public function showroomIsPublic(): bool
    {
        return $this->showroom_visibility === 'public';
    }
}
