<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * Deliberately omits internal columns: id, category_id, status, deleted_at, timestamps.
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'slug' => $this->slug,
            'summary' => $this->short_description,
            'description' => $this->when(
                $request->routeIs('api.projects.show'),
                $this->description
            ),
            'role' => $this->role,
            'project_date' => $this->project_date?->format('Y-m-d'),
            'project_url' => $this->project_url,
            'repository_url' => $this->repository_url,
            'thumbnail' => $this->thumbnail ? asset('storage/' . $this->thumbnail) : null,
            'category' => $this->category?->name,
            'technologies' => $this->technologies->pluck('name')->values(),
            'gallery' => $this->whenLoaded('images', fn () => $this->images->map(fn ($img) => [
                'url' => asset('storage/' . $img->image),
                'caption' => $img->caption,
            ])->values()),
        ];
    }
}
