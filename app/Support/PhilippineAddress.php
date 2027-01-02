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

    // Polygons of [latitude, longitude] points, or null when the barangay has no known boundary.
    public static function barangayBoundary(?string $barangay): ?array
    {
        static $boundaries = [];
        if (!preg_match('/^\d{10}$/D', (string) $barangay)) {
            return null;
        }
        $city = substr($barangay, 0, 7);
        $path = resource_path('data/psgc/boundaries/'.$city.'.json');
        $boundaries[$city] ??= File::exists($path) ? File::json($path) : [];

        return $boundaries[$city][$barangay] ?? null;
    }

    // Address codes of the barangay at a point, or null when no barangay is there.
    public static function codesAt(float $latitude, float $longitude): ?array
    {
        $cities = File::json(resource_path('data/psgc/bounds.json'));
        // Simplified boundaries leave gaps of a few meters, so points about 20 m away are tried next.
        foreach ([[0, 0], [.0002, 0], [-.0002, 0], [0, .0002], [0, -.0002]] as [$north, $east]) {
            [$lat, $lng] = [$latitude + $north, $longitude + $east];
            foreach ($cities as $key => ['box' => $box, 'codes' => $codes]) {
                if ($lat < $box[0] || $lng < $box[1] || $lat > $box[2] || $lng > $box[3]) {
                    continue;
                }
                foreach (File::json(resource_path('data/psgc/boundaries/'.$key.'.json')) as $barangay => $polygons) {
                    foreach ($polygons as $rings) {
                        if (self::contains($rings, $lat, $lng)) {
                            return $codes + ['barangay' => (string) $barangay];
                        }
                    }
                }
            }
        }

        return null;
    }

    // Even-odd rule across all rings, so a point inside a hole is outside the polygon.
    private static function contains(array $rings, float $lat, float $lng): bool
    {
        $inside = false;
        foreach ($rings as $ring) {
            for ($i = 0, $j = count($ring) - 1; $i < count($ring); $j = $i++) {
                [[$lat1, $lng1], [$lat2, $lng2]] = [$ring[$i], $ring[$j]];
                if (($lat1 > $lat) !== ($lat2 > $lat)
                    && $lng < ($lng2 - $lng1) * ($lat - $lat1) / ($lat2 - $lat1) + $lng1) {
                    $inside = !$inside;
                }
            }
        }

        return $inside;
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
