<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Lieuvote;
use App\Models\Sp;
use App\Models\Coin;
use Illuminate\Http\Request;

class LieuvController extends Controller
{
    //

    public function store(Request $request) {

        $request->validate([
            'intitule' => ['required', 'string', 'max:255'],
            'nbv' => ['required', 'integer'],
            'superviseur' => ['required', 'integer'],
            'astreintes' => ['required', 'integer'],
            'sp' => ['required'],
            'nbrelecteurs' => ['required', 'integer'],
        ]);

        $lv = Lieuvote::create([
            'intitule' => $request->intitule,
            'sp_id' => $request->sp,
            'nbrelecteurs' => $request->nbrelecteurs,
            'astreintes' => $request->astreintes,
            'user_id' => $request->superviseur
        ]);
        $nbv = $request->nbv;
        for ($i = 0; $i < $nbv; $i++) {
            $bv = Coin::create([
                'libelle' => 'bureaux'. $nbv[$i],
                'lieuvote_id' => $lv->id,
                'user_id' => $request->user()->id
            ]);
        }

        return back()->with('success', 'lieux de vote bien enregistré');    
    }

    public function update(Request $request) {

        $request->validate([
            'nbv' => ['required', 'integer'],
            'superviseur' => ['required', 'integer'],
            'astreintes' => ['required', 'integer'],
            'lieuvote' => ['required'],
            'nbrelecteurs' => ['required', 'integer'],
        ]);

        $lieuvote = Lieuvote::findOrFail($request->lieuvote);
        $lieuvote->user_id = $request->superviseur;
        $lieuvote->astreintes = $request->astreintes;
        $lieuvote->nbrelecteurs = $request->nbrelecteurs;
        $lieuvote->save();

        $nbvs = $lieuvote->coins->all();

        foreach ($nbvs as $nbv) {
           $nbv->delete();
        }

        $coins = $request->nbv;
        for ($i = 0; $i < $coins; $i++) {
            $bv = Coin::create([
                'libelle' => 'bureaux'. $i,
                'lieuvote_id' => $lieuvote->id,
                'user_id' => $request->superviseur
            ]);
        }

        return back()->with('success', 'lieux de vote bien modifié');    
    }
}
