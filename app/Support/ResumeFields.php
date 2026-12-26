<?php

namespace App\Support;

class ResumeFields
{
    public const LABELS = [
        'name' => 'Full name', 'address' => 'Address', 'postal_code' => 'Postal code',
        'objective' => 'Career objective', 'religion' => 'Religion', 'civil_status' => 'Civil status',
        'attainment' => 'Educational attainment', 'education_history' => 'School history',
        'technical' => 'Technical skills', 'soft' => 'Soft skills', 'experience' => 'Work experience',
        'phone' => 'Phone number', 'email' => 'Email address',
    ];

    public const LONG_FIELDS = ['objective', 'education_history', 'technical', 'soft', 'experience'];

    public static function limit(string $field): int
    {
        return in_array($field, self::LONG_FIELDS, true) ? 4000 : ($field === 'address' ? 600 : 255);
    }
}
