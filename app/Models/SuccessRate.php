<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuccessRate extends Model
{
    protected $fillable = [
        'schoolID',
        'gradeID',
        'allStudents',
        'AStudents',
        'BStudents',
        'CStudents',
        'DStudents',
    ];
    public function school()
    {
        return $this->belongsTo(School::class, 'schoolID');
    }
    public function grade()
    {
        return $this->belongsTo(Grade::class, 'gradeID');
    }

    protected $appends=['avg'];
    public function getAvgAttribute()
    {
       
        $totalScore = ($this->AStudents * 4) + ($this->BStudents * 3) + ($this->CStudents * 2) + ($this->DStudents * 1);
        

        return $totalScore/ $this->allStudents;
    }
}
