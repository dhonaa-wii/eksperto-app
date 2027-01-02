<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\File\File;

class EmployerApplication
{
    private const DOCUMENT_LABELS = [
        'authorization_proof' => 'Representative authorization', 'business_permit' => 'Business permit',
        'sec_dti' => 'SEC or DTI registration', 'bir' => 'BIR registration', 'id_photo' => 'Photo holding valid ID',
    ];

    private const EVENTS = [
        'submitted' => 'Application submitted', 'returned' => 'Changes requested', 'resubmitted' => 'Changes submitted',
        'verified' => 'Application verified', 'rejected' => 'Application rejected',
    ];

    /** Reasons that say a detail and a document disagree, with the part the applicant may then correct. */
    private const MISMATCHES = ['person_name' => 'contact', 'organization_name' => 'organization', 'address' => 'address'];

    /** Every part of an application, keyed by the name used in the saved review. Administrators check only the documents. */
    public static function parts(User $user): array
    {
        $organization = $user->employerOrganization();
        $answers = $user->setup_answers ?? [];
        $names = $user->employerNames();
        $personal = $user->account_type === 'personal';
        $person = $personal ? 'name' : 'representative_name';
        $industry = Industries::label($answers['industry'] ?? null);
        $parts = [];
        if ($organization) {
            $parts['organization'] = ['label' => ucfirst($organization).' details',
                'fields' => [$organization.'_name', 'industry', 'organization_link'],
                'values' => [ucfirst($organization).' name' => $names[$organization.'_name'], 'Industry' => $industry,
                    'Website or social page' => $answers['organization_link'] ?? null]];
        }
        $parts['contact'] = ['label' => $personal ? 'Applicant' : 'Representative',
            'fields' => [$person, 'mobile', ...($organization ? [] : ['industry'])],
            'values' => ['Name' => $names[$person], 'Phone number' => $answers['mobile'] ?? $user->mobile]
                + ($organization ? [] : ['Industry' => $industry]) + ['Email address' => $user->email]
                + ($personal ? ['Business owner' => ucfirst($answers['owns_business'] ?? 'Not recorded')] : [])];
        $parts['address'] = ['label' => 'Address', 'fields' => ['region', 'area', 'city', 'barangay', 'street'],
            'values' => ['Address' => $organization === 'business'
                ? PhilippineAddress::businessDisplay($answers) : PhilippineAddress::display($answers)]];
        foreach ($user->reviewDocuments() as $document) {
            $parts[$document] = ['label' => self::DOCUMENT_LABELS[$document], 'fields' => [$document], 'values' => [],
                'document' => true, 'missing' => empty($answers[$document]),
                'options' => self::reasonOptions($document, $organization, empty($answers[$document]))];
        }
        $items = $user->application_review['items'] ?? [];
        foreach ($parts as $key => $part) {
            $parts[$key] += ['document' => false, 'missing' => false,
                'status' => $items[$key]['status'] ?? null, 'note' => $items[$key]['note'] ?? null,
                'reasons' => $items[$key]['reasons'] ?? []];
        }

        return $parts;
    }

    /** The cards shown to administrators and applicants, in the same order for both. */
    public static function cards(array $parts): array
    {
        $organization = isset($parts['organization']);
        $person = isset($parts['authorization_proof']) ? 'authorization_proof' : 'id_photo';
        $documents = array_values(array_diff(array_keys(array_filter($parts, fn ($part) => $part['document'])), [$person]));
        $cards = [
            ['title' => $organization ? $parts['organization']['label'] : 'Applicant details', 'icon' => 'badge',
                'details' => [$organization ? 'organization' : 'contact', 'address'], 'documents' => []],
            ['title' => $organization ? $parts['contact']['label'].' details' : 'Applicant document', 'icon' => $organization ? 'person' : 'id_card',
                'details' => $organization ? ['contact'] : [], 'documents' => [$person]],
        ];
        if ($documents) {
            $cards[] = ['title' => $person === 'authorization_proof' ? 'Company documents' : 'Business documents', 'icon' => 'folder_open',
                'details' => [], 'documents' => $documents];
        }

        return $cards;
    }

    public static function documentResponse(User $user, string $document)
    {
        abort_unless(in_array($document, $user->reviewDocuments(), true), 404);
        $path = $user->setup_answers[$document] ?? '';
        abort_unless(dirname($path) === $user->account_type.'-verification/'.$user->id && Storage::disk('local')->exists($path), 404);

        $file = new File(Storage::disk('local')->path($path));
        $mime = $file->getMimeType();
        abort_unless(in_array($mime, ['application/pdf', 'image/jpeg', 'image/png'], true), 404);

        return response()->file($file, [
            'Content-Type' => $mime, 'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff', 'X-Frame-Options' => 'SAMEORIGIN',
        ])->setContentDisposition('inline', $document.'.'.$file->getExtension());
    }

    private static function reasonOptions(string $document, ?string $organization, bool $missing): array
    {
        if ($missing) {
            return ['missing' => 'No document was uploaded'];
        }
        $entity = ucfirst((string) $organization);
        $specific = match ($document) {
            'authorization_proof' => ['person_name' => 'Representative name does not match the uploaded document',
                'organization_name' => "$entity name does not match the uploaded document",
                'unsigned' => 'The document is not signed'],
            'id_photo' => ['person_name' => 'Applicant name does not match the ID',
                'not_visible' => 'The face or ID is not clearly visible', 'expired' => 'The ID is expired'],
            default => ['organization_name' => "$entity name does not match the uploaded document",
                'address' => 'Address does not match the uploaded document']
                + ($document === 'business_permit' ? ['expired' => 'The document is expired'] : []),
        };

        return $specific + ['unreadable' => 'The document is blurred or unreadable', 'incomplete' => 'The document is incomplete',
            'wrong_document' => 'This is not the required document', 'fraudulent' => 'The document appears fake or altered'];
    }

    /** Builds the saved review from the checked documents. A mismatch also opens the detail it names. */
    public static function review(array $parts, array $checks): array
    {
        $items = [];
        $opened = [];
        foreach ($parts as $key => $part) {
            $status = $part['document'] ? ($checks[$key]['status'] ?? null) : null;
            if ($status === 'ok') {
                $items[$key] = ['status' => 'ok', 'note' => null];
            } elseif ($status === 'problem') {
                $codes = $checks[$key]['reasons'];
                $labels = array_intersect_key($part['options'], array_flip($codes));
                foreach (array_intersect_key(self::MISMATCHES, $labels) as $code => $detail) {
                    $opened[$detail][] = $part['label'].': '.$labels[$code];
                }
                if (in_array('other', $codes, true)) {
                    $labels['other'] = $checks[$key]['other'];
                }
                $items[$key] = ['status' => 'problem', 'note' => implode("\n", $labels), 'reasons' => array_keys($labels)];
            }
        }
        $complete = count($items) === count(array_filter(array_column($parts, 'document')));
        foreach ($parts as $key => $part) {
            if (isset($opened[$key])) {
                $items[$key] = ['status' => 'problem', 'note' => implode("\n", $opened[$key])];
            } elseif (!$part['document'] && $complete) {
                $items[$key] = ['status' => 'ok', 'note' => null];
            }
        }

        return $items;
    }

    public static function rejectionReason(array $parts, array $items): string
    {
        $lines = [];
        foreach ($parts as $key => $part) {
            if ($part['document'] && ($items[$key]['status'] ?? null) === 'problem') {
                $lines[] = $part['label'].': '.str_replace("\n", '; ', $items[$key]['note']);
            }
        }

        return implode("\n", $lines);
    }

    /** A document can stay when its only problems are details that the applicant can correct instead. */
    public static function canKeepDocument(array $part): bool
    {
        return $part['document'] && $part['reasons'] && !array_diff($part['reasons'], array_keys(self::MISMATCHES));
    }

    public static function mismatchCorrected(array $part, array $before, array $after): bool
    {
        foreach ($part['reasons'] as $reason) {
            if (!self::detailChanged(self::MISMATCHES[$reason], $before, $after)) {
                return false;
            }
        }

        return true;
    }

    /** A document was checked against certain details, so it needs another check when one of them changes. */
    public static function needsRecheck(array $document, array $before, array $after): bool
    {
        foreach (array_intersect_key(self::MISMATCHES, $document['options']) as $detail) {
            if (self::detailChanged($detail, $before, $after)) {
                return true;
            }
        }

        return false;
    }

    private static function detailChanged(string $detail, array $before, array $after): bool
    {
        // The first value of each detail part is the name or address compared with the documents.
        return reset($before[$detail]['values']) !== reset($after[$detail]['values']);
    }

    public static function record(User $user, string $event, array $items, ?int $reviewer = null): void
    {
        $review = $user->application_review ?? [];
        $review['items'] = $items;
        $review['revision'] = self::revision($user) + 1;
        $review['history'][] = array_filter(['event' => $event, 'at' => now()->toIso8601String(), 'by' => $reviewer]);
        $user->application_review = $review;
    }

    /** Changes with every decision and resubmission, so a page opened earlier cannot decide on newer details. */
    public static function revision(User $user): int
    {
        return $user->application_review['revision'] ?? 0;
    }

    public static function timeline(User $user): array
    {
        $submitted = $user->applicationSubmittedAt();
        $history = [...($submitted ? [['event' => 'submitted', 'at' => $submitted]] : []),
            ...($user->application_review['history'] ?? [])];

        return array_map(fn (array $entry) => [
            'label' => self::EVENTS[$entry['event']], 'reviewer' => $entry['by'] ?? null,
            'date' => Carbon::parse($entry['at'])->timezone('Asia/Manila')->format('M j, Y · g:i A'),
        ], $history);
    }
}
