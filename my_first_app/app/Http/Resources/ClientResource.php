<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'city' => $this->city,
            'consent' => (bool) $this->consent,
            'created_at' => $this->created_at,
            'orders' => OrderResource::collection($this->whenLoaded('orders')),
            'tags' => TagResource::collection($this->whenLoaded('tags')),
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
            'labels' => LabelResource::collection($this->whenLoaded('labels')),
        ];
    }
}
