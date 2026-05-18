<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'title'      => $this->title,
            'slug'       => $this->slug,
            'content'    => $this->content,
            'image'      => $this->getRawOriginal('image')
                                ? asset('storage/' . $this->getRawOriginal('image'))
                                : null,
            'created_at' => $this->created_at->format('d/m/Y h:i:s A'),
            'author'     => new UserResource($this->whenLoaded('author')),
        ];
    }
}
