<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\JobDTO;
use App\Models\Job;
use App\Models\User;
use App\Repositories\Contracts\JobRepositoryInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class JobService
{
    public function __construct(
        private readonly JobRepositoryInterface $jobRepository,
    ) {}

    public function getAllJobs(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->jobRepository->all($filters, $perPage);
    }

    public function getEmployerJobs(User $employer, int $perPage = 15): LengthAwarePaginator
    {
        return $this->jobRepository->findByEmployer($employer->id, $perPage);
    }

    public function findJob(string $uuid): Job
    {
        $job = $this->jobRepository->findByUuid($uuid);

        if (!$job) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Job not found.');
        }

        return $job;
    }

    /**
     * @throws AuthorizationException
     */
    public function createJob(User $employer, JobDTO $dto): Job
    {
        if (!$employer->isEmployer() && !$employer->isAdmin()) {
            throw new AuthorizationException('Only employers can post jobs.');
        }

        return DB::transaction(fn () => $this->jobRepository->create($employer->id, $dto));
    }

    /**
     * @throws AuthorizationException
     */
    public function updateJob(User $user, string $uuid, JobDTO $dto): Job
    {
        $job = $this->findJob($uuid);

        if ($job->employer_id !== $user->id && !$user->isAdmin()) {
            throw new AuthorizationException('You are not authorized to update this job.');
        }

        return DB::transaction(fn () => $this->jobRepository->update($job, $dto));
    }

    /**
     * @throws AuthorizationException
     */
    public function deleteJob(User $user, string $uuid): bool
    {
        $job = $this->findJob($uuid);

        if ($job->employer_id !== $user->id && !$user->isAdmin()) {
            throw new AuthorizationException('You are not authorized to delete this job.');
        }

        return DB::transaction(fn () => $this->jobRepository->delete($job));
    }
}
