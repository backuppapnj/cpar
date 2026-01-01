<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CparComment extends Model
{
    /** @use HasFactory<\Database\Factories\CparCommentFactory> */
    use HasFactory;

    protected $fillable = [
        'cpar_id',
        'user_id',
        'comment',
    ];

    /**
     * Get the CPAR that this comment belongs to.
     */
    public function cpar(): BelongsTo
    {
        return $this->belongsTo(Cpar::class);
    }

    /**
     * Get the user who wrote this comment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
