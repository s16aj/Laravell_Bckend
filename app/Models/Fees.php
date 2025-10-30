<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fees extends Model
{
    protected $fillable=[
        'gradeID',
        'schoolID',
        'price',

    ];

    public function grade()
    {
        return $this->belongsTo(Grade::class, 'gradeID');
    }
    public function school()
    {
        return $this->belongsTo(School::class, 'schoolID');
    }
}
