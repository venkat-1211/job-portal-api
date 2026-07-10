<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\ApplyJobDTO;
use App\DTOs\UpdateApplicationStatusDTO;
use App\Enums\ApplicationStatus;
use App\Enums\JobStatus;
use App\Jobs\SendApplicationConfirmationJob;
use App\Models\JobApplication;
use App\Models\User;
use App\Repositories\Contracts\ApplicationRepositoryInterface;
use App\Repositories\Contracts\JobRepositoryInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class ApplicationService
{
    public function __construct(
        private readonly ApplicationRepositoryInterface $applicationRepository,
        private readonly JobRepositoryInterface         $jobRepository,
    ) {}

    /**
     * @throws AuthorizationException
     * @throws ConflictHttpException
     * @throws UnprocessableEntityHttpException
     */
    public function apply(User $candidate, ApplyJobDTO $dto): JobApplication
    {
        if (!$candidate->isCandidate()) {
            throw new AuthorizationException('Only candidates can apply for jobs.');
        }

        // Verify job exists and is open
        $job = $this->jobRepository->findByUuid(
            bin2hex(pack('H*', str_replace('-', '', $dto->jobId)))
        ) ?? throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Job not found.');

        // Check job is open
        if ($job->status !== JobStatus::Open) {
            throw new UnprocessableEntityHttpException('This job is not accepting applications.');
        }

        // Check for duplicate application
        $existing = $this->applicationRepository->findByJobAndCandidate($dto->jobId, $candidate->id);
        if ($existing) {
            throw new ConflictHttpException('You have already applied to this job.');
        }

        return DB::transaction(function () use ($dto, $candidate) {
            $application = $this->applicationRepository->apply($dto);
            // Dispatch confirmation email to queue
            SendApplicationConfirmationJob::dispatch($application->id);
            return $application;
        });
    }

    /**
     * @throws AuthorizationException
     */
    public function updateStatus(User $employer, string $uuid, UpdateApplicationStatusDTO $dto): JobApplication
    {
        $application = $this->findApplication($uuid);

        if ($application->job->employer_id !== $employer->id && !$employer->isAdmin()) {
            throw new AuthorizationException('You are not authorized to update this application status.');
        }

        return DB::transaction(fn () => $this->applicationRepository->updateStatus($application, $dto));
    }

    public function getMyApplications(User $candidate, int $perPage = 15): LengthAwarePaginator
    {
        return $this->applicationRepository->getByCandidate($candidate->id, $perPage);
    }

    /**
     * @throws AuthorizationException
     */
    public function getJobApplications(User $employer, string $jobUuid, int $perPage = 15): LengthAwarePaginator
    {
        $job = $this->jobRepository->findByUuid($jobUuid)
            ?? throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Job not found.');

        if ($job->employer_id !== $employer->id && !$employer->isAdmin()) {
            throw new AuthorizationException('You are not authorized to view these applications.');
        }

        return $this->applicationRepository->getByJob($job->id, $perPage);
    }

    /**
     * Withdraw an application (candidate only).
     *
     * @throws AuthorizationException
     */
    public function withdraw(User $candidate, string $uuid): JobApplication
    {
        $application = $this->findApplication($uuid);

        if ($application->candidate_id !== $candidate->id) {
            throw new AuthorizationException('You are not authorized to withdraw this application.');
        }

        if ($application->isWithdrawn()) {
            throw new UnprocessableEntityHttpException('Application is already withdrawn.');
        }

        $dto = new UpdateApplicationStatusDTO(ApplicationStatus::Withdrawn);

        return DB::transaction(fn () => $this->applicationRepository->updateStatus($application, $dto));
    }

    public function findApplication(string $uuid): JobApplication
    {
        return $this->applicationRepository->findByUuid($uuid)
            ?? throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Application not found.');
    }
}
