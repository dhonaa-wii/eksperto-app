<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Support\AccountSetup;
use App\Support\Industries;
use App\Support\PersonalProfilePhoto;
use App\Support\PhilippineAddress;
use App\Support\ResumeFields;
use Dompdf\Dompdf;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class JobSeekerDashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        abort_unless($request->routeIs($user->homeRoute()), 403);

        return response()->view('jobseeker.dashboard', ['user' => $user])
            ->header('Cache-Control', 'no-store');
    }

    public function profile(Request $request)
    {
        $user = $this->jobSeeker($request);
        $answers = $user->setup_answers;
        $choice = fn (string $key) => AccountSetup::options($key, $answers)[$answers[$key] ?? ''] ?? null;
        $personal = [
            'Full name' => $answers['name'] ?? $user->name,
            'Sex' => $choice('sex'),
            'Date of birth' => $answers['dob'] ?? null,
            'Nationality' => $answers['nationality'] ?? null,
            'Legal working age' => $choice('working_age'),
            'Disability status' => $choice('disability'),
        ];
        if (($answers['disability'] ?? null) === 'yes') {
            $categories = AccountSetup::options('categories', $answers);
            $personal['Disability categories'] = implode(', ', array_intersect_key($categories, array_flip($answers['categories'] ?? [])));
            $personal['Cause of disability'] = $choice('cause');
        }

        $preference = $answers['job_preference'] ?? [];
        $industry = Industries::NAMES[$preference['industry'] ?? ''] ?? null;
        $tasks = implode(', ', $preference['tasks'] ?? []);
        $locationAndAvailability = [
            'Preferred work location' => $choice('work_location'),
            'Availability' => AccountSetup::savedAvailabilityOptions($answers)[$answers['availability'] ?? ''] ?? null,
        ];
        if (($answers['availability'] ?? null) === 'work_schedule') {
            $schedule = $answers['work_schedule'] ?? null;
            $locationAndAvailability['Work schedule'] = is_array($schedule)
                ? implode(', ', array_intersect_key(AccountSetup::options('work_schedule', []), array_flip($schedule)))
                : $schedule;
        }
        $jobFields = $industry || !$choice('preferred_job')
            ? ['Preferred industry' => $industry, 'Preferred tasks' => $tasks]
            : ['Preferred job' => $choice('preferred_job')];
        $sections = [
            'Personal details' => $personal + ['Employment status' => $choice('employment'), 'Educational attainment' => $choice('education')],
            'Address' => [
                'Home address' => PhilippineAddress::display(\Illuminate\Support\Arr::only($answers, ['street', 'barangay', 'city', 'area', 'region'])),
            ],
            'Contact' => ['Phone number' => $answers['mobile'] ?? $user->mobile, 'Email address' => $user->email],
            'Job preferences' => $jobFields + $locationAndAvailability,
        ];

        $work = ['Skills' => $answers['skills'] ?? null,
            'Work experience' => $answers['experience'] ?? null];
        if ($request->routeIs('jobseeker.resume*')) {
            $disclosures = array_filter(Arr::except($personal, ['Full name', 'Nationality']), 'filled');
            $includePersonal = $request->boolean('personal');
            if (isset($disclosures['Date of birth']) && strtotime($disclosures['Date of birth']) !== false) {
                $disclosures = ['Age' => AccountSetup::age($disclosures['Date of birth'])] + $disclosures;
            }
            $certificateCount = count($answers['certificates'] ?? []);
            $fields = ($answers['resume_fields'] ?? []) + [
                'name' => $personal['Full name'], 'address' => $sections['Address']['Home address'],
                'objective' => $answers['bio'] ?? null, 'attainment' => $choice('education'),
                'technical' => $work['Skills'], 'experience' => $work['Work experience'],
                'phone' => $sections['Contact']['Phone number'], 'email' => $user->email,
            ];
            $resume = [
                'name' => $fields['name'],
                'fields' => $fields,
                'photo' => $this->resumePhoto($user, $request->routeIs('jobseeker.resume.download')),
                'hasPersonal' => (bool) $disclosures,
                'includePersonal' => $includePersonal,
                'sections' => array_filter([
                    'Certificates' => $certificateCount ? Str::plural('Certificate', $certificateCount).' available on request ('.$certificateCount.').' : null,
                    'Employment and availability' => array_filter([
                        'Target role' => $industry ? $industry.': '.$tasks : $choice('preferred_job'),
                        'Employment status' => $choice('employment'),
                    ] + $locationAndAvailability, 'filled'),
                ], 'filled'),
                'personal' => array_filter(['Nationality' => $personal['Nationality']] + ($includePersonal ? $disclosures : []), 'filled'),
            ];
            if ($request->routeIs('jobseeker.resume.download')) {
                $pdf = new Dompdf();
                $pdf->setPaper('letter');
                $pdf->loadHtml(view('jobseeker.resume-pdf', compact('resume'))->render(), 'UTF-8');
                $pdf->render();
                $filename = (Str::slug($resume['name']) ?: 'jobseeker').'-resume.pdf';

                return response($pdf->output(), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="'.$filename.'"',
                    'Cache-Control' => 'private, no-store',
                ]);
            }
        }
        return response()->view('jobseeker.profile', compact('user', 'sections', 'work') + ['resume' => $resume ?? null])
            ->header('Cache-Control', 'no-store');
    }

    public function updateResume(Request $request)
    {
        $user = $this->jobSeeker($request);
        $rules = ['fields' => ['required', 'array:'.implode(',', array_keys(ResumeFields::LABELS))]];
        foreach (ResumeFields::LABELS as $key => $label) {
            $rules['fields.'.$key] = ['sometimes', 'nullable', 'string', 'max:'.ResumeFields::limit($key)];
        }
        $rules['fields.email'][] = 'email';
        $rules['fields.name'][] = 'required';
        $fields = $request->validate($rules)['fields'];
        DB::transaction(function () use ($user, $fields) {
            $owner = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            abort_unless($owner->homeRoute() === 'jobseeker.dashboard', 403);
            $answers = $owner->setup_answers;
            $answers['resume_fields'] = array_replace($answers['resume_fields'] ?? [], $fields);
            $owner->setup_answers = $answers;
            $owner->save();
        });

        return redirect()->route('jobseeker.resume', $request->boolean('personal') ? ['personal' => 1] : [])
            ->with('status', 'Resume saved.');
    }

    private function resumePhoto(User $user, bool $embed): ?string
    {
        $path = PersonalProfilePhoto::path($user);
        $disk = Storage::disk('local');
        if (!$path) {
            return null;
        }
        if (!$embed) {
            return route('jobseeker.media.show', 'photo');
        }
        $mime = $disk->mimeType($path);
        return in_array($mime, ['image/jpeg', 'image/png'], true)
            ? 'data:'.$mime.';base64,'.base64_encode($disk->get($path))
            : null;
    }

    private function jobSeeker(Request $request): User
    {
        $user = $request->user();
        abort_unless($user->homeRoute() === 'jobseeker.dashboard', 403);

        return $user;
    }
}
