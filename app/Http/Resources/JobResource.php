<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JobResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'title'            => $this->title,
            'description'      => $this->description,
            'requirements'     => $this->requirements,
            'location'         => $this->location,
            'salary_range'     => $this->salary_range,
            'job_type'         => $this->job_type,
            'experience_level' => $this->experience_level,
            'deadline'         => $this->deadline?->toDateString(),
            'status'           => $this->status?->label(),
            'status_id'        => $this->status?->value,
            'employer'         => $this->whenLoaded('employer', fn () => [
                'id'    => $this->employer->id,
                'name'  => $this->employer->name,
                'email' => $this->employer->email,
            ]),
            'applications_count' => $this->whenCounted('applications'),
            'created_at'       => $this->created_at?->toIso8601String(),
            'updated_at'       => $this->updated_at?->toIso8601String(),
        ];
    }
}
