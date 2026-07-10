<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\JobStatus;
use App\Traits\HasBinaryUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Job extends Model
{
    use HasFactory, HasBinaryUuid, SoftDeletes;

    protected $table = "jobs_final";

    protected $fillable = [
        'employer_id',
        'title',
        'description',
        'requirements',
        'location',
        'salary_range',
        'job_type',
        'experience_level',
        'deadline',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status'   => JobStatus::class,
            'deadline' => 'date',
            'uuid'     => 'string',
        ];
    }


    public function employer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employer_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class, 'job_id');
    }

    public function scopeOpen($query)
    {
        return $query->where('status', JobStatus::Open->value);
    }

    public function scopeByLocation($query, string $location)
    {
        return $query->where('location', 'like', "%{$location}%");
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('job_type', $type);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
              ->orWhere('description', 'like', "%{$keyword}%")
              ->orWhere('location', 'like', "%{$keyword}%");
        });
    }

    public function isOpen(): bool
    {
        return $this->status === JobStatus::Open;
    }
}
