@extends(auth()->user()->is_admin ? 'admin.dashboard' : 'jobseeker.layout', ['user' => auth()->user()])

@section('title', $isOwner ? 'Employer profile' : $employer->employerDisplayName())

@section('content')
    @php
        $entity = ucfirst($organization ?? 'employer');
        $name = $organization ? ($answers[$organization.'_name'] ?? $entity) : $employer->name;
        $photos = $answers['employer_media'] ?? [];
        $photoLabels = ['portrait' => 'Employer photo'];
        if ($organization) {
            $photoLabels += ['logo' => $entity.' logo', 'cover' => $entity.' cover photo'];
        }
        $photoUrl = fn (string $kind) => $isOwner ? route('employer.photos.show', $kind) : route('employers.photo', [$employer, $kind]);
        $badge = $organization ? 'Verified '.$organization : 'Verified employer';
        $link = $answers['organization_link'] ?? null;
        $documentLabels = ['business_permit' => 'Business permit', 'authorization_proof' => 'Representative authorization',
            'sec_dti' => 'SEC or DTI registration', 'bir' => 'BIR registration', 'id_photo' => 'Employer identity'];
    @endphp
    <div class="seeker-profile profile-view employer-page">
        <h1 class="sr-only">Employer profile</h1>
        <div class="profile-content">
            @error('photo') <p role="alert" class="text-error">{{ $message }}</p> @enderror
            @if ($isOwner && !empty($answers['name_review_rejection']))
                <p class="employer-profile-card employer-profile-body">PESO declined your name change. {{ $answers['name_review_rejection'] }}</p>
            @endif
            <article class="employer-profile-card">
                @if ($organization)
                    <div class="employer-cover">
                        @includeWhen($isOwner, 'employer.photo-pencil', ['kind' => 'cover', 'label' => $photoLabels['cover']])
                        @if (isset($photos['cover']))
                            <img src="{{ $photoUrl('cover') }}" alt="{{ $entity }} cover photo">
                        @endif
                    </div>
                @endif
                <div class="employer-profile-body">
                    @if ($organization)
                        <div class="employer-logo">
                            @includeWhen($isOwner, 'employer.photo-pencil', ['kind' => 'logo', 'label' => $photoLabels['logo']])
                            @if (isset($photos['logo']))
                                <img src="{{ $photoUrl('logo') }}" alt="{{ $entity }} logo">
                            @else
                                <span class="material-symbols-outlined" aria-hidden="true">{{ $organization === 'institution' ? 'account_balance' : 'storefront' }}</span>
                            @endif
                        </div>
                        <p class="text-label-lg text-on-surface-variant">{{ $entity }} name</p>
                        <h2 class="font-headline-sm text-headline-sm text-primary">{{ $name }}</h2>
                        @includeWhen($status === 'verified', 'employer.verification-link')
                    @endif
                    <div @class(['employer-identity', 'mt-4' => $organization, 'flex-col text-center' => !$organization])>
                        <div class="employer-portrait">
                            @includeWhen($isOwner, 'employer.photo-pencil', ['kind' => 'portrait', 'label' => $photoLabels['portrait']])
                            @if ($employer->account_type === 'personal' ? \App\Support\PersonalProfilePhoto::path($employer) : isset($photos['portrait']))
                                <img src="{{ $photoUrl('portrait') }}" alt="Employer photo">
                            @else
                                <span class="material-symbols-outlined" aria-hidden="true">person</span>
                            @endif
                        </div>
                        <div>
                            <p class="text-label-lg text-on-surface-variant">{{ in_array($organization, ['company', 'institution'], true) ? $entity.' representative' : 'Employer name' }}</p>
                            <h2 class="font-headline-sm text-headline-sm text-primary">{{ $employer->employerNames()[$employer->account_type === 'personal' ? 'name' : 'representative_name'] }}</h2>
                            @includeWhen(!$organization && $status === 'verified', 'employer.verification-link')
                        </div>
                    </div>
                    @if ($isOwner)
                        <div class="flex justify-end">
                            <x-edit-profile-link :href="route('employer.profile.edit')" />
                        </div>
                    @endif
                </div>
            </article>
            <section class="profile-details" aria-labelledby="details-heading">
                <h2 id="details-heading" class="font-headline-sm text-headline-sm text-primary"><span class="material-symbols-outlined" aria-hidden="true">badge</span>{{ $entity }} details</h2>
                <dl>
                    @if ($organization || $industry)
                        <div><dt>{{ $entity }} industry</dt><dd>{{ $industry ?? 'Not provided' }}</dd></div>
                    @endif
                    <div><dt>{{ $entity }} address</dt><dd>{{ $address ?: 'Not provided' }}</dd></div>
                    <div><dt>Contact number</dt><dd>{{ $answers['mobile'] ?? $employer->mobile ?? 'Not provided' }}</dd></div>
                    <div><dt>Email address</dt><dd>{{ $employer->email }}</dd></div>
                    @if ($organization)
                        <div><dt>{{ $entity }} link</dt><dd>
                            @if (is_string($link) && filter_var($link, FILTER_VALIDATE_URL) && in_array(parse_url($link, PHP_URL_SCHEME), ['http', 'https'], true))
                                <a class="auth-link" href="{{ $link }}" rel="noopener noreferrer">{{ $link }}</a>
                            @else
                                Not provided
                            @endif
                        </dd></div>
                    @endif
                </dl>
            </section>
            <section id="verification" aria-labelledby="verification-heading">
                <h2 id="verification-heading" class="font-headline-sm text-headline-sm text-primary"><span class="material-symbols-outlined" aria-hidden="true">fact_check</span>Verification</h2>
                @if ($status !== 'verified')
                    <p class="mt-3">{{ $status === 'pending' ? 'Under review.' : 'Verification has not been recorded.' }}</p>
                @endif
                <ul class="mt-4 divide-y divide-outline-variant">
                    @foreach ($employer->reviewDocuments() as $document)
                        <li class="flex flex-wrap items-center justify-between gap-2 py-3">
                            <span>{{ $documentLabels[$document] }}</span>
                            @if (!empty($answers[$document]) && $status === 'verified')
                                <span class="employer-badge"><span class="material-symbols-outlined" aria-hidden="true">verified</span>Verified</span>
                            @else
                                <span class="text-label-lg">{{ empty($answers[$document]) ? 'Not on file' : 'Submitted' }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>
        @include('employer.profile-jobs')
    </div>
@endsection
