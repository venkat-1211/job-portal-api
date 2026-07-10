<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\JobStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class JobStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization handled in service layer
    }

    public function rules(): array
    {
        return [
            'title'            => ['required', 'string', 'min:5', 'max:200'],
            'description'      => ['required', 'string', 'min:20'],
            'location'         => ['required', 'string', 'max:100'],
            'requirements'     => ['sometimes', 'nullable', 'string'],
            'salary_range'     => ['sometimes', 'nullable', 'string', 'max:100'],
            'job_type'         => ['sometimes', 'string', Rule::in(['full-time', 'part-time', 'contract', 'remote', 'internship'])],
            'experience_level' => ['sometimes', 'nullable', 'string', Rule::in(['junior', 'mid', 'senior', 'lead'])],
            'deadline'         => ['sometimes', 'nullable', 'date', 'after:today'],
            'status'           => ['sometimes', 'integer', new Enum(JobStatus::class)],
        ];
    }
}
