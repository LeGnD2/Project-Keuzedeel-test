<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'microsoft_id',
        'opleiding_id',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function opleiding()
    {
        return $this->belongsTo(Opleiding::class);
    }

    public function inschrijvingen()
    {
        return $this->hasMany(Inschrijving::class);
    }

    public function voltooideKeuzedelen()
    {
        return $this->hasMany(VoltooideKeuzedeel::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isSlber()
    {
        return $this->role === 'slber';
    }

    public function isStudent()
    {
        return $this->role === 'student';
    }
}
