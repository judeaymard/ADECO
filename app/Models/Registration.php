<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_code',
        'pass_type',
        'first_name',
        'last_name',
        'email',
        'phone',
        'country',
        'organization',
        'job_title',
        'selected_sessions',
        'total_amount',
        'status',
    ];

    protected $casts = [
        'selected_sessions' => 'array',
        'total_amount' => 'decimal:2',
    ];

    public static function generateCode(): string
    {
        do {
            $code = 'SIMA-' . strtoupper(substr(uniqid(), -6));
        } while (self::where('registration_code', $code)->exists());

        return $code;
    }
}

