<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\DTOs\ApplyJobDTO;
use App\DTOs\UpdateApplicationStatusDTO;
use App\Models\JobApplication;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ApplicationRepositoryInterface
{
    public function apply(ApplyJobDTO $dto): JobApplication;
    public function findByUuid(string $uuid): ?JobApplication;
    public function findByJobAndCandidate(int $jobId, int $candidateId): ?JobApplication;
    public function updateStatus(JobApplication $application, UpdateApplicationStatusDTO $dto): JobApplication;
    public function getByCandidate(int $candidateId, int $perPage = 15): LengthAwarePaginator;
    public function getByJob(int $jobId, int $perPage = 15): LengthAwarePaginator;
    public function delete(JobApplication $application): bool;
}
