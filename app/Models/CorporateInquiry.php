<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CorporateInquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name', 'contact_person', 'email', 'phone', 'team_size',
        'preferred_package', 'preferred_format', 'message', 'status',
        'notes', 'assigned_to', 'last_contacted_at',
    ];

    protected function casts(): array
    {
        return [
            'last_contacted_at' => 'datetime',
        ];
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
