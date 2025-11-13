<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeadResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);

        // return [
        //     'id' => $this->id,
        //     'name' => $this->name,
        //     'email' => $this->email,
        //     'phone' => $this->phone,
        //     'company' => $this->company,
        //     'status' => $this->status,
        //     'assigned_to' => $this->assigned_to,
        //     'created_at' => $this->created_at->toDateString(),
        //     'updated_at' => $this->updated_at->toDateString(),
        // ];
    }
}
