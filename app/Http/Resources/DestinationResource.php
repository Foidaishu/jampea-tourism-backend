<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DestinationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'location' => $this->location,
            'category' => $this->category->name,
            'ticket_price' => $this->ticket_price,
            'open_time' => $this->open_time,
            'image' => $this->image,
            'image_url' => $this->image 
                ? asset('storage/' . $this->image) 
                : null,
        ];
    }


}
