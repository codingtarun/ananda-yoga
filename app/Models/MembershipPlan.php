<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BillingCycle;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MembershipPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'price', 'currency', 'billing_cycle',
        'validity_days', 'class_credits', 'includes_online', 'includes_studio',
        'includes_on_demand', 'includes_private_sessions', 'is_intro_offer',
        'is_featured', 'is_best_value', 'features', 'razorpay_plan_id',
        'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'billing_cycle'              => BillingCycle::class,
            'price'                      => 'decimal:2',
            'includes_online'            => 'boolean',
            'includes_studio'            => 'boolean',
            'includes_on_demand'         => 'boolean',
            'is_intro_offer'             => 'boolean',
            'is_featured'                => 'boolean',
            'is_best_value'              => 'boolean',
            'is_active'                  => 'boolean',
            'features'                   => 'array',
        ];
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function isUnlimited(): bool
    {
        return is_null($this->class_credits);
    }

    public function getPricePerClassAttribute(): ?float
    {
        if ($this->class_credits && $this->class_credits > 0) {
            return round($this->price / $this->class_credits, 2);
        }
        return null;
    }
}
