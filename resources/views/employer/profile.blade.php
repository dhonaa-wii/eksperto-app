@extends('jobseeker.layout')

@section('title', 'Employer profile')

@section('content')
    @php
        $entity = ucfirst($organization ?? 'employer');
        $name = $organization ? ($answers[$organization.'_name'] ?? $entity) : $user->name;
        $photos = $answers['employer_media'] ?? [];
        $photoLabels = ['portrait' => 'Employer photo'];
        if ($organization) {
            $photoLabels += ['logo' => $entity.' logo', 'cover' => $entity.' cover photo'];
        }
        $badge = $organization ? 'Verified '.$organization : 'Verified employer';
        $link = $answers['organization_link'] ?? null;
        $documentLabels = ['business_permit' => 'Business permit', 'authorization_proof' => 'Representative authorization',
            'sec_dti' => 'SEC or DTI registration', 'bir' => 'BIR registration', 'id_photo' => 'Employer identity'];
    @endphp
    <div class="seeker-profile profile-view">
        <aside>
            <h1 class="font-headline-lg text-headline-md text-primary"><span class="material-symbols-outlined" aria-hidden="true">account_circle</span>Employer profile</h1>
            <nav class="profile-links" aria-label="Employer profile sections">
                @foreach (['overview' => 'Overview', 'verification' => 'Verification'] as $key => $label)
                    <a href="{{ route('employer.profile', ['tab' => $key]) }}" @if ($tab === $key) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
        </aside>
        <div class="profile-content">
            @error('photo') <p role="alert" class="text-error">{{ $message }}</p> @enderror
            @if (!empty($answers['name_review_rejection']))
                <p class="employer-profile-card employer-profile-body">PESO declined your name change. {{ $answers['name_review_rejection'] }}</p>
            @endif
            @if ($tab === 'overview')
                <article class="employer-profile-card">
                    @if ($organization)
                        <div class="employer-cover">
                            @include('employer.photo-pencil', ['kind' => 'cover', 'label' => $photoLabels['cover']])
                            @if (isset($photos['cover']))
                                <img src="{{ route('employer.photos.show', 'cover') }}" alt="{{ $entity }} cover photo">
                            @endif
                        </div>
                    @endif
                    <div class="employer-profile-body">
                        @if ($organization)
                            <div class="employer-logo">
                                @include('employer.photo-pencil', ['kind' => 'logo', 'label' => $photoLabels['logo']])
                                @if (isset($photos['logo']))
                                    <img src="{{ route('employer.photos.show', 'logo') }}" alt="{{ $entity }} logo">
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
                                @include('employer.photo-pencil', ['kind' => 'portrait', 'label' => $photoLabels['portrait']])
                                @if ($user->account_type === 'personal' ? \App\Support\PersonalProfilePhoto::path($user) : isset($photos['portrait']))
                                    <img src="{{ route('employer.photos.show', 'portrait') }}" alt="Employer photo">
                                @else
                                    <span class="material-symbols-outlined" aria-hidden="true">person</span>
                                @endif
                            </div>
                            <div>
                                <p class="text-label-lg text-on-surface-variant">{{ in_array($organization, ['company', 'institution'], true) ? $entity.' representative' : 'Employer name' }}</p>
                                <h2 class="font-headline-sm text-headline-sm text-primary">{{ $user->employerNames()[$user->account_type === 'personal' ? 'name' : 'representative_name'] }}</h2>
                                @includeWhen(!$organization && $status === 'verified', 'employer.verification-link')
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <x-edit-profile-link :href="route('employer.profile.edit')" />
                        </div>
                        <div class="profile-details">
                            <dl>
                                @if ($organization || $industry)
                                    <div><dt>{{ $entity }} industry</dt><dd>{{ $industry ?? 'Not provided' }}</dd></div>
                                @endif
                                <div><dt>{{ $entity }} address</dt><dd>{{ $address ?: 'Not provided' }}</dd></div>
                                <div><dt>Contact number</dt><dd>{{ $answers['mobile'] ?? $user->mobile ?? 'Not provided' }}</dd></div>
                                <div><dt>Email address</dt><dd>{{ $user->email }}</dd></div>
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
                        </div>
                    </div>
                </article>
            @else
                <section class="employer-profile-card employer-profile-body">
                    <h2 class="font-headline-sm text-headline-sm text-primary"><span class="material-symbols-outlined" aria-hidden="true">fact_check</span>Verification</h2>
                    @if ($status === 'verified')
                        <p class="employer-badge"><span class="material-symbols-outlined" aria-hidden="true">verified</span>{{ $badge }}</p>
                    @else
                        <p class="mt-3">Verification has not been recorded.</p>
                    @endif
                    @if ($organization)
                        <ul class="mt-4 divide-y divide-outline-variant">
                            @foreach ($user->reviewDocuments() as $document)
                                <li class="flex flex-wrap items-center justify-between gap-2 py-3">
                                    <span>{{ $documentLabels[$document] }}</span>
                                    <span class="text-label-lg">{{ empty($answers[$document]) ? 'Not on file' : ($status === 'verified' ? 'Verified' : 'Submitted') }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            @endif
        </div>
    </div>
@endsection
