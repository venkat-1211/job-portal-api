<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\DTOs\ApplyJobDTO;
use App\DTOs\UpdateApplicationStatusDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\ApplyJobRequest;
use App\Http\Requests\UpdateApplicationStatusRequest;
use App\Http\Resources\ApplicationResource;
use App\Services\ApplicationService;
use App\Traits\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class ApplicationController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly ApplicationService $applicationService,
    ) {}

    /**
     * Apply for a job.
     *
     * POST /api/v1/applications
     */
    public function store(ApplyJobRequest $request): JsonResponse
    {
        try {
            $dto         = ApplyJobDTO::fromRequest($request->validated(), $request->user()->id);
            $application = $this->applicationService->apply($request->user(), $dto);

            return $this->createdResponse(
                new ApplicationResource($application),
                'Application submitted successfully.'
            );
        } catch (AuthorizationException $e) {
            return $this->errorResponse($e->getMessage(), 403);
        } catch (ConflictHttpException $e) {
            return $this->errorResponse($e->getMessage(), 409);
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse($e->getMessage(), 404);
        } catch (UnprocessableEntityHttpException $e) {
            return $this->errorResponse($e->getMessage(), 422);
        }
    }

    /**
     * Get authenticated candidate's applications.
     *
     * GET /api/v1/applications/my
     */
    public function myApplications(Request $request): JsonResponse
    {
        $perPage      = (int) $request->get('per_page', 15);
        $applications = $this->applicationService->getMyApplications($request->user(), min($perPage, 100));

        return $this->paginatedResponse(ApplicationResource::collection($applications));
    }

    /**
     * Show a single application.
     *
     * GET /api/v1/applications/{uuid}
     */
    public function show(string $uuid): JsonResponse
    {
        try {
            $application = $this->applicationService->findApplication($uuid);
            return $this->successResponse(new ApplicationResource($application));
        } catch (ModelNotFoundException) {
            return $this->errorResponse('Application not found.', 404);
        }
    }

    /**
     * Update application status (employer/admin only).
     *
     * PATCH /api/v1/applications/{uuid}/status
     */
    public function updateStatus(UpdateApplicationStatusRequest $request, string $uuid): JsonResponse
    {
        try {
            $dto         = UpdateApplicationStatusDTO::fromRequest($request->validated());
            $application = $this->applicationService->updateStatus($request->user(), $uuid, $dto);

            return $this->successResponse(
                new ApplicationResource($application),
                'Application status updated.'
            );
        } catch (AuthorizationException $e) {
            return $this->errorResponse($e->getMessage(), 403);
        } catch (ModelNotFoundException) {
            return $this->errorResponse('Application not found.', 404);
        }
    }

    /**
     * Get all applications for a specific job (employer only).
     *
     * GET /api/v1/jobs/{jobUuid}/applications
     */
    public function jobApplications(Request $request, string $jobUuid): JsonResponse
    {
        try {
            $perPage      = (int) $request->get('per_page', 15);
            $applications = $this->applicationService->getJobApplications($request->user(), $jobUuid, min($perPage, 100));

            return $this->paginatedResponse(ApplicationResource::collection($applications));
        } catch (AuthorizationException $e) {
            return $this->errorResponse($e->getMessage(), 403);
        } catch (ModelNotFoundException) {
            return $this->errorResponse('Job not found.', 404);
        }
    }

    /**
     * Withdraw an application (candidate only).
     *
     * PATCH /api/v1/applications/{uuid}/withdraw
     */
    public function withdraw(Request $request, string $uuid): JsonResponse
    {
        try {
            $application = $this->applicationService->withdraw($request->user(), $uuid);
            return $this->successResponse(
                new ApplicationResource($application),
                'Application withdrawn successfully.'
            );
        } catch (AuthorizationException $e) {
            return $this->errorResponse($e->getMessage(), 403);
        } catch (ModelNotFoundException) {
            return $this->errorResponse('Application not found.', 404);
        } catch (UnprocessableEntityHttpException $e) {
            return $this->errorResponse($e->getMessage(), 422);
        }
    }
}
