<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ApplicationStatus;
use App\Traits\HasBinaryUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobApplication extends Model
{
    use HasFactory, HasBinaryUuid, SoftDeletes;

    protected $table = 'job_applications';

    protected $fillable = [
        'job_id',
        'candidate_id',
        'resume_path',
        'cover_letter',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => ApplicationStatus::class,
            'uuid'   => 'string',
        ];
    }


    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class, 'job_id');
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }

    public function scopeByStatus($query, int $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByCandidate($query, int $candidateId)
    {
        return $query->where('candidate_id', $candidateId);
    }

    public function scopeByJob($query, int $jobId)
    {
        return $query->where('job_id', $jobId);
    }

    public function isWithdrawn(): bool
    {
        return $this->status === ApplicationStatus::Withdrawn;
    }
}
