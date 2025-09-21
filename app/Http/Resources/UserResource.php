<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'username' => $this->name,
            'email' => $this->email,
            // 'blogs' => BlogResource::collection($this->whenLoaded('blogs')),
            'blogs' => $this->whenLoaded('blogs', function () {
                return $this->blogs->map(function () {
                    return [
                        'title_en' => $this->title_en,
                        'content_en' => $this->content_en,
                        'published' => $this->created_at
                    ];
                });
            }),
        ];
    }
}
