<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'post_id' => $this->post_id,
            'name' => $this->name,
            'email' => $this->email,
            'content' => $this->content,
            'status' => $this->status,
            'parent_id' => $this->parent_id,
            'ip_address' => $this->when($request->user()?->isAdmin(), $this->ip_address),
            'user_agent' => $this->when($request->user()?->isAdmin(), $this->user_agent),
            'post' => new PostResource($this->whenLoaded('post')),
            'parent' => new CommentResource($this->whenLoaded('parent')),
            'replies' => CommentResource::collection($this->whenLoaded('replies')),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
