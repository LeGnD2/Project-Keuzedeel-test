<?php

namespace App\Http\Controllers;

use App\Models\Keuzedeel;
use App\Models\Periode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class KeuzedelenController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Haal actieve keuzedelen op voor de opleiding van de student
        $keuzedelen = Keuzedeel::where('is_actief', true)
            ->whereHas('opleidingen', function($query) use ($user) {
                $query->where('opleiding_id', $user->opleiding_id);
            })
            ->with(['periode', 'inschrijvingen'])
            ->withCount('inschrijvingen')
            ->get();

        // Haal voltooide keuzedelen van student op
        $voltooideKeuzedelen = $user->voltooideKeuzedelen->pluck('keuzedeel_titel')->toArray();
        
        // Haal inschrijvingen van student op
        $ingeschrevenKeuzedelen = $user->inschrijvingen()
            ->where('status', 'ingeschreven')
            ->pluck('keuzedeel_id')
            ->toArray();

        return view('keuzedelen.index', compact(
            'keuzedelen', 
            'voltooideKeuzedelen',
            'ingeschrevenKeuzedelen'
        ));
    }

    public function show(Keuzedeel $keuzedeel)
    {
        $keuzedeel->load(['periode', 'opleidingen', 'inschrijvingen.user']);
        
        $user = auth()->user();
        $isIngeschreven = $user->inschrijvingen()
            ->where('keuzedeel_id', $keuzedeel->id)
            ->where('status', 'ingeschreven')
            ->exists();
            
        $heeftVoltooide = $user->voltooideKeuzedelen()
            ->where('keuzedeel_titel', $keuzedeel->titel)
            ->exists();

        return view('keuzedelen.show', compact(
            'keuzedeel',
            'isIngeschreven',
            'heeftVoltooide'
        ));
    }
}
