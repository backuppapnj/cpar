<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Staff = 'staff';
    case Coordinator = 'coordinator'; // Panmud/Kasubag
    case Verifier = 'verifier'; // Panitera/Sekretaris
    case Head = 'head'; // Ketua/Wakil Ketua

    /**
     * Get the label for display
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Staff => 'Staf/PP/JSP',
            self::Coordinator => 'Panmud/Kasubag',
            self::Verifier => 'Panitera/Sekretaris',
            self::Head => 'Ketua/Wakil Ketua',
        };
    }

    /**
     * Get the permission level for RBAC logic
     * Higher numbers indicate higher authority
     */
    public function permissionLevel(): int
    {
        return match ($this) {
            self::Admin => 5,
            self::Head => 4,
            self::Verifier => 3,
            self::Coordinator => 2,
            self::Staff => 1,
        };
    }
}
