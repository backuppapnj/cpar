<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CparAttachment extends Model
{
    /** @use HasFactory<\Database\Factories\CparAttachmentFactory> */
    use HasFactory;

    protected $fillable = [
        'cpar_id',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
        ];
    }

    /**
     * Get the CPAR that this attachment belongs to.
     */
    public function cpar(): BelongsTo
    {
        return $this->belongsTo(Cpar::class);
    }

    /**
     * Get the user who uploaded this attachment.
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
