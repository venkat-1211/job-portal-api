<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\DTOs\JobDTO;
use App\Models\Job;
use App\Repositories\Contracts\JobRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class JobRepository implements JobRepositoryInterface
{
    private const CACHE_TTL = 300; // 5 minutes

    public function all(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $cacheKey = 'jobs:list:' . md5(serialize($filters) . ':' . $perPage . ':page:' . request()->get('page', 1));

        return Cache::tags(['jobs'])->remember($cacheKey, self::CACHE_TTL, function () use ($filters, $perPage) {
            $query = Job::with('employer:id,name,email')
                        ->open();

            if (!empty($filters['search'])) {
                $query->search($filters['search']);
            }

            if (!empty($filters['location'])) {
                $query->byLocation($filters['location']);
            }

            if (!empty($filters['job_type'])) {
                $query->byType($filters['job_type']);
            }

            if (!empty($filters['experience_level'])) {
                $query->where('experience_level', $filters['experience_level']);
            }

            return $query->latest()->paginate($perPage);
        });
    }

    public function findByUuid(string $uuid): ?Job
    {
        $cacheKey = 'jobs:uuid:' . $uuid;

        return Cache::tags(['jobs'])->remember($cacheKey, self::CACHE_TTL, function () use ($uuid) {
            return Job::with('employer:id,name,email')->findByUuid($uuid);
        });
    }

    public function create(int $employerId, JobDTO $dto): Job
    {
        $job = Job::create(array_merge($dto->toArray(), ['employer_id' => $employerId]));
        Cache::tags(['jobs'])->flush();
        return $job->fresh('employer');
    }

    public function update(Job $job, JobDTO $dto): Job
    {
        $job->update($dto->toArray());
        Cache::tags(['jobs'])->flush();
        return $job->fresh('employer');
    }

    public function delete(Job $job): bool
    {
        $result = $job->delete();
        Cache::tags(['jobs'])->flush();
        return $result;
    }

    public function findByEmployer(int $employerId, int $perPage = 15): LengthAwarePaginator
    {
        $cacheKey = "jobs:employer:{$employerId}:page:" . request()->get('page', 1);

        return Cache::tags(['jobs'])->remember($cacheKey, self::CACHE_TTL, function () use ($employerId, $perPage) {
            return Job::where('employer_id', $employerId)
                      ->with('employer:id,name,email')
                      ->latest()
                      ->paginate($perPage);
        });
    }
}
