<?php

namespace App\Http\Resources;
use App\Models\Manager;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class managerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'name'=>$this->name,
            'userName'=>$this->userName,
            'schoolName'=>$this->school->name,
            'schoolLevel'=>$this->school->level,
            'schoolLocation'=>$this->school->location,
            'schoolType'=>$this->school->type,

        ];
    }
}
