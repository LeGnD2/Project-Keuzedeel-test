<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Periode extends Model
{
    protected $fillable = [
        'naam',
        'start_datum',
        'eind_datum',
        'inschrijving_open',
        'inschrijving_start',
        'inschrijving_eind',
    ];

    protected $casts = [
        'start_datum' => 'date',
        'eind_datum' => 'date',
        'inschrijving_start' => 'date',
        'inschrijving_eind' => 'date',
        'inschrijving_open' => 'boolean',
    ];

    public function keuzedelen()
    {
        return $this->hasMany(Keuzedeel::class);
    }

    public function isInschrijvingOpen()
    {
        if (!$this->inschrijving_open) {
            return false;
        }

        $now = Carbon::now();
        
        if ($this->inschrijving_start && $now->lt($this->inschrijving_start)) {
            return false;
        }

        if ($this->inschrijving_eind && $now->gt($this->inschrijving_eind)) {
            return false;
        }

        return true;
    }
}