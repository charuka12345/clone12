<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'rating' => $this->rating,
            'title' => $this->title,
            'comment' => $this->comment,
            'customer' => [
                'name' => $this->customer?->name,
            ],
            'created_at' => $this->created_at->format('Y-m-d'),
        ];
    }
}