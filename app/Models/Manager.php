<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\School;

class Manager extends Model
{
    protected $fillable = [
        'name',
        'userName',
        'phonenumber',
        'password',
        'schoolID',
    ];

    /**
     * Manager belongs to a School.
     */
    public function school()
    {
        return $this->belongsTo(School::class, 'schoolID');
    }

}

