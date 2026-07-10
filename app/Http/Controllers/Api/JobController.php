<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\DTOs\JobDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\JobStoreRequest;
use App\Http\Resources\JobCollection;
use App\Http\Resources\JobResource;
use App\Services\JobService;
use App\Traits\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JobController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly JobService $jobService,
    ) {}

    /**
     * List all open jobs with filtering.
     *
     * GET /api/v1/jobs
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['search', 'location', 'job_type', 'experience_level']);
        $perPage = (int) $request->get('per_page', 15);

        $jobs = $this->jobService->getAllJobs($filters, min($perPage, 100));

        return $this->paginatedResponse(new JobCollection($jobs));
    }

    /**
     * Show a single job.
     *
     * GET /api/v1/jobs/{uuid}
     */
    public function show(string $uuid): JsonResponse
    {
        try {
            $job = $this->jobService->findJob($uuid);
            return $this->successResponse(new JobResource($job));
        } catch (ModelNotFoundException) {
            return $this->errorResponse('Job not found.', 404);
        }
    }

    /**
     * Create a new job posting.
     *
     * POST /api/v1/jobs
     */
    public function store(JobStoreRequest $request): JsonResponse
    {
        try {
            $dto = JobDTO::fromRequest($request->validated());
            $job = $this->jobService->createJob($request->user(), $dto);
            return $this->createdResponse(new JobResource($job), 'Job created successfully.');
        } catch (AuthorizationException $e) {
            return $this->errorResponse($e->getMessage(), 403);
        }
    }

    /**
     * Update a job posting.
     *
     * PUT /api/v1/jobs/{uuid}
     */
    public function update(JobStoreRequest $request, string $uuid): JsonResponse
    {
        try {
            $dto = JobDTO::fromRequest($request->validated());
            $job = $this->jobService->updateJob($request->user(), $uuid, $dto);
            return $this->successResponse(new JobResource($job), 'Job updated successfully.');
        } catch (ModelNotFoundException) {
            return $this->errorResponse('Job not found.', 404);
        } catch (AuthorizationException $e) {
            return $this->errorResponse($e->getMessage(), 403);
        }
    }

    /**
     * Delete a job posting.
     *
     * DELETE /api/v1/jobs/{uuid}
     */
    public function destroy(Request $request, string $uuid): JsonResponse
    {
        try {
            $this->jobService->deleteJob($request->user(), $uuid);
            return $this->noContentResponse('Job deleted successfully.');
        } catch (ModelNotFoundException) {
            return $this->errorResponse('Job not found.', 404);
        } catch (AuthorizationException $e) {
            return $this->errorResponse($e->getMessage(), 403);
        }
    }

    /**
     * Get jobs posted by the authenticated employer.
     *
     * GET /api/v1/jobs/my-jobs
     */
    public function myJobs(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $jobs    = $this->jobService->getEmployerJobs($request->user(), min($perPage, 100));

        return $this->paginatedResponse(new JobCollection($jobs));
    }
}
