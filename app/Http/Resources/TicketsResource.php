<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'created_by' => $this->whenLoaded('createdBy', fn () => new UserResource($this->createdBy)),
            'assigned_by' => $this->whenLoaded('assignedBy', fn () => new UserResource($this->assignedBy)),
            'assigned_to' => $this->whenLoaded('assignedTo', fn () => new UserResource($this->assignedTo)),
            'subject' => $this->subject,
            'description' => $this->description,
            'priority' => $this->priority->label(),
            'created_at' => $this->created_at,
            'resolved_at' => $this->resolved_at,
            'closed_at' => $this->closed_at,
        ];
    }
}
