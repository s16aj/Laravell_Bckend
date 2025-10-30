<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuccessRate extends Model
{
    protected $fillable = [
        'schoolID',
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
}
