<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolTeacher extends Model
{
    protected $fillable = [
        'schoolID',
        'teacherID',
        'gradeID',
        'year',
    ];

    public function school()
    {
        return $this->belongsTo(School::class, 'schoolID');
    }
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacherID');
    }
    public function grade()
    {
        return $this->belongsTo(Grade::class, 'gradeID');
    }
}
