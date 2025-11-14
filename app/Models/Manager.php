<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\School;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Foundation\Auth\User as Authenticatable;



class Manager extends Authenticatable implements JWTSubject
{
    protected $fillable = [
        'name',
        'userName',
        'phonenumber',
        'password',
        'schoolID',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Manager belongs to a School.
     */
    public function school()
    {
        return $this->belongsTo(School::class, 'schoolID','id');
    }

    /**
     * Get the identifier that will be stored in the JWT token.
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return an array with custom claims to be added to the JWT token.
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

}

