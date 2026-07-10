<?php

declare(strict_types=1);

namespace App\DTOs;

final class ApplyJobDTO
{
    public function __construct(
        public readonly int     $jobId,
        public readonly int     $candidateId,
        public readonly ?string $resumePath,
        public readonly ?string $coverLetter,
    ) {}

    public static function fromRequest(array $validated, int $candidateId): self
    {
        return new self(
            jobId:       (int) $validated['job_id'],
            candidateId: $candidateId,
            resumePath:  $validated['resume_path'] ?? null,
            coverLetter: $validated['cover_letter'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'job_id'       => $this->jobId,
            'candidate_id' => $this->candidateId,
            'resume_path'  => $this->resumePath,
            'cover_letter' => $this->coverLetter,
        ];
    }
}
