<?php

namespace App\Models;

use App\Enums\CparStatus;
use App\Enums\UrgencyLevel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cpar extends Model
{
    /** @use HasFactory<\Database\Factories\CparFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'ticket_number',
        'title',
        'description',
        'root_cause',
        'corrective_action',
        'preventive_action',
        'status',
        'urgency',
        'target_date',
        'completed_at',
        'category_id',
        'reporter_id',
        'department_id',
        'assigned_to',
    ];

    protected function casts(): array
    {
        return [
            'status' => CparStatus::class,
            'urgency' => UrgencyLevel::class,
            'target_date' => 'date',
            'completed_at' => 'date',
        ];
    }

    /**
     * Get the category of this CPAR.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the user who reported this CPAR.
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    /**
     * Get the department this CPAR belongs to.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the user assigned to this CPAR.
     */
    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get all approvals for this CPAR.
     */
    public function approvals(): HasMany
    {
        return $this->hasMany(CparApproval::class);
    }

    /**
     * Get all comments on this CPAR.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(CparComment::class);
    }

    /**
     * Get all attachments for this CPAR.
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(CparAttachment::class);
    }
}
