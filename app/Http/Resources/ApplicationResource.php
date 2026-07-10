<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'cover_letter' => $this->cover_letter,
            'resume_path'  => $this->resume_path,
            'status'       => $this->status?->label(),
            'status_id'    => $this->status?->value,
            'job'          => $this->whenLoaded('job', fn () => new JobResource($this->job)),
            'candidate'    => $this->whenLoaded('candidate', fn () => new UserResource($this->candidate)),
            'applied_at'   => $this->created_at?->toIso8601String(),
            'updated_at'   => $this->updated_at?->toIso8601String(),
        ];
    }
}
