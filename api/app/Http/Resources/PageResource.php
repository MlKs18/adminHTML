<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=> $this->id,
            'title'=>$this->title,
            'description'=>$this->translation->description,
            'is_requaere'=>$this->is_requaere,
            'locale'=>$this->translation->locale,
            'header'=>$this->translation->title,
            'appeal'=>$this->translation->appeal,
        ];
    }
}
