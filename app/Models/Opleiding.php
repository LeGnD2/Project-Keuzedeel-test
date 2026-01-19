<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opleiding extends Model
{
    protected $table = 'opleidingen';
    
    protected $fillable = [
        'naam',
        'code',
        'is_actief',
    ];

    protected $casts = [
        'is_actief' => 'boolean',
    ];

    public function keuzedelen()
    {
        return $this->belongsToMany(Keuzedeel::class, 'keuzedeel_opleiding');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}