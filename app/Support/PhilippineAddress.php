<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

class PhilippineAddress
{
    public const BUSINESS_FIELDS = [
        'business_region' => 'region', 'business_area' => 'area', 'business_city' => 'city',
        'business_barangay' => 'barangay', 'business_street' => 'street',
    ];

    public static function businessFields(array $answers): array
    {
        $address = [];
        foreach (self::BUSINESS_FIELDS as $key => $level) {
            if (isset($answers[$key])) {
                $address[$level] = $answers[$key];
            }
        }

        return $address;
    }

    public static function businessDisplay(array $answers): string
    {
        return self::display(self::businessFields($answers)) ?: ($answers['business_address'] ?? '');
    }

    public static function display(array $answers): string
    {
        $parts = [];
        foreach (['region', 'area', 'city', 'barangay'] as $level) {
            if (empty($answers[$level])) {
                continue;
            }
            $name = self::options($level, $answers)[$answers[$level]] ?? null;
            if ($name === null) {
                break;
            }
            $parts[] = $name;
        }
        $parts[] = $answers['street'] ?? null;

        return implode(', ', array_filter(array_reverse($parts))) ?: ($answers['company_address'] ?? '');
    }

    public static function options(string $step, array $answers): array
    {
        $regions = collect(File::json(resource_path('data/psgc/index.json'))['regions']);
        if ($step === 'region') {
            return $regions->pluck('name', 'code')->all();
        }

        $region = $regions->firstWhere('code', $answers['region']);
        $areas = collect($region['provinces'])->concat($region['independent']);
        if ($step === 'area') {
            return $areas->pluck('name', 'code')->sort()->all();
        }

        $area = $areas->firstWhere('code', $answers['area']);
        $cities = collect(File::json(resource_path('data/psgc/areas/'.$area['code'].'.json'))['cities']);
        if ($step === 'city') {
            return $cities->pluck('name', 'code')->all();
        }

        $city = $cities->firstWhere('code', $answers['city'] ?? $answers['area']);

        return collect($city['barangays'])->pluck(1, 0)->all();
    }

    public static function choices(array $answers): array
    {
        $choices = ['region' => self::options('region', []), 'area' => [], 'city' => [], 'barangay' => []];
        $parents = [];
        foreach (['region', 'area', 'city'] as $field) {
            $value = $answers[$field] ?? null;
            if (!is_string($value) || !isset($choices[$field][$value])) {
                break;
            }
            $parents[$field] = $value;
            $next = match ($field) {
                'region' => 'area',
                'area' => self::independent($parents) ? 'barangay' : 'city',
                'city' => 'barangay',
            };
            $choices[$next] = self::options($next, $parents);
            if ($next === 'barangay') {
                break;
            }
        }

        return $choices;
    }

    public static function independent(array $answers): bool
    {
        return isset($answers['area'])
            && File::json(resource_path('data/psgc/areas/'.$answers['area'].'.json'))['kind'] === 'independent_city';
    }
}
