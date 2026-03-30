<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case Student    = 'student';
    case Instructor = 'instructor';
    case Admin      = 'admin';

    public function label(): string
    {
        return match($this) {
            self::Student    => 'Student',
            self::Instructor => 'Instructor',
            self::Admin      => 'Admin',
        };
    }

    public function isAdmin(): bool
    {
        return $this === self::Admin;
    }

    public function isInstructor(): bool
    {
        return $this === self::Instructor;
    }

    public function isStudent(): bool
    {
        return $this === self::Student;
    }
}
