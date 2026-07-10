<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\DTOs\ApplyJobDTO;
use App\DTOs\UpdateApplicationStatusDTO;
use App\Models\JobApplication;
use App\Repositories\Contracts\ApplicationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class ApplicationRepository implements ApplicationRepositoryInterface
{
    private const CACHE_TTL = 180; // 3 minutes

    public function apply(ApplyJobDTO $dto): JobApplication
    {
        $app = JobApplication::create($dto->toArray());
        Cache::tags(['applications'])->flush();
        return $app->fresh(['job', 'candidate']);
    }

    public function findByUuid(string $uuid): ?JobApplication
    {
        $cacheKey = 'applications:uuid:' . $uuid;

        return Cache::tags(['applications'])->remember($cacheKey, self::CACHE_TTL, function () use ($uuid) {
            return JobApplication::with(['job', 'candidate'])->findByUuid($uuid);
        });
    }

    public function findByJobAndCandidate(int $jobId, int $candidateId): ?JobApplication
    {
        return once(fn () => JobApplication::where('job_id', $jobId)
            ->where('candidate_id', $candidateId)
            ->first());
    }

    public function updateStatus(JobApplication $application, UpdateApplicationStatusDTO $dto): JobApplication
    {
        $application->update(['status' => $dto->status->value]);
        Cache::tags(['applications'])->flush();
        return $application->fresh(['job', 'candidate']);
    }

    public function getByCandidate(int $candidateId, int $perPage = 15): LengthAwarePaginator
    {
        $cacheKey = "applications:candidate:{$candidateId}:page:" . request()->get('page', 1);

        return Cache::tags(['applications'])->remember($cacheKey, self::CACHE_TTL, function () use ($candidateId, $perPage) {
            return JobApplication::with(['job.employer'])
                ->byCandidate($candidateId)
                ->latest()
                ->paginate($perPage);
        });
    }

    public function getByJob(int $jobId, int $perPage = 15): LengthAwarePaginator
    {
        $cacheKey = "applications:job:{$jobId}:page:" . request()->get('page', 1);

        return Cache::tags(['applications'])->remember($cacheKey, self::CACHE_TTL, function () use ($jobId, $perPage) {
            return JobApplication::with('candidate:id,name,email')
                ->byJob($jobId)
                ->latest()
                ->paginate($perPage);
        });
    }

    public function delete(JobApplication $application): bool
    {
        $result = $application->delete();
        Cache::tags(['applications'])->flush();
        return $result;
    }
}
