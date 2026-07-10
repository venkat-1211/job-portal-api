<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendApplicationConfirmationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 60;

    public function __construct(
        public readonly int $applicationId,
    ) {}

    public function handle(): void
    {
        $application = JobApplication::with(['candidate', 'job'])->find($this->applicationId);

        if (!$application) {
            Log::warning("SendApplicationConfirmationJob: Application #{$this->applicationId} not found.");
            return;
        }

        // Log for verification (replace with Mail::send in production)
        Log::info('Application confirmation dispatched', [
            'application_id' => $application->id,
            'candidate'      => $application->candidate->email,
            'job_title'      => $application->job->title,
            'applied_at'     => $application->created_at->toIso8601String(),
        ]);

        // Production mail example (uncomment and configure mailer):
        // Mail::to($application->candidate->email)
        //     ->send(new ApplicationConfirmationMail($application));
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('SendApplicationConfirmationJob failed', [
            'application_id' => $this->applicationId,
            'error'          => $exception->getMessage(),
        ]);
    }
}
