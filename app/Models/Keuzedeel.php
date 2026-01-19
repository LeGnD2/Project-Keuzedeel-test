<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;



namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keuzedeel extends Model
{
    protected $table = 'keuzedelen';
    
    protected $fillable = [
        'titel',
        'beschrijving',
        'periode_id',
        'docent',
        'locatie',
        'min_studenten',
        'max_studenten',
        'is_actief',
        'is_herhaalbaar',
        'instantie_nummer',
        'afbeelding',
    ];

    protected $casts = [
        'is_actief' => 'boolean',
        'is_herhaalbaar' => 'boolean',
    ];

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    public function opleidingen()
    {
        return $this->belongsToMany(Opleiding::class, 'keuzedeel_opleiding');
    }

    public function inschrijvingen()
    {
        return $this->hasMany(Inschrijving::class);
    }

    public function aantalInschrijvingen()
    {
        return $this->inschrijvingen()
            ->where('status', 'ingeschreven')
            ->count();
    }

    public function isVol()
    {
        return $this->aantalInschrijvingen() >= $this->max_studenten;
    }

    public function heeftTeWeinigStudenten()
    {
        return $this->aantalInschrijvingen() < $this->min_studenten;
    }

    public function beschikbarePlekken()
    {
        return $this->max_studenten - $this->aantalInschrijvingen();
    }
}
