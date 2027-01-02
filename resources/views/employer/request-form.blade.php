@extends('jobseeker.layout', ['user' => auth()->user()])
@php
    $canDraft = !$post->exists || $post->status === \App\Enums\RequestStatus::Draft;
    $expired = $post->exists && $post->isExpired();
    $heading = !$post->exists ? 'Post a job' : ($canDraft ? 'Edit draft' : 'Edit job');
@endphp
@section('title', $heading)

@section('content')
@php
    use App\Enums\DurationUnit;
    use App\Enums\ExperienceLevel;
    use App\Enums\MaterialsProvider;
    use App\Enums\PayType;
    use App\Http\Requests\ServiceRequestRequest;
    use App\Models\Task;
    $steps = [
        'job' => ['The job', 'work', 'What job are you posting?', ['title', 'industry_id', 'tasks', 'other_task']],
        'details' => ['Details and skills', 'notes', 'Tell workers about the job', ['description', 'skills', 'experience_level', 'image', 'remove_image']],
        'place' => ['Place and schedule', 'location_on', 'Where and when is the work?', ['work_setup', 'region_code', 'area_code', 'city_code', 'barangay_code', 'street', 'latitude', 'longitude', 'start_date', 'start_time', 'duration_value', 'duration_unit']],
        'pay' => ['Workers and pay', 'payments', 'How many workers, and what is the pay?', ['workers_needed', 'pay_type', 'price', 'materials', 'provides_meals', 'provides_transport']],
        'review' => ['Review', 'fact_check', 'Review your job post', []],
    ];
    $invalid = fn (array $fields) => collect($fields)->contains(fn ($field) => $errors->has($field) || $errors->has($field.'.*'));
    $industryId = (string) old('industry_id', $post->industry_id);
    $taskIds = array_map('strval', (array) old('tasks', $post->exists ? $post->jobTasks->pluck('id')->all() : []));
    $skills = (array) old('skills', $post->exists ? $post->skills->pluck('name')->all() : []);
    $checked = fn (string $field, $value, $default = null) => (string) old($field, $value ?? $default);
    $workSetup = $checked('work_setup', $post->work_setup?->value, 'onsite');
    $payType = $checked('pay_type', $post->pay_type?->value, 'fixed');
    $experience = $checked('experience_level', $post->experience_level?->value);
    $materials = $checked('materials', $post->materials?->value);
    $unit = $checked('duration_unit', $post->duration_unit?->value, 'hours');
    $address = ['region_code' => 'region', 'area_code' => 'area', 'city_code' => 'city', 'barangay_code' => 'barangay'];
    $addressLabels = ['region_code' => ['Region', 'public'], 'area_code' => ['Province or independent city', 'map'],
        'city_code' => ['City or municipality', 'location_city'], 'barangay_code' => ['Barangay', 'holiday_village']];
    $fieldError = fn (string $field) => $errors->has($field) || $errors->has($field.'.*') ? 'true' : 'false';
@endphp
<div class="request-shell request-flow">
    @if ($post->exists && $canDraft)
        <a class="request-back" href="{{ route('employer.requests.drafts') }}"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>Drafts</a>
    @else
        <a class="request-back" href="{{ route('employer.requests.index') }}"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>Posted jobs</a>
    @endif
    <h1 class="request-title">{{ $heading }}</h1>
    <form id="request-form" class="request-form" method="post" enctype="multipart/form-data" data-update-message="{{ $canDraft ? 'Publishing…' : 'Saving…' }}" data-update-icon="{{ $canDraft ? 'publish' : 'save' }}"
          data-address-url="{{ route('employer.requests.address') }}" data-user="{{ auth()->id() }}"
          action="{{ $post->exists ? route('employer.requests.update', $post) : route('employer.requests.store') }}">
        @csrf
        @if ($post->exists) @method('PATCH') @endif
        @if ($errors->any())
            <ul class="setup-errors" role="alert">
                @foreach ($errors->all() as $message)
                    <li><span class="material-symbols-outlined" aria-hidden="true">error</span>{{ $message }}</li>
                @endforeach
            </ul>
        @endif
        @foreach ($steps as $key => [$label, $icon, $question, $fields])
            <section class="request-step" data-step="{{ $key }}" data-label="{{ $label }}" @if ($invalid($fields)) data-invalid @endif @if ($expired && $key === 'place') data-start @endif aria-labelledby="step-{{ $key }}">
                <div class="setup-question-topline">
                    <span class="setup-question-icon material-symbols-outlined" aria-hidden="true">{{ $icon }}</span>
                    <div>
                        <p class="setup-question-kicker">Step {{ $loop->iteration }} of {{ count($steps) }}</p>
                        <p class="setup-question-caption">{{ $label }}</p>
                    </div>
                </div>
                <h2 id="step-{{ $key }}" tabindex="-1">{{ $question }}</h2>
                <div class="request-fields">
                @switch($key)
                    @case('job')
                        <div class="request-field">
                            <label class="request-label" for="request-title">Job title</label>
                            <div class="setup-input-wrap">
                                <span class="setup-input-icon material-symbols-outlined" aria-hidden="true">title</span>
                                <input class="setup-field" id="request-title" name="title" required minlength="5" maxlength="100" placeholder="For example, Fix a leaking kitchen sink"
                                       value="{{ old('title', $post->title) }}" aria-invalid="{{ $fieldError('title') }}">
                            </div>
                        </div>
                        <div class="request-field">
                            <label class="request-label" for="request-industry">Industry</label>
                            <div class="setup-input-wrap">
                                <span class="setup-input-icon material-symbols-outlined" aria-hidden="true">domain</span>
                                <select class="setup-field setup-select" id="request-industry" name="industry_id" required aria-invalid="{{ $fieldError('industry_id') }}" @if (!$post->exists && $post->industry_id) aria-describedby="request-industry-hint" @endif>
                                    <option value="">Choose an industry</option>
                                    @foreach ($industries as $industry)
                                        <option value="{{ $industry->id }}" data-template="{{ $industry->description_template }}" @selected($industryId === (string) $industry->id)>{{ $industry->name }}</option>
                                    @endforeach
                                </select>
                                <span class="setup-select-arrow material-symbols-outlined" aria-hidden="true">expand_more</span>
                            </div>
                            @if (!$post->exists && $post->industry_id)
                                <p class="setup-hint" id="request-industry-hint">Filled in from your profile. You can choose a different industry for this job.</p>
                            @endif
                        </div>
                        <div class="request-field">
                            <p class="request-label" id="request-tasks-label">Tasks</p>
                            <p class="setup-hint">Choose tasks that one worker will do. For a different kind of worker, post another job.</p>
                            <p class="request-empty" data-task-empty @if ($industryId) hidden @endif>Choose an industry to see its tasks.</p>
                            @foreach ($industries as $industry)
                                <fieldset class="setup-choices is-multiple request-tasks" data-task-group="{{ $industry->id }}" aria-labelledby="request-tasks-label" @if ($industryId !== (string) $industry->id) hidden @endif>
                                    <legend class="sr-only">{{ $industry->name }} tasks</legend>
                                    @foreach ($industry->tasks as $task)
                                        <label class="setup-choice">
                                            <span class="setup-choice-icon material-symbols-outlined" aria-hidden="true">{{ $task->name === Task::OTHERS ? 'edit_note' : 'handyman' }}</span>
                                            <span class="setup-choice-label" data-choice-label>{{ $task->name }}</span>
                                            <input type="checkbox" name="tasks[]" value="{{ $task->id }}" data-online="{{ $task->can_be_online ? 1 : 0 }}"
                                                   data-template="{{ $task->description_template }}" @if ($task->name === Task::OTHERS) data-others @endif
                                                   @disabled($industryId !== (string) $industry->id) @checked($industryId === (string) $industry->id && in_array((string) $task->id, $taskIds, true))>
                                        </label>
                                    @endforeach
                                </fieldset>
                            @endforeach
                            <p class="setup-errors" data-task-error role="alert" hidden><span class="material-symbols-outlined" aria-hidden="true">error</span>Choose at least one task.</p>
                        </div>
                        <div class="request-field" data-other-task hidden>
                            <label class="request-label" for="request-other-task">Describe the other task</label>
                            <div class="setup-input-wrap">
                                <span class="setup-input-icon material-symbols-outlined" aria-hidden="true">edit_note</span>
                                <input class="setup-field" id="request-other-task" name="other_task" maxlength="100" disabled
                                       value="{{ old('other_task', $post->other_task) }}" aria-invalid="{{ $fieldError('other_task') }}">
                            </div>
                        </div>
                        @break
                    @case('details')
                        <div class="request-field">
                            <label class="request-label" for="request-description">Description (optional)</label>
                            <textarea class="setup-field request-textarea" id="request-description" name="description" maxlength="1000" rows="5"
                                      aria-describedby="request-description-count" aria-invalid="{{ $fieldError('description') }}">{{ old('description', $post->description) }}</textarea>
                            <div class="request-field-foot">
                                <p class="setup-hint" id="request-description-count"><span data-description-count>0</span> / 1,000 characters</p>
                                <button class="request-link" type="button" data-use-suggestion hidden><span class="material-symbols-outlined" aria-hidden="true">auto_fix_high</span>Use suggested text</button>
                            </div>
                        </div>
                        <div class="request-field" data-skills>
                            <label class="request-label" for="request-skill-input">Skills (optional)</label>
                            <ul class="request-chips" data-skill-list aria-label="Chosen skills">
                                @foreach ($skills as $skill)
                                    <li><span>{{ $skill }}</span><input type="hidden" name="skills[]" value="{{ $skill }}"><button type="button" data-remove-skill aria-label="Remove {{ $skill }}"><span class="material-symbols-outlined" aria-hidden="true">close</span></button></li>
                                @endforeach
                            </ul>
                            <div class="request-inline">
                                <div class="setup-input-wrap">
                                    <span class="setup-input-icon material-symbols-outlined" aria-hidden="true">handyman</span>
                                    <input class="setup-field" id="request-skill-input" maxlength="50" placeholder="For example, Pipe fitting" aria-describedby="request-skill-hint" aria-invalid="{{ $fieldError('skills') }}">
                                </div>
                                <button class="request-link" type="button" data-add-skill><span class="material-symbols-outlined" aria-hidden="true">add</span>Add</button>
                            </div>
                            <p class="setup-hint" id="request-skill-hint" data-skill-hint>Add up to 8 skills, 2 to 50 characters each.</p>
                        </div>
                        <fieldset class="request-field">
                            <legend class="request-label">Experience</legend>
                            <div class="setup-choices">
                                @foreach (ExperienceLevel::cases() as $level)
                                    <label class="setup-choice">
                                        <span class="setup-choice-icon material-symbols-outlined" aria-hidden="true">{{ ['none' => 'school', 'some' => 'trending_up', 'experienced' => 'workspace_premium'][$level->value] }}</span>
                                        <span class="setup-choice-label" data-choice-label>{{ $level->label() }}</span>
                                        <input type="radio" name="experience_level" value="{{ $level->value }}" required @checked($experience === $level->value)>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                        <div class="request-field">
                            <label class="request-label" for="request-image">Photo (optional)</label>
                            <div class="request-upload" data-upload @if ($post->image_path) data-current="{{ route('employer.requests.image', $post) }}" @endif>
                                <img class="request-upload-image" data-upload-image alt="" @if ($post->image_path) src="{{ route('employer.requests.image', $post) }}" @else hidden @endif>
                                <span class="request-upload-icon material-symbols-outlined" data-upload-icon aria-hidden="true" @if ($post->image_path) hidden @endif>add_photo_alternate</span>
                                <span class="request-upload-copy">
                                    <strong data-upload-title aria-live="polite">{{ $post->image_path ? 'Current photo' : 'Show workers what the job looks like' }}</strong>
                                    <span class="setup-hint" id="request-image-hint">One JPG, PNG, or WebP image, up to 5 MB.</span>
                                </span>
                                <span class="request-upload-button" aria-hidden="true"><span class="material-symbols-outlined">upload</span><span data-upload-action>{{ $post->image_path ? 'Replace photo' : 'Choose photo' }}</span></span>
                                <span class="request-upload-drag" aria-hidden="true">or drag it here</span>
                                <input type="file" id="request-image" name="image" accept="image/jpeg,image/png,image/webp" aria-describedby="request-image-hint" aria-invalid="{{ $fieldError('image') }}">
                            </div>
                            <p class="setup-errors" data-upload-error role="alert" hidden></p>
                            @if ($canDraft || $post->image_path)
                                <input name="remove_image" type="checkbox" value="1" hidden @checked(old('remove_image'))>
                            @endif
                            <button class="request-link is-danger" type="button" data-upload-remove hidden><span class="material-symbols-outlined" aria-hidden="true">delete</span><span>Remove photo</span></button>
                        </div>
                        @break
                    @case('place')
                        <fieldset class="request-field" data-work-setup>
                            <legend class="request-label">Work setup</legend>
                            <div class="setup-choices is-multiple">
                                @foreach (['onsite' => ['On-site', 'location_on'], 'online' => ['Online', 'language']] as $value => [$text, $setupIcon])
                                    <label class="setup-choice">
                                        <span class="setup-choice-icon material-symbols-outlined" aria-hidden="true">{{ $setupIcon }}</span>
                                        <span class="setup-choice-label" data-choice-label>{{ $text }}</span>
                                        <input type="radio" name="work_setup" value="{{ $value }}" @checked($workSetup === $value)>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                        <div class="request-address" data-address>
                            @foreach ($address as $field => $level)
                                <div class="request-field" @if ($field === 'city_code' && !$addressChoices['city']) hidden @endif>
                                    <label class="request-label" for="request-{{ $level }}">{{ $addressLabels[$field][0] }}</label>
                                    <div class="setup-input-wrap">
                                        <span class="setup-input-icon material-symbols-outlined" aria-hidden="true">{{ $addressLabels[$field][1] }}</span>
                                        <select class="setup-field setup-select" id="request-{{ $level }}" name="{{ $field }}" data-level="{{ $level }}" required
                                                @disabled(!$addressChoices[$level]) aria-invalid="{{ $fieldError($field) }}">
                                            <option value="">Choose from the list</option>
                                            @foreach ($addressChoices[$level] as $code => $name)
                                                <option value="{{ $code }}" @selected((string) old($field, $post->$field) === (string) $code)>{{ $name }}</option>
                                            @endforeach
                                        </select>
                                        <span class="setup-select-arrow material-symbols-outlined" aria-hidden="true">expand_more</span>
                                    </div>
                                </div>
                            @endforeach
                            <div class="request-field is-wide">
                                <label class="request-label" for="request-street">Street and landmark<span data-street-optional @if (!old('latitude', $post->latitude)) hidden @endif> (optional)</span></label>
                                <div class="setup-input-wrap">
                                    <span class="setup-input-icon material-symbols-outlined" aria-hidden="true">signpost</span>
                                    <input class="setup-field" id="request-street" name="street" maxlength="255" @required(!old('latitude', $post->latitude)) placeholder="House number, street, or nearby landmark"
                                           value="{{ old('street', $post->street) }}" aria-invalid="{{ $fieldError('street') }}">
                                </div>
                                <p class="setup-hint">Filled in from your profile. Changes apply only to this job.</p>
                            </div>
                            <p class="setup-errors" data-address-feedback role="status" hidden></p>
                            <div class="request-field is-wide" role="group" aria-labelledby="request-pin-label" data-pin-picker data-boundary-url="{{ route('employer.requests.barangay-boundary') }}" data-address-url="{{ route('employer.requests.pin-address') }}">
                                <p class="request-label" id="request-pin-label">Map pin (optional)</p>
                                <p class="setup-hint">Without a pin, job seekers see the outline of the barangay on a map. With a pin, they see its exact location. Use your current location only when you are at the work location.</p>
                                @foreach (['latitude' => ServiceRequestRequest::LATITUDES, 'longitude' => ServiceRequestRequest::LONGITUDES] as $field => [$min, $max])
                                    {{-- Not type="hidden", so the form keeps the pin when the page reloads. --}}
                                    <input type="number" name="{{ $field }}" min="{{ $min }}" max="{{ $max }}" step="any" autocomplete="off" hidden value="{{ old($field, $post->$field) }}">
                                @endforeach
                                <div class="request-pin-actions">
                                    <button class="request-link" type="button" data-pin-locate><span class="material-symbols-outlined" aria-hidden="true">my_location</span>Use my current location</button>
                                    <button class="request-link is-danger" type="button" data-pin-remove hidden><span class="material-symbols-outlined" aria-hidden="true">delete</span>Remove pin</button>
                                </div>
                                <p class="setup-hint" data-pin-status role="status"></p>
                                <div class="job-map" data-pin-preview hidden>
                                    <div class="job-map-canvas" role="region" aria-label="Map of the work location" data-pin-map></div>
                                    <p class="setup-hint" data-pin-hint></p>
                                </div>
                            </div>
                        </div>
                        @if ($expired)
                            <p class="request-price-note"><span class="material-symbols-outlined" aria-hidden="true">event_busy</span>This job expired on {{ $post->scheduled_at->format('M j, Y · g:i A') }}. Set a new start date and save your changes to show it to job seekers again.</p>
                        @endif
                        <div class="request-pair">
                            <div class="request-field">
                                <label class="request-label" for="request-date">Start date</label>
                                <div class="setup-input-wrap">
                                    <span class="setup-input-icon material-symbols-outlined" aria-hidden="true">calendar_month</span>
                                    <input class="setup-field" type="date" id="request-date" name="start_date" required min="{{ $minDate }}" max="{{ $maxDate }}"
                                           value="{{ old('start_date', $expired ? null : $post->scheduled_at?->format('Y-m-d')) }}" aria-invalid="{{ $fieldError('start_date') }}">
                                </div>
                            </div>
                            <div class="request-field">
                                <label class="request-label" for="request-time">Start time</label>
                                <div class="setup-input-wrap">
                                    <span class="setup-input-icon material-symbols-outlined" aria-hidden="true">schedule</span>
                                    <input class="setup-field" type="time" id="request-time" name="start_time" required
                                           value="{{ old('start_time', $post->scheduled_at?->format('H:i')) }}" aria-invalid="{{ $fieldError('start_time') }}">
                                </div>
                            </div>
                        </div>
                        <p class="setup-hint">Philippine time.</p>
                        <div class="request-pair">
                            <div class="request-field">
                                <label class="request-label" for="request-duration">Duration</label>
                                <div class="setup-input-wrap">
                                    <span class="setup-input-icon material-symbols-outlined" aria-hidden="true">timelapse</span>
                                    <input class="setup-field" type="number" inputmode="numeric" id="request-duration" name="duration_value" required min="1" max="{{ DurationUnit::tryFrom($unit)?->max() ?? 24 }}" step="1"
                                           value="{{ old('duration_value', $post->duration_value) }}" aria-invalid="{{ $fieldError('duration_value') }}">
                                </div>
                            </div>
                            <div class="request-field">
                                <label class="request-label" for="request-duration-unit">Unit</label>
                                <div class="setup-input-wrap">
                                    <span class="setup-input-icon material-symbols-outlined" aria-hidden="true">hourglass_empty</span>
                                    <select class="setup-field setup-select" id="request-duration-unit" name="duration_unit" required aria-invalid="{{ $fieldError('duration_unit') }}">
                                        @foreach (DurationUnit::cases() as $case)
                                            <option value="{{ $case->value }}" data-max="{{ $case->max() }}" @selected($unit === $case->value)>{{ ucfirst($case->value) }}</option>
                                        @endforeach
                                    </select>
                                    <span class="setup-select-arrow material-symbols-outlined" aria-hidden="true">expand_more</span>
                                </div>
                            </div>
                        </div>
                        <p class="setup-hint">1 to 24 hours, or 1 to 30 days.</p>
                        @break
                    @case('pay')
                        <div class="request-field">
                            <label class="request-label" for="request-workers">Workers needed</label>
                            <div class="setup-input-wrap">
                                <span class="setup-input-icon material-symbols-outlined" aria-hidden="true">group</span>
                                <input class="setup-field" type="number" inputmode="numeric" id="request-workers" name="workers_needed" required min="1" max="20" step="1"
                                       value="{{ old('workers_needed', $post->workers_needed ?? 1) }}" aria-invalid="{{ $fieldError('workers_needed') }}">
                            </div>
                            <p class="setup-hint">Up to 20 workers.</p>
                        </div>
                        <fieldset class="request-field">
                            <legend class="request-label">Pay type</legend>
                            <div class="setup-choices">
                                @foreach (PayType::cases() as $case)
                                    <label class="setup-choice">
                                        <span class="setup-choice-icon material-symbols-outlined" aria-hidden="true">{{ ['fixed' => 'sell', 'daily' => 'today', 'hourly' => 'schedule'][$case->value] }}</span>
                                        <span class="setup-choice-label" data-choice-label>{{ $case->label() }}</span>
                                        <input type="radio" name="pay_type" value="{{ $case->value }}" data-unit="{{ $case->unit() }}" required @checked($payType === $case->value)>
                                    </label>
                                @endforeach
                            </div>
                            <p class="setup-hint">Hourly pay needs a duration in hours. Daily pay needs a duration in days.</p>
                        </fieldset>
                        <div class="request-field">
                            <label class="request-label" for="request-price">Pay for each worker (₱) <span class="request-unit" data-pay-unit></span></label>
                            <div class="setup-input-wrap">
                                <span class="setup-input-icon material-symbols-outlined" aria-hidden="true">payments</span>
                                <input class="setup-field" id="request-price" name="price" type="number" inputmode="decimal" min="0.01" max="9999999.99" step="0.01" required placeholder="0.00"
                                       value="{{ old('price', $post->price) }}" aria-invalid="{{ $fieldError('price') }}">
                            </div>
                            <p class="request-price-note"><span class="material-symbols-outlined" aria-hidden="true">lightbulb</span>EKSPERTO recommended price: not yet available</p>
                        </div>
                        <fieldset class="request-field">
                            <legend class="request-label">Tools and materials</legend>
                            <div class="setup-choices">
                                @foreach (MaterialsProvider::cases() as $case)
                                    <label class="setup-choice">
                                        <span class="setup-choice-icon material-symbols-outlined" aria-hidden="true">{{ ['employer' => 'inventory_2', 'worker' => 'home_repair_service', 'none_needed' => 'block'][$case->value] }}</span>
                                        <span class="setup-choice-label" data-choice-label>{{ $case->label() }}</span>
                                        <input type="radio" name="materials" value="{{ $case->value }}" required @checked($materials === $case->value)>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                        <div class="request-field">
                            <p class="request-label">Also provided</p>
                            <div class="setup-choices is-multiple">
                                @foreach (['provides_meals' => ['Meals', 'restaurant'], 'provides_transport' => ['Transportation', 'directions_bus']] as $field => [$text, $perkIcon])
                                    <label class="setup-choice">
                                        <span class="setup-choice-icon material-symbols-outlined" aria-hidden="true">{{ $perkIcon }}</span>
                                        <span class="setup-choice-label" data-choice-label>{{ $text }}</span>
                                        <input type="hidden" name="{{ $field }}" value="0">
                                        <input type="checkbox" name="{{ $field }}" value="1" @checked(old($field, $post->$field))>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div class="request-total">
                            <span class="material-symbols-outlined" aria-hidden="true">calculate</span>
                            <div>
                                <p class="request-label">Estimated total</p>
                                <output form="request-form" data-total aria-live="polite">—</output>
                                <p class="setup-hint" data-total-formula>Pay × workers.</p>
                            </div>
                        </div>
                        @break
                    @case('review')
                        <div class="request-review" data-review></div>
                        <noscript><p class="setup-hint">Check your answers above, then publish.</p></noscript>
                        @break
                @endswitch
                </div>
            </section>
        @endforeach
        <nav class="setup-navigation request-navigation" aria-label="Job post navigation">
            <button class="setup-back" type="button" data-back hidden><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>Back</button>
            <button class="setup-next" type="button" data-next hidden>Next <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></button>
            <button class="setup-next" type="submit" data-submit>{{ $canDraft ? 'Publish' : 'Save changes' }} <span class="material-symbols-outlined" aria-hidden="true">{{ $canDraft ? 'publish' : 'save' }}</span></button>
            @if ($canDraft)
                {{-- After Publish so Enter keeps using Publish as the default button; CSS shows it beside Back. formnovalidate: a draft may be incomplete. --}}
                <button class="setup-back" type="submit" name="action" value="draft" formnovalidate data-save-draft><span class="material-symbols-outlined" aria-hidden="true">draft</span>Save as draft</button>
            @endif
        </nav>
        @if ($canDraft)
            <p class="setup-hint request-save-status" data-save-status role="status"></p>
        @endif
    </form>
</div>
<dialog class="request-confirm" aria-labelledby="pin-confirm-title" aria-describedby="pin-confirm-address pin-confirm-note" data-pin-confirm>
    <form method="dialog">
        <span class="setup-question-icon material-symbols-outlined" aria-hidden="true">location_on</span>
        <h2 id="pin-confirm-title">Use this location for this job?</h2>
        <p id="pin-confirm-address"><strong data-pin-confirm-address></strong></p>
        <p id="pin-confirm-note">This replaces the address in this job only. Your profile address stays the same. You can add a street or landmark to help workers find it.</p>
        <div class="request-confirm-actions">
            <button class="setup-back" value="cancel">Cancel</button>
            <button class="setup-next" value="confirm">Use this location</button>
        </div>
    </form>
</dialog>
@include('employer.request-wizard-script')
@vite('resources/js/job-map.js')
@endsection
