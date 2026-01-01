<?php

namespace App\Enums;

enum CparStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case Reviewing = 'reviewing';
    case Investigating = 'investigating';
    case Verifying = 'verifying';
    case Approved = 'approved';
    case Closed = 'closed';
    case Rejected = 'rejected';

    /**
     * Get the label for the status
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Submitted => 'Diajukan',
            self::Reviewing => 'Ditinjau',
            self::Investigating => 'Investigasi',
            self::Verifying => 'Verifikasi',
            self::Approved => 'Disetujui',
            self::Closed => 'Selesai',
            self::Rejected => 'Ditolak',
        };
    }

    /**
     * Get the color for UI rendering
     */
    public function color(): string
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Submitted => 'blue',
            self::Reviewing => 'yellow',
            self::Investigating => 'orange',
            self::Verifying => 'purple',
            self::Approved => 'green',
            self::Closed => 'gray',
            self::Rejected => 'red',
        };
    }
}
