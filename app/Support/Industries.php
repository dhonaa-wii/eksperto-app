<?php

namespace App\Support;

class Industries
{
    public const NAMES = [
        'agriculture' => 'Agriculture, Fisheries, and Livestock',
        'construction' => 'Construction and Renovation',
        'household' => 'Home, Property, and Grounds Services',
        'repair' => 'Repair and Maintenance',
        'retail' => 'Retail, Wholesale, and E-commerce',
        'food' => 'Food, Beverage, and Catering',
        'tourism' => 'Hospitality and Tourism',
        'manufacturing' => 'Manufacturing and Food Processing',
        'transport' => 'Transportation, Delivery, and Logistics',
        'education' => 'Education, Tutoring, and Training',
        'technology' => 'IT, Software, and Web Development',
        'creative' => 'Creative, Media, and Design',
        'writing' => 'Writing, Translation, and Documentation',
        'marketing' => 'Marketing, Sales, and Customer Support',
        'professional' => 'Office, Administrative, and Business Services',
        'technical_services' => 'Professional and Technical Services',
        'health' => 'Health, Care, and Social Services',
        'wellness' => 'Beauty, Wellness, and Fitness',
        'arts' => 'Arts, Entertainment, and Events',
        'government' => 'Government and Community Services',
        'pets' => 'Pet and Animal Services',
        'crafts' => 'Crafts, Sewing, and Custom Products',
        'automotive' => 'Automotive and Motorcycle Services',
        'other' => 'Others',
    ];

    // Default job post image, shown when the employer uploads no photo. Files are built by scripts/generate-industry-covers.js.
    public static function cover(?string $key): string
    {
        return asset('images/industries/'.(array_key_exists((string) $key, self::NAMES) ? $key : 'other').'.svg');
    }

    public static function icon(?string $key): string
    {
        return match ($key) {
            'agriculture' => 'agriculture',
            'construction' => 'construction',
            'household' => 'home_work',
            'repair' => 'build',
            'retail' => 'storefront',
            'food' => 'restaurant',
            'tourism', 'hospitality' => 'luggage',
            'manufacturing' => 'factory',
            'transport' => 'local_shipping',
            'education' => 'school',
            'technology' => 'code',
            'creative' => 'palette',
            'writing' => 'edit_note',
            'marketing' => 'campaign',
            'professional', 'services' => 'business_center',
            'technical_services' => 'architecture',
            'health' => 'health_and_safety',
            'wellness' => 'spa',
            'arts' => 'theater_comedy',
            'government' => 'account_balance',
            'pets' => 'pets',
            'crafts' => 'content_cut',
            'automotive' => 'car_repair',
            'finance' => 'payments',
            default => 'category',
        };
    }

    public const TASKS = [
        'agriculture' => [
            'Planting Assistance',
            'Harvesting Assistance',
            'Produce Sorting and Packing',
            'Fish Sorting and Packing',
            'Fishing Gear Cleaning',
            'Livestock Feeding',
            'Farm Cleanup',
        ],
        'construction' => [
            'Site Cleanup',
            'Materials Handling',
            'Painting',
            'Carpentry',
            'Tiling',
            'Masonry',
            'Structural Work Assistance',
        ],
        'household' => [
            'House Cleaning',
            'Deep Cleaning',
            'Home Organization',
            'Yard Cleanup',
            'Gardening',
            'Grass Cutting',
            'Property Cleanup',
            'Furniture Assembly',
        ],
        'repair' => [
            'Appliance Repair',
            'Plumbing',
            'Electrical Work',
            'Air-Conditioning Servicing',
            'Bicycle Repair',
            'Vehicle Maintenance',
            'Computer Repair',
        ],
        'retail' => [
            'Shelf Restocking',
            'Inventory Counting',
            'Product Labeling',
            'Order Packing',
            'Product Listing Upload',
            'Live-Selling Assistance',
            'Sales Booth Assistance',
        ],
        'food' => [
            'Ingredient Preparation',
            'Cooking',
            'Baking',
            'Food Packing',
            'Food Serving',
            'Dishwashing',
            'Catering Setup',
            'Food Stall Assistance',
        ],
        'tourism' => [
            'Room Cleaning',
            'Laundry Assistance',
            'Guest Reception',
            'Tour Assistance',
            'Travel Itinerary Planning',
            'Event Setup',
        ],
        'manufacturing' => [
            'Product Sorting',
            'Manual Assembly',
            'Product Packaging',
            'Visual Quality Checking',
            'Inventory Counting',
            'Production Area Cleanup',
        ],
        'transport' => [
            'Local Errands',
            'Parcel Delivery',
            'Local Driving',
            'Moving Assistance',
            'Loading and Unloading',
            'Parcel Sorting',
            'Warehouse Assistance',
        ],
        'education' => [
            'Elementary Tutoring',
            'High School Subject Tutoring',
            'College Subject Tutoring',
            'English Tutoring',
            'Coding Tutoring',
            'Music Lessons',
            'Review Sessions',
            'Learning Materials Preparation',
        ],
        'technology' => [
            'Website Development',
            'Website Updates',
            'Bug Fixing',
            'App Development',
            'UI/UX Design',
            'Database Setup',
            'Software Testing',
            'Spreadsheet Automation',
            'Computer Setup',
            'Technical Support',
        ],
        'creative' => [
            'Graphic Design',
            'Logo Design',
            'Layout Design',
            'Photography',
            'Videography',
            'Video Editing',
            'Photo Editing',
            'Illustration',
            'Voice-Over',
            'Animation',
        ],
        'writing' => [
            'Article Writing',
            'Copywriting',
            'Proofreading',
            'Translation',
            'Transcription',
            'Captioning',
            'Report Formatting',
            'Presentation Design',
        ],
        'marketing' => [
            'Social Media Management',
            'Content Scheduling',
            'Product Photography',
            'Online Store Support',
            'Customer Inquiry Handling',
            'Sales Promotion',
            'Market Research Assistance',
        ],
        'professional' => [
            'Data Entry',
            'Virtual Assistance',
            'Document Formatting',
            'File Digitization',
            'Records Organization',
            'Spreadsheet Setup',
            'Bookkeeping Support',
            'Appointment Scheduling',
        ],
        'technical_services' => [
            'Accounting Services',
            'Legal Consultation',
            'Engineering Consultation',
            'Architectural Design',
            'CAD Drafting',
            'Project Cost Estimation',
            'Business Consulting',
        ],
        'health' => [
            'Appointment Desk Assistance',
            'Supply Inventory',
            'Outreach Setup',
            'Non-Medical Companion Assistance',
            'Childcare',
            'Elderly Care',
            'Health Education Assistance',
        ],
        'wellness' => [
            'Haircutting',
            'Makeup Services',
            'Nail Care',
            'Hair Styling',
            'Personal Fitness Coaching',
            'Dance Instruction',
            'Wellness Session Assistance',
        ],
        'arts' => [
            'Event Setup',
            'Event Decoration',
            'Registration Desk Assistance',
            'Ushering',
            'Hosting',
            'Music Performance',
            'Sound System Assistance',
            'Booth Setup',
            'Event Cleanup',
        ],
        'government' => [
            'Community Event Setup',
            'Registration Desk Assistance',
            'Records Organization',
            'Relief Goods Packing',
            'Donation Sorting',
            'Community Cleanup',
        ],
        'pets' => [
            'Pet Sitting',
            'Dog Walking',
            'Pet Feeding',
            'Pet Bathing',
            'Pet Area Cleanup',
            'Pet Transport Assistance',
        ],
        'crafts' => [
            'Clothing Alteration',
            'Sewing',
            'Embroidery',
            'Craft Assembly',
            'Gift Wrapping',
            'Custom Printing',
            'Souvenir Making',
        ],
        'automotive' => [
            'Car Washing and Interior Cleaning',
            'Vehicle Detailing',
            'Motorcycle Cleaning',
            'Auto Shop Assistance',
            'Auto Parts Inventory',
            'Oil and Filter Change',
            'Tire Repair and Replacement',
            'Battery Testing and Replacement',
            'Motorcycle Tune-Up',
            'Vehicle Diagnostics',
            'Auto Electrical Repair',
            'Brake and Suspension Repair',
            'Auto Air-Conditioning Service',
            'Body Repair and Repainting',
        ],
        'other' => [],
    ];

    public static function taskOptions(string $industry, array $saved = []): array
    {
        $previous = ($saved['industry'] ?? null) === $industry ? $saved['tasks'] : [];

        return array_values(array_unique([...self::TASKS[$industry], ...$previous, 'Others']));
    }

    public static function label(?string $key): ?string
    {
        return self::NAMES[$key] ?? match ($key) {
            'finance' => 'Financial services', 'hospitality' => 'Food and hospitality',
            'services' => 'Professional and personal services',
            default => null,
        };
    }

    public static function preferenceRules(mixed $industry, array $saved = []): array
    {
        $tasks = is_string($industry) && isset(self::TASKS[$industry]) ? self::taskOptions($industry, $saved) : [];

        return [
            'job_preference' => ['required', 'array:industry,tasks'],
            'job_preference.industry' => ['required', 'string', \Illuminate\Validation\Rule::in(array_keys(self::NAMES))],
            'job_preference.tasks' => ['required', 'array', 'list', 'min:1', 'max:'.count($tasks)],
            'job_preference.tasks.*' => ['required', 'string', 'distinct', \Illuminate\Validation\Rule::in($tasks)],
        ];
    }
}
