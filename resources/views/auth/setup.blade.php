@php
    $questionIcons = [
        'account_type' => 'manage_accounts', 'mode' => 'swap_horiz', 'name' => 'person',
        'mobile' => 'call', 'region' => 'public', 'area' => 'map', 'city' => 'location_city',
        'barangay' => 'holiday_village', 'street' => 'signpost', 'working_age' => 'verified',
        'sex' => 'person', 'dob' => 'calendar_month',
        'nationality' => 'public', 'education' => 'school', 'job_preference' => 'work',
        'work_location' => 'location_on', 'availability' => 'schedule', 'skills' => 'handyman',
        'experience' => 'business_center', 'certificates' => 'upload_file',
        'employment' => 'work', 'disability' => 'accessible', 'categories' => 'accessible_forward',
        'cause' => 'medical_services',
    ];
    $optionIcons = [
        'personal' => 'person', 'company' => 'corporate_fare', 'institution' => 'account_balance',
        'job_seeker' => 'work', 'employer' => 'business_center', 'female' => 'woman',
        'male' => 'man', 'undisclosed' => 'visibility_off', 'single' => 'person',
        'married' => 'favorite', 'widowed' => 'person', 'separated' => 'person',
        'cohabiting' => 'home', 'employed' => 'work', 'unemployed' => 'search',
        'self_employed' => 'storefront', 'yes' => 'check_circle', 'no' => 'cancel',
        'hearing' => 'hearing', 'intellectual' => 'psychology', 'learning' => 'school',
        'mental' => 'psychology_alt', 'physical' => 'accessible', 'psychosocial' => 'mood',
        'speech' => 'record_voice_over', 'visual' => 'visibility', 'cancer' => 'health_and_safety',
        'rare_disease' => 'biotech', 'congenital' => 'child_care', 'acquired' => 'medical_services',
        'unknown' => 'help', 'region' => 'public', 'area' => 'map', 'city' => 'location_city',
        'barangay' => 'holiday_village',
    ];
    $stepHints = [
        'work_schedule' => 'Select all schedules you can work.',
        'organization_link' => 'Optional. Enter a full website or social page URL.',
        'company_name' => 'Enter the name shown on your business registration. PESO will use your details and documents to verify your company.',
        'institution_name' => 'Enter the institution name shown on the representative’s authorization.',
        'representative_name' => 'Enter the full name shown on the proof of authorization.',
        'name' => 'Use the name you would like to appear on your account.',
        'mobile' => 'You can include your country code.',
        'region' => 'Choose your region to find the right address options.',
        'area' => 'Select the province or independent city for this address.',
        'city' => 'Select your city or municipality.',
        'barangay' => 'Select your barangay.',
        'street' => 'You can leave this blank and add it later.',
        'dob' => 'Your age is calculated from this date of birth.',
        'skills' => 'Optional. List the skills you use at work or have learned through training.',
        'experience' => 'Optional. You can include paid work, volunteer work, or an apprenticeship.',
        'certificates' => 'Optional. Add up to five PDF, JPG, or PNG files, up to 5 MB each.',
        'categories' => 'Select all that apply.',
    ];
    if ($step === 'industry' && $optionalIndustry) {
        $stepHints['industry'] = 'Optional. You can leave this blank.';
    }
    $document = in_array($step, \App\Support\AccountSetup::DOCUMENTS, true);
    if ($document) {
        $stepHints[$step] = $value ? 'Document saved. Continue with this file or choose a replacement.' : 'Choose a PDF, JPG, or PNG file up to 5 MB.';
    }
    if ($step === 'id_photo') {
        $stepHints[$step] = $value ? 'Photo saved. Continue or choose a replacement.' : 'Choose a clear JPG or PNG up to 5 MB showing your face and valid ID.';
    }
    $field = \App\Support\PhilippineAddress::BUSINESS_FIELDS[$step] ?? $step;
    $questionIcon = $document ? 'upload_file' : ($questionIcons[$field] ?? 'corporate_fare');
@endphp
<x-setup-layout :title="$title ?? 'Account setup'" :$sections :$activeSection :$sectionProgress :$questionIcon :$label :$number>
    @if (isset($stepHints[$field]))
        <p id="setup-hint" class="setup-hint">{{ $stepHints[$field] }}</p>
    @endif
    @if ($errors->any())
        <ul class="setup-errors" role="alert">
            @foreach ($errors->all() as $error)
                <li><span class="material-symbols-outlined" aria-hidden="true">error</span>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <form id="setup-answer" class="setup-form" method="post" @if ($document || $step === 'certificates') enctype="multipart/form-data" @endif action="{{ $formAction ?? route('account.setup.store') }}">
        @csrf
        <input type="hidden" name="step" value="{{ $step }}">
        @if (in_array($step, ['categories', 'owns_business', 'account_type', 'mode', 'sex', 'employment', 'disability', 'cause', 'work_location', 'availability', 'work_schedule'], true))
            @php($multiple = in_array($step, ['categories', 'work_schedule'], true))
            <fieldset aria-labelledby="setup-question" @class(['setup-choices', 'is-multiple' => $multiple])>
                <legend class="sr-only">{{ $label }}</legend>
                @foreach ($options as $key => $text)
                    <label @class(['setup-choice', 'is-account-option' => in_array($step, ['account_type', 'mode'], true)])>
                        <span class="setup-choice-icon material-symbols-outlined" aria-hidden="true">{{ $optionIcons[$key] ?? 'radio_button_checked' }}</span>
                        <span class="setup-choice-label">{{ $text }}</span>
                        <input
                            type="{{ $multiple ? 'checkbox' : 'radio' }}"
                            name="{{ $multiple ? $step.'[]' : $step }}"
                            value="{{ $key }}"
                            @if ($multiple)
                                @checked(in_array($key, (array) old($step, $value), true))
                            @else
                                required @checked(old($step, $value) === $key)
                            @endif
                        >
                    </label>
                @endforeach
            </fieldset>
        @elseif ($step === 'job_preference')
            <x-job-preference :value="$value" input-class="setup-field" />
        @elseif ($step === 'working_age')
            <label class="setup-confirmation">
                <span class="setup-choice-icon material-symbols-outlined" aria-hidden="true">verified</span>
                <span class="setup-choice-label">{{ $options['yes'] }}</span>
                <input type="checkbox" name="working_age" value="yes" required @checked(old('working_age', $value) === 'yes')>
            </label>
        @elseif ($step === 'experience')
            <x-work-experience :value="old($step, $value)" input-class="setup-field" />
        @elseif ($step === 'skills')
            <textarea class="setup-field py-3" name="{{ $step }}" rows="4" maxlength="2000"
                aria-labelledby="setup-question" aria-describedby="setup-hint">{{ old($step, $value) }}</textarea>
        @elseif ($step === 'certificates')
            <div id="certificate-files" class="grid min-w-0 gap-2">
                <input class="setup-field min-w-0" type="file" name="certificates[]" multiple
                    aria-label="Certificate files" aria-describedby="setup-hint" accept=".pdf,.jpg,.jpeg,.png">
            </div>
            <button id="add-certificate" type="button" class="auth-link min-h-11" hidden>Add another certificate</button>
            <script>
                const files = document.getElementById('certificate-files');
                const add = document.getElementById('add-certificate');
                add.hidden = false;
                add.addEventListener('click', () => {
                    const input = files.firstElementChild.cloneNode();
                    input.value = '';
                    input.setAttribute('aria-label', 'Additional certificate files');
                    files.append(input);
                    input.focus();
                    add.hidden = files.children.length >= 5;
                });
            </script>
        @elseif ($document)
            <input class="setup-field" type="file" name="{{ $step }}" aria-labelledby="setup-question"
                aria-describedby="setup-hint" accept="{{ $step === 'id_photo' ? '.jpg,.jpeg,.png' : '.pdf,.jpg,.jpeg,.png' }}" @required(!$value)>
        @elseif ($options)
            <div class="setup-input-wrap">
                <span class="setup-input-icon material-symbols-outlined" aria-hidden="true">{{ $questionIcon }}</span>
                <select
                    id="setup-field" name="{{ $step }}" aria-labelledby="setup-question"
                    @if (isset($stepHints[$field])) aria-describedby="setup-hint" @endif
                    class="setup-field setup-select" @required($step !== 'industry' || !$optionalIndustry)
                >
                    <option value="">Choose from the list</option>
                    @foreach ($options as $key => $text)
                        <option value="{{ $key }}" @selected((string) old($step, $value) === (string) $key)>{{ $text }}</option>
                    @endforeach
                </select>
                <span class="setup-select-arrow material-symbols-outlined" aria-hidden="true">expand_more</span>
            </div>
        @else
            <div class="setup-input-wrap">
                <span class="setup-input-icon material-symbols-outlined" aria-hidden="true">{{ $questionIcon }}</span>
                <input
                    id="setup-field" class="setup-field" aria-labelledby="setup-question"
                    @if (isset($stepHints[$field])) aria-describedby="setup-hint" @endif
                    name="{{ $step }}" value="{{ is_scalar(old($step, $value)) ? old($step, $value) : '' }}"
                    type="{{ match($field) { 'organization_link' => 'url', 'mobile' => 'tel', 'dob' => 'date', default => 'text' } }}"
                    autocomplete="{{ match($step) { 'name', 'representative_name' => 'name', 'mobile' => 'tel', 'street' => 'street-address', 'dob' => 'bday', 'company_name', 'institution_name' => 'organization', default => 'off' } }}"
                    @if ($step === 'dob') max="{{ now('Asia/Manila')->toDateString() }}" @else maxlength="{{ match($step) { 'organization_link' => 2048, 'mobile' => 24, 'nationality' => 100, default => 255 } }}" @endif
                    @if ($field === 'street') placeholder="Street, sitio, or purok (optional)" @elseif ($step !== 'organization_link') required @endif
                >
            </div>
        @endif
    </form>
    @if ($age !== null && $step === 'working_age')
        <p class="setup-age-note"><span class="material-symbols-outlined" aria-hidden="true">event</span> Age {{ $age }} · {{ $age >= 60 ? 'Senior age group (60+)' : 'Under 60' }}</p>
    @endif
    @if ($returnsToEmployer ?? false)
        <form id="mode-switch-form" method="post" action="{{ route('account.setup.return-employer') }}">@csrf</form>
        <x-mode-switch-loading destination="Employer" />
    @endif
    <x-slot:navigation>
        @if ($returnsToEmployer ?? false)<div class="setup-navigation-start">@endif
        @if (isset($formAction))
            <a class="setup-back" href="{{ route('jobseeker.dashboard') }}">Back to Job Seeker</a>
        @elseif ($previous)
            <a class="setup-back" href="{{ route('account.setup', ['step' => $previous]) }}">
                <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span> Back
            </a>
        @else
            <button class="setup-back" disabled><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span> Back</button>
        @endif
        @if ($returnsToEmployer ?? false)
            <button class="setup-back" type="submit" form="mode-switch-form">
                <span class="material-symbols-outlined" aria-hidden="true">swap_horiz</span> Back to Employer
            </button>
        </div>
        @endif
        <button class="setup-next" type="submit" form="setup-answer">
            {{ $submitsVerification ? 'Submit for PESO verification' : ($last ? 'Finish setup' : 'Next') }}
            <span class="material-symbols-outlined" aria-hidden="true">{{ $last ? 'check' : 'arrow_forward' }}</span>
        </button>
    </x-slot:navigation>
</x-setup-layout>
