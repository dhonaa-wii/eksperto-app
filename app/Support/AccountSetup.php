<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Illuminate\Validation\Rule;

class AccountSetup
{
    public const COMPANY_DOCUMENTS = ['authorization_proof', 'business_permit', 'sec_dti', 'bir'];

    public const DOCUMENTS = [...self::COMPANY_DOCUMENTS, 'id_photo'];

    private const LABELS = [
        'owns_business' => 'Do you own a business?',
        'business_name' => 'What is your business name?',
        'industry' => 'Which industry do you work in?',
        'organization_link' => 'What is your business website or social page?',
        'id_photo' => 'Upload a photo of yourself holding a valid ID',
        'institution_name' => 'What is the name of your institution?',
        'company_name' => 'What is your registered company name?',
        'representative_name' => 'Who is the authorized company representative?',
        'authorization_proof' => 'Upload proof of the representative’s authorization',
        'business_permit' => 'Upload your business permit',
        'sec_dti' => 'Upload your SEC or DTI registration',
        'bir' => 'Upload your BIR registration',
        'account_type' => 'What type of account are you setting up?',
        'mode' => 'How will you use your personal account?',
        'name' => 'What is your full name?',
        'mobile' => 'What is your phone number?',
        'region' => 'Which region do you live in?',
        'area' => 'Which province or independent city do you live in?',
        'city' => 'Which city or municipality do you live in?',
        'barangay' => 'Which barangay do you live in?',
        'street' => 'What is your street or sitio?',
        'working_age' => 'Can you confirm you are of legal working age?',
        'sex' => 'What is your sex?',
        'dob' => 'What is your date of birth?',
        'nationality' => 'What is your nationality?',
        'education' => 'What is your highest educational attainment?',
        'job_preference' => 'What work would you prefer?',
        'work_location' => 'Where would you prefer to work?',
        'availability' => 'What is your work availability?',
        'work_schedule' => 'Which days and times can you work?',
        'skills' => 'What skills would you like to share?',
        'experience' => 'What work experience would you like to share?',
        'certificates' => 'Would you like to add any certificates?',
        'employment' => 'What is your employment status?',
        'disability' => 'Do you identify as a person with a disability?',
        'categories' => 'Which disability categories apply to you?',
        'cause' => 'What is the cause of your disability?',
    ];

    private const OPTIONS = [
        'owns_business' => ['yes' => 'Yes', 'no' => 'No'],
        'industry' => Industries::NAMES,
        'account_type' => ['personal' => 'Personal', 'company' => 'Company', 'institution' => 'Institution'],
        'mode' => ['job_seeker' => 'Job Seeker', 'employer' => 'Employer'],
        'working_age' => ['yes' => 'I declare that I am of legal working age.'],
        'sex' => ['female' => 'Female', 'male' => 'Male', 'undisclosed' => 'Prefer not to say'],
        'education' => ['none' => 'No formal education', 'elementary' => 'Elementary', 'high_school' => 'High school', 'senior_high' => 'Senior high school', 'vocational' => 'Technical or vocational', 'some_college' => 'Some college', 'college' => 'College graduate', 'postgraduate' => 'Postgraduate'],
        'preferred_job' => ['construction' => 'Construction worker', 'electrician' => 'Electrician', 'housekeeping' => 'Housekeeper', 'retail' => 'Retail assistant', 'food_service' => 'Food service worker', 'other' => 'Other', 'open' => 'Open to different jobs'],
        'work_location' => ['nearby' => 'Nearby', 'anywhere' => 'Anywhere'],
        'availability' => ['immediately' => 'Immediate', 'work_schedule' => 'Work schedule'],
        'work_schedule' => ['weekday_daytime' => 'Weekday daytime', 'weekday_evenings' => 'Weekday evenings', 'nights' => 'Nights', 'weekends' => 'Weekends'],
        'employment' => ['employed' => 'Employed', 'unemployed' => 'Unemployed', 'self_employed' => 'Self-employed'],
        'disability' => ['yes' => 'Yes', 'no' => 'No', 'undisclosed' => 'Prefer not to say'],
        'categories' => [
            'hearing' => 'Deaf or hard of hearing', 'intellectual' => 'Intellectual disability',
            'learning' => 'Learning disability', 'mental' => 'Mental disability',
            'physical' => 'Physical disability (orthopedic)', 'psychosocial' => 'Psychosocial disability',
            'speech' => 'Speech and language impairment', 'visual' => 'Visual disability',
            'cancer' => 'Cancer', 'rare_disease' => 'Rare disease',
        ],
        'cause' => ['congenital' => 'Congenital or inborn', 'acquired' => 'Acquired', 'unknown' => 'Unknown', 'undisclosed' => 'Prefer not to say'],
    ];

    public static function steps(array $answers): array
    {
        $steps = ['account_type'];
        if (($answers['account_type'] ?? null) === 'institution') {
            return [...$steps, 'institution_name', 'industry', 'organization_link', ...self::addressSteps($answers), 'representative_name', 'mobile', 'authorization_proof'];
        }
        if (($answers['account_type'] ?? null) === 'company') {
            return [...$steps, 'company_name', 'industry', 'organization_link', ...self::addressSteps($answers), 'representative_name', 'mobile', ...self::COMPANY_DOCUMENTS];
        }
        if (($answers['account_type'] ?? null) === 'personal') {
            $steps[] = 'mode';
        }
        if (($answers['mode'] ?? null) === 'job_seeker') {
            $steps = [...$steps, 'name', 'sex', 'dob', ...self::addressSteps($answers), 'mobile',
                'nationality', 'working_age', 'disability'];
            if (($answers['disability'] ?? null) === 'yes') {
                array_push($steps, 'categories', 'cause');
            }
            return [...$steps, 'employment', 'education', 'job_preference', 'work_location',
                'availability', ...(($answers['availability'] ?? null) === 'work_schedule' ? ['work_schedule'] : []),
                'skills', 'experience', 'certificates'];
        }

        if (($answers['mode'] ?? null) === 'employer') {
            return [...$steps, 'name', 'mobile', ...self::personalEmployerSteps($answers)];
        }

        return [...$steps, 'name', 'mobile'];
    }

    public static function personalEmployerSteps(array $answers, bool $fromJobSeeker = false): array
    {
        $steps = ['owns_business'];
        if (($answers['owns_business'] ?? null) === 'yes') {
            $levels = self::addressSteps(PhilippineAddress::businessFields($answers));
            $address = array_keys(array_intersect(PhilippineAddress::BUSINESS_FIELDS, $levels));
            return [...$steps, 'business_name', 'industry', ...$address, 'organization_link', 'business_permit', 'id_photo'];
        }
        if (($answers['owns_business'] ?? null) === 'no') {
            return [...$steps, 'industry', ...($fromJobSeeker && (!empty($answers['street']) || !empty($answers['barangay'])) ? [] : self::addressSteps($answers)), 'id_photo'];
        }

        return $steps;
    }

    private static function addressSteps(array $answers): array
    {
        return PhilippineAddress::independent($answers)
            ? ['region', 'area', 'barangay', 'street']
            : ['region', 'area', 'city', 'barangay', 'street'];
    }

    public static function label(string $step, ?string $accountType = null): string
    {
        if (isset(PhilippineAddress::BUSINESS_FIELDS[$step])) {
            $accountType = 'business';
            $step = PhilippineAddress::BUSINESS_FIELDS[$step];
        }
        if (in_array($accountType, ['company', 'institution', 'business'], true)) {
            return match ($step) {
                'industry' => "Which industry is your {$accountType} in?",
                'organization_link' => "What is your {$accountType} website or social page?",
                'representative_name' => "Who is the authorized {$accountType} representative?",
                'region' => "Which region is your {$accountType} located in?",
                'area' => "Which province or independent city is your {$accountType} located in?",
                'city' => "Which city or municipality is your {$accountType} located in?",
                'barangay' => "Which barangay is your {$accountType} located in?",
                'street' => "What is the street, sitio, or purok of your {$accountType} address?",
                default => self::LABELS[$step],
            };
        }

        return self::LABELS[$step];
    }

    public static function section(string $step, bool $jobSeeker = false, ?string $accountType = null): string
    {
        if (isset(PhilippineAddress::BUSINESS_FIELDS[$step])) {
            return 'Business';
        }

        return match ($step) {
            'account_type', 'mode' => 'Account',
            'industry', 'organization_link' => match ($accountType) {
                'company' => 'Company details', 'institution' => 'Institution details', default => 'Business',
            },
            'owns_business', 'business_name' => 'Business',
            'id_photo' => 'Documents',
            'company_name' => 'Company details',
            'institution_name' => 'Institution details',
            'authorization_proof', 'business_permit', 'sec_dti', 'bir' => 'Documents',
            'name' => $jobSeeker ? 'Personal details' : 'Contact',
            'representative_name', 'mobile' => 'Contact',
            'nationality', 'working_age', 'disability', 'categories', 'cause' => 'Eligibility',
            'employment', 'education', 'job_preference', 'work_location', 'availability', 'work_schedule', 'skills', 'experience' => 'Work',
            'certificates' => 'Documents',
            'region', 'area', 'city', 'barangay', 'street' => 'Address',
            default => 'Personal details',
        };
    }

    public static function options(string $step, array $answers): array
    {
        if (isset(PhilippineAddress::BUSINESS_FIELDS[$step])) {
            $step = PhilippineAddress::BUSINESS_FIELDS[$step];
            $answers = PhilippineAddress::businessFields($answers);
        }
        if (in_array($step, ['region', 'area', 'city', 'barangay'], true)) {
            return PhilippineAddress::options($step, $answers);
        }

        return self::OPTIONS[$step] ?? [];
    }

    public static function savedAvailabilityOptions(array $answers): array
    {
        $legacy = ['two_weeks' => 'Within two weeks', 'one_month' => 'Within a month', 'later' => 'More than a month from now', 'flexible' => 'Flexible'];

        return self::OPTIONS['availability'] + array_intersect_key($legacy, [($answers['availability'] ?? '') => true]);
    }

    public static function rules(string $step, array $answers): array
    {
        $choices = Rule::in(array_keys(self::options($step, $answers)));
        if (in_array($step, self::COMPANY_DOCUMENTS, true)) {
            return [$step => [isset($answers[$step]) ? 'nullable' : 'required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120']];
        }

        return match ($step) {
            'industry' => [$step => [self::optionalIndustry($answers) ? 'nullable' : 'required', 'string', $choices]],
            'id_photo' => [$step => [isset($answers[$step]) ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png', 'max:5120']],
            'business_name' => [$step => ['required', 'string', 'max:255']],
            'organization_link' => [$step => ['nullable', 'url:http,https', 'max:2048']],
            'mobile' => [$step => ['required', 'string', 'regex:/^\+?[0-9][0-9 ()-]{6,21}[0-9]$/', 'regex:/^(?:\D*\d){8,15}\D*$/']],
            'name', 'company_name', 'institution_name', 'representative_name' => [$step => ['required', 'string', 'max:255']],
            'street', 'business_street' => [$step => ['nullable', 'string', 'max:255']],
            'dob' => [$step => ['required', 'date_format:Y-m-d', 'after:0001-01-01', 'before_or_equal:'.now('Asia/Manila')->toDateString()]],
            'categories' => [$step => ['required', 'array', 'list', 'min:1', 'max:10'], $step.'.*' => ['required', 'string', 'distinct', $choices]],
            'nationality' => [$step => ['required', 'string', 'max:100']],
            'skills', 'experience' => [$step => ['nullable', 'string', 'max:2000']],
            'work_schedule' => [$step => ['required', 'array', 'list', 'min:1', 'max:4'], $step.'.*' => ['required', 'string', 'distinct', $choices]],
            'certificates' => [$step => ['nullable', 'array', 'max:5'],
                'certificates.*' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120']],
            default => [$step => ['required', 'string', $choices]],
        };
    }

    public static function optionalIndustry(array $answers): bool
    {
        return ($answers['account_type'] ?? null) === 'personal' && ($answers['owns_business'] ?? null) === 'no';
    }

    public static function age(string $dob): int
    {
        return (int) CarbonImmutable::parse($dob, 'Asia/Manila')->diffInYears(now('Asia/Manila')->startOfDay());
    }
}
