<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CparApproval extends Model
{
    /** @use HasFactory<\Database\Factories\CparApprovalFactory> */
    use HasFactory;

    protected $fillable = [
        'cpar_id',
        'user_id',
        'status',
        'comments',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
        ];
    }

    /**
     * Get the CPAR that this approval belongs to.
     */
    public function cpar(): BelongsTo
    {
        return $this->belongsTo(Cpar::class);
    }

    /**
     * Get the user who made this approval.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
