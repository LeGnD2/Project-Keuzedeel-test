<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoltooideKeuzedeel extends Model
{
    protected $table = 'voltooide_keuzedelen';
    
    protected $fillable = [
        'user_id',
        'keuzedeel_titel',
        'keuzedeel_code',
        'afgerond_op',
        'cijfer',
        'bron',
    ];

    protected $casts = [
        'afgerond_op' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}