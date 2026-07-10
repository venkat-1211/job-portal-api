<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\JobStatus;

final class JobDTO
{
    public function __construct(
        public readonly string     $title,
        public readonly string     $description,
        public readonly string     $location,
        public readonly ?string    $requirements,
        public readonly ?string    $salaryRange,
        public readonly string     $jobType,
        public readonly ?string    $experienceLevel,
        public readonly ?string    $deadline,
        public readonly JobStatus  $status,
    ) {}

    public static function fromRequest(array $validated): self
    {
        return new self(
            title:           $validated['title'],
            description:     $validated['description'],
            location:        $validated['location'],
            requirements:    $validated['requirements'] ?? null,
            salaryRange:     $validated['salary_range'] ?? null,
            jobType:         $validated['job_type'] ?? 'full-time',
            experienceLevel: $validated['experience_level'] ?? null,
            deadline:        $validated['deadline'] ?? null,
            status:          JobStatus::from((int) ($validated['status'] ?? JobStatus::Open->value)),
        );
    }

    public function toArray(): array
    {
        return [
            'title'            => $this->title,
            'description'      => $this->description,
            'location'         => $this->location,
            'requirements'     => $this->requirements,
            'salary_range'     => $this->salaryRange,
            'job_type'         => $this->jobType,
            'experience_level' => $this->experienceLevel,
            'deadline'         => $this->deadline,
            'status'           => $this->status->value,
        ];
    }
}
