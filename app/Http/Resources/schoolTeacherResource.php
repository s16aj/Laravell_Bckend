<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SchoolTeacherResource extends JsonResource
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
            'school name'=>$this->school->name,
            'teacher name' => $this->teacher->name,
            'grade name' => $this->grade->Gname,
            'year' => $this->year,
        ];
    }
}
