<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\DTOs\JobDTO;
use App\Models\Job;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface JobRepositoryInterface
{
    public function all(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function findByUuid(string $uuid): ?Job;
    public function create(int $employerId, JobDTO $dto): Job;
    public function update(Job $job, JobDTO $dto): Job;
    public function delete(Job $job): bool;
    public function findByEmployer(int $employerId, int $perPage = 15): LengthAwarePaginator;
}
