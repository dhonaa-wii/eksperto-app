<?php

namespace App\Http\Requests;

use App\Enums\DurationUnit;
use App\Enums\ExperienceLevel;
use App\Enums\MaterialsProvider;
use App\Enums\PayType;
use App\Enums\WorkSetup;
use App\Models\Industry;
use App\Models\Skill;
use App\Models\Task;
use App\Support\PhilippineAddress;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ServiceRequestRequest extends FormRequest
{
    public const TIMEZONE = 'Asia/Manila';

    // Bounds of the Philippines, as [min, max].
    public const LATITUDES = [4, 22];
    public const LONGITUDES = [114, 127];

    private ?Industry $industry = null;

    private Collection $chosenTasks;

    // Access is enforced by the route gate; ownership is checked by the controller's owned() query.
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $skills = collect(is_array($this->input('skills')) ? $this->input('skills') : [])
            ->map(fn ($skill) => is_string($skill) ? preg_replace('/\s+/u', ' ', trim($skill)) : $skill)
            ->reject(fn ($skill) => $skill === '' || $skill === null)->values()->all();
        $trimmed = [];
        foreach (['title', 'other_task', 'street', 'description'] as $field) {
            if (is_string($this->input($field))) {
                $trimmed[$field] = trim($this->input($field));
            }
        }
        $this->merge(['skills' => $skills] + $trimmed);
    }

    public function rules(): array
    {
        $industryId = filter_var($this->input('industry_id'), FILTER_VALIDATE_INT);
        $this->industry = $industryId ? Industry::active()->find($industryId) : null;
        $taskIds = array_filter(is_array($this->input('tasks')) ? $this->input('tasks') : [], 'is_scalar');
        $this->chosenTasks = $this->industry
            ? $this->industry->tasks()->active()->whereIn('id', $taskIds)->get() : collect();
        $unit = DurationUnit::tryFrom((string) $this->input('duration_unit'));

        $rules = [
            'title' => ['required', 'string', 'min:5', 'max:100'],
            'industry_id' => ['required', 'integer', Rule::exists('industries', 'id')->where('is_active', true)],
            'tasks' => ['required', 'array', 'list', 'min:1'],
            'tasks.*' => ['required', 'integer', 'distinct',
                Rule::exists('tasks', 'id')->where('industry_id', $this->industry?->id ?? 0)->where('is_active', true)],
            'other_task' => $this->hasOthers() ? ['required', 'string', 'max:100'] : ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'skills' => ['array', 'list', 'max:8'],
            'skills.*' => ['string', 'min:2', 'max:50', 'distinct:ignore_case'],
            'experience_level' => ['required', Rule::enum(ExperienceLevel::class)],
            'work_setup' => [$this->allTasksOnline() ? 'required' : 'nullable', Rule::enum(WorkSetup::class)],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration_unit' => ['required', Rule::enum(DurationUnit::class)],
            'duration_value' => ['required', 'integer', 'min:1', 'max:'.($unit?->max() ?? DurationUnit::Days->max())],
            'workers_needed' => ['required', 'integer', 'min:1', 'max:20'],
            'pay_type' => ['required', Rule::enum(PayType::class)],
            'price' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999999.99'],
            'materials' => ['required', Rule::enum(MaterialsProvider::class)],
            'provides_meals' => ['sometimes', 'boolean'],
            'provides_transport' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_image' => ['sometimes', 'boolean'],
        ] + ($this->workSetup() === WorkSetup::Onsite ? $this->addressRules() : []);

        return $this->isDraft() ? $this->draftRules($rules) : $rules;
    }

    public function isDraft(): bool
    {
        return $this->input('action') === 'draft';
    }

    // A draft needs only its title; anything else it has must still be valid. Publishing checks everything.
    private function draftRules(array $rules): array
    {
        foreach ($rules as $field => $fieldRules) {
            if ($field !== 'title' && is_array($fieldRules)) {
                $rules[$field] = array_values(array_filter(
                    array_map(fn ($rule) => $rule === 'required' ? 'nullable' : $rule, $fieldRules),
                    fn ($rule) => !($field === 'tasks' && $rule === 'min:1'),
                ));
            }
        }
        $rules['start_date'][] = 'required_with:start_time';
        $rules['start_time'][] = 'required_with:start_date';

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'industry_id' => 'industry', 'tasks' => 'tasks', 'tasks.*' => 'task', 'other_task' => 'task description for Others',
            'skills.*' => 'skill', 'experience_level' => 'experience', 'region_code' => 'region',
            'area_code' => 'province or independent city', 'city_code' => 'city or municipality',
            'barangay_code' => 'barangay', 'street' => 'street and landmark', 'latitude' => 'map pin', 'longitude' => 'map pin', 'duration_value' => 'duration',
            'duration_unit' => 'duration unit', 'workers_needed' => 'workers needed', 'price' => 'pay for each worker',
            'materials' => 'tools and materials',
        ];
    }

    public function messages(): array
    {
        return [
            'city_code.prohibited' => 'An independent city has no separate city or municipality.',
            'latitude.between' => 'The map pin must be in the Philippines.',
            'longitude.between' => 'The map pin must be in the Philippines.',
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($this->isDraft()) {
                return;
            }
            $errors = $validator->errors();
            if ($this->input('work_setup') === WorkSetup::Online->value && !$this->allTasksOnline()) {
                $errors->add('work_setup', 'Online work is available only when every chosen task can be done online.');
            }
            if (!$errors->hasAny(['start_date', 'start_time'])) {
                // scheduled_at is Philippine wall-clock time and the app runs in UTC, so compare in Manila time.
                $now = now(self::TIMEZONE);
                $start = $this->start();
                if ($start->lessThanOrEqualTo($now)) {
                    $errors->add('start_date', 'Choose a start date and time later than now (Philippine time).');
                } elseif ($start->greaterThan($now->copy()->addYear())) {
                    $errors->add('start_date', 'Choose a start date within 1 year.');
                }
            }
            $pay = PayType::tryFrom((string) $this->input('pay_type'));
            $unit = DurationUnit::tryFrom((string) $this->input('duration_unit'));
            if ($pay === PayType::Hourly && $unit && $unit !== DurationUnit::Hours) {
                $errors->add('duration_unit', 'Hourly pay needs a duration in hours.');
            } elseif ($pay === PayType::Daily && $unit && $unit !== DurationUnit::Days) {
                $errors->add('duration_unit', 'Daily pay needs a duration in days.');
            }
        }];
    }

    public function jobData(): array
    {
        $onsite = $this->workSetup() === WorkSetup::Onsite;
        $independent = $onsite && PhilippineAddress::independent(['area' => $this->input('area_code')]);

        return [
            'title' => $this->input('title'),
            'industry_id' => $this->industry?->id,
            'other_task' => $this->hasOthers() ? $this->input('other_task') : null,
            'description' => $this->filled('description') ? $this->input('description') : null,
            'experience_level' => $this->input('experience_level'),
            'work_setup' => $this->workSetup(),
            'region_code' => $onsite ? $this->input('region_code') : null,
            'area_code' => $onsite ? $this->input('area_code') : null,
            'city_code' => $onsite && !$independent ? $this->input('city_code') : null,
            'barangay_code' => $onsite ? $this->input('barangay_code') : null,
            'street' => $onsite ? $this->input('street') : null,
            'latitude' => $onsite ? $this->input('latitude') : null,
            'longitude' => $onsite ? $this->input('longitude') : null,
            'scheduled_at' => $this->filled(['start_date', 'start_time']) ? $this->start()->format('Y-m-d H:i:s') : null,
            'duration_value' => $this->filled('duration_value') ? $this->integer('duration_value') : null,
            'duration_unit' => $this->input('duration_unit'),
            'workers_needed' => $this->filled('workers_needed') ? $this->integer('workers_needed') : 1,
            'pay_type' => $this->input('pay_type'),
            'price' => $this->filled('price') ? $this->input('price') : null,
            'materials' => $this->input('materials'),
            'provides_meals' => $this->boolean('provides_meals'),
            'provides_transport' => $this->boolean('provides_transport'),
        ];
    }

    public function taskIds(): array
    {
        return $this->chosenTasks->pluck('id')->all();
    }

    // Reuses an existing skill whatever its letter case; createOrFirst covers a concurrent insert of the same name.
    public function skillIds(): array
    {
        return collect($this->validated('skills', []))->map(function (string $name) {
            return (Skill::whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->first()
                ?? Skill::createOrFirst(['name' => $name]))->id;
        })->unique()->values()->all();
    }

    private function hasOthers(): bool
    {
        return $this->chosenTasks->contains('name', Task::OTHERS);
    }

    private function allTasksOnline(): bool
    {
        return $this->chosenTasks->isNotEmpty() && $this->chosenTasks->every(fn (Task $task) => $task->can_be_online);
    }

    private function workSetup(): WorkSetup
    {
        return $this->allTasksOnline() && $this->input('work_setup') === WorkSetup::Online->value
            ? WorkSetup::Online : WorkSetup::Onsite;
    }

    private function start(): Carbon
    {
        return Carbon::createFromFormat('!Y-m-d H:i', $this->input('start_date').' '.$this->input('start_time'), self::TIMEZONE);
    }

    private function addressRules(): array
    {
        $codes = array_filter([
            'region' => $this->input('region_code'), 'area' => $this->input('area_code'), 'city' => $this->input('city_code'),
        ], 'is_string');
        $choices = PhilippineAddress::choices($codes);
        $areaValid = isset($codes['area']) && array_key_exists($codes['area'], $choices['area']);
        $rule = fn (array $options) => ['required', 'string', Rule::in(array_map('strval', array_keys($options)))];

        return [
            'region_code' => $rule($choices['region']),
            'area_code' => $rule($choices['area']),
            'city_code' => $areaValid && PhilippineAddress::independent($codes) ? ['prohibited'] : $rule($choices['city']),
            'barangay_code' => $rule($choices['barangay']),
            'street' => [$this->filled('latitude') ? 'nullable' : 'required', 'string', 'max:255'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:'.implode(',', self::LATITUDES)],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:'.implode(',', self::LONGITUDES)],
        ];
    }
}
