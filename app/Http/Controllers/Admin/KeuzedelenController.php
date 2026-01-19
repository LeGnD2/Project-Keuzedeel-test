<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keuzedeel;
use App\Models\Periode;
use App\Models\Opleiding;
use Illuminate\Http\Request;

class KeuzedelenController extends Controller
{
    public function index()
    {
        $keuzedelen = Keuzedeel::with(['periode', 'opleidingen'])
            ->withCount('inschrijvingen')
            ->latest()
            ->get();

        return view('admin.keuzedelen.index', compact('keuzedelen'));
    }

    public function create()
    {
        $periodes = Periode::all();
        $opleidingen = Opleiding::where('is_actief', true)->get();

        return view('admin.keuzedelen.create', compact('periodes', 'opleidingen'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titel' => 'required|string|max:255',
            'beschrijving' => 'required|string',
            'periode_id' => 'required|exists:periodes,id',
            'docent' => 'nullable|string|max:255',
            'locatie' => 'nullable|string|max:255',
            'min_studenten' => 'required|integer|min:1',
            'max_studenten' => 'required|integer|min:1',
            'is_herhaalbaar' => 'boolean',
            'opleidingen' => 'required|array',
            'opleidingen.*' => 'exists:opleidingen,id',
        ]);

        $validated['is_actief'] = true;
        $validated['is_herhaalbaar'] = $request->has('is_herhaalbaar');

        $keuzedeel = Keuzedeel::create($validated);
        $keuzedeel->opleidingen()->attach($request->opleidingen);

        return redirect()
            ->route('admin.keuzedelen.index')
            ->with('success', 'Keuzedeel succesvol aangemaakt!');
    }

    public function edit(Keuzedeel $keuzedeel)
    {
        $periodes = Periode::all();
        $opleidingen = Opleiding::where('is_actief', true)->get();
        
        return view('admin.keuzedelen.edit', compact('keuzedeel', 'periodes', 'opleidingen'));
    }

    public function update(Request $request, Keuzedeel $keuzedeel)
    {
        $validated = $request->validate([
            'titel' => 'required|string|max:255',
            'beschrijving' => 'required|string',
            'periode_id' => 'required|exists:periodes,id',
            'docent' => 'nullable|string|max:255',
            'locatie' => 'nullable|string|max:255',
            'min_studenten' => 'required|integer|min:1',
            'max_studenten' => 'required|integer|min:1',
            'is_herhaalbaar' => 'boolean',
            'opleidingen' => 'required|array',
        ]);

        $validated['is_herhaalbaar'] = $request->has('is_herhaalbaar');

        $keuzedeel->update($validated);
        $keuzedeel->opleidingen()->sync($request->opleidingen);

        return redirect()
            ->route('admin.keuzedelen.index')
            ->with('success', 'Keuzedeel bijgewerkt!');
    }

    public function toggleActief(Keuzedeel $keuzedeel)
    {
        $keuzedeel->update([
            'is_actief' => !$keuzedeel->is_actief
        ]);

        $status = $keuzedeel->is_actief ? 'geactiveerd' : 'gedeactiveerd';

        return back()->with('success', "Keuzedeel {$status}!");
    }
}
