<?php

namespace App\Http\Controllers;

use App\Models\Lieuvote;
use App\Models\Vote;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    //

    public function store(Request $request)
    {
        $request->validate([
            'lieuvote_id' => 'required|integer',
            'voix' => ["required", "array"],
            'voiteblanc' => 'required|integer',
            'nbrelecteurs' => ['required', 'integer'],
        ]);


         // Calculer la somme des voix
        $totalVoix = array_sum($request->voix);

        // Vérifier que la somme ne dépasse pas le nombre d'électeurs inscrits
        if ($totalVoix > $request->nbrelecteurs) {
            return back()->with([
                'error' => "La somme des voix ($totalVoix) dépasse le nombre total d'électeurs ({$request->nbrelecteurs})."
            ])->withInput();
        }

        foreach ($request->voix as $key => $nb_voix) {
            $vote = new Vote();
            $vote->vote = $nb_voix;
            $vote->lieuvote_id = $request->lieuvote_id;
            $vote->user_id = request()->user()->id;
            if ($key == 0) {
                $vote->candidat_id = 200;
                $vote->type_vote_id = 2;
            }else {
                $vote->candidat_id = $key;
                $vote->type_vote_id = 1;
            }
            $vote->save();
        }
        if($request->voiteblanc > 0) {
            $voteb = new Vote();
            $voteb->vote = $request->voiteblanc;
            $voteb->type_vote_id = 3;
            $voteb->lieuvote_id = $request->lieuvote_id;
            $voteb->candidat_id = 300;
            $voteb->user_id = request()->user()->id;
            $voteb->save();
        }
        return redirect()->back()->with('success', 'Voix enregistrées avec succès.');
    }


    public function update(Request $request)
    {
        $request->validate([
            'lieuvote_id' => 'required|integer',
            'voix' => ["required", "array"],
            'nbrelecteurs' => ['required', 'integer'],
        ]);

         // Calculer la somme des voix
        $totalVoix = array_sum($request->voix);

        // Vérifier que la somme ne dépasse pas le nombre d'électeurs inscrits
        if ($totalVoix > $request->nbrelecteurs) {
            return back()->with([
                'error' => "La somme des voix ($totalVoix) dépasse le nombre total d'électeurs ({$request->nbrelecteurs})."
            ])->withInput();
        }



        foreach ($request->voix as $key => $nb_voix) {
            $vote = Vote::where('candidat_id', $key)->update([
                'vote' => $nb_voix,
            ]);
        }
        return redirect()->back()->with('success', 'Voix modifiées avec succès.');
    }

    public function delete (int $id) {#
        
        $lieuvote = Lieuvote::where('id', $id)->with('votes', 'coins')->first();

        $lieuvote->votes()->delete();
        $lieuvote->coins()->delete();
        $lieuvote->delete();
        return back()->with('success', 'Lieu de vote supprimé de la plateforme');
    }
}
