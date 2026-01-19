<?php

namespace App\Http\Controllers;

use App\Models\Keuzedeel;
use App\Models\Inschrijving;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InschrijvingController extends Controller
{
    public function store(Request $request, Keuzedeel $keuzedeel)
    {
        $user = auth()->user();

        try {
            DB::beginTransaction();

            // Validatie 1: Keuzedeel moet actief zijn
            if (!$keuzedeel->is_actief) {
                return back()->with('error', 'Dit keuzedeel is niet meer beschikbaar.');
            }

            // Validatie 2: Inschrijving moet open zijn
            if (!$keuzedeel->periode->isInschrijvingOpen()) {
                return back()->with('error', 'Inschrijvingen zijn gesloten voor deze periode.');
            }

            // Validatie 3: Keuzedeel mag niet vol zitten
            if ($keuzedeel->isVol()) {
                return back()->with('error', 'Dit keuzedeel zit helaas vol.');
            }

            // Validatie 4: Student mag niet al ingeschreven zijn
            $bestaandeInschrijving = Inschrijving::where('user_id', $user->id)
                ->where('keuzedeel_id', $keuzedeel->id)
                ->where('status', 'ingeschreven')
                ->exists();

            if ($bestaandeInschrijving) {
                return back()->with('error', 'Je bent al ingeschreven voor dit keuzedeel.');
            }

            // Validatie 5: Student mag keuzedeel niet al hebben gevolgd (tenzij herhaalbaar)
            if (!$keuzedeel->is_herhaalbaar) {
                $heeftVoltooide = $user->voltooideKeuzedelen()
                    ->where('keuzedeel_titel', $keuzedeel->titel)
                    ->exists();

                if ($heeftVoltooide) {
                    return back()->with('error', 'Je hebt dit keuzedeel al gevolgd.');
                }
            }

            // Validatie 6: Maar 1 keuzedeel per periode
            $heeftKeuzedelenInPeriode = Inschrijving::where('user_id', $user->id)
                ->where('status', 'ingeschreven')
                ->whereHas('keuzedeel', function($query) use ($keuzedeel) {
                    $query->where('periode_id', $keuzedeel->periode_id);
                })
                ->exists();

            if ($heeftKeuzedelenInPeriode) {
                return back()->with('error', 'Je kunt maar één keuzedeel per periode volgen.');
            }

            // Inschrijving aanmaken
            Inschrijving::create([
                'user_id' => $user->id,
                'keuzedeel_id' => $keuzedeel->id,
                'ingeschreven_op' => now(),
                'status' => 'ingeschreven',
            ]);

            DB::commit();

            return redirect()
                ->route('keuzedelen.show', $keuzedeel)
                ->with('success', 'Je bent succesvol ingeschreven voor ' . $keuzedeel->titel . '!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->with('error', 'Er ging iets fout bij het inschrijven. Probeer het opnieuw.');
        }
    }

    public function destroy(Inschrijving $inschrijving)
    {
        $user = auth()->user();

        // Check of de inschrijving bij deze user hoort
        if ($inschrijving->user_id !== $user->id) {
            abort(403);
        }

        $keuzedeel = $inschrijving->keuzedeel;

        // Check of uitschrijven nog mogelijk is (bijv. binnen 7 dagen)
        if ($inschrijving->ingeschreven_op->diffInDays(now()) > 7) {
            return back()->with('error', 'Je kunt niet meer uitschrijven (de termijn is verstreken).');
        }

        $inschrijving->update(['status' => 'geannuleerd']);

        return redirect()
            ->route('mijn-inschrijvingen')
            ->with('success', 'Je bent uitgeschreven voor ' . $keuzedeel->titel);
    }

    public function mijnInschrijvingen()
    {
        $user = auth()->user();
        
        $inschrijvingen = $user->inschrijvingen()
            ->where('status', 'ingeschreven')
            ->with(['keuzedeel.periode'])
            ->get();

        return view('inschrijvingen.index', compact('inschrijvingen'));
    }
}
