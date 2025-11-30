<?php

namespace App\Http\Controllers;

use App\Models\Candidat;
use App\Models\Coin;
use App\Models\Event;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Http\Request;

class PermissionUserController extends Controller
{
    //


    public function dashboard (Request $request) {

        $event = Event::with('etat', 'sps', 'sps.lieuvotes')->first();
        $candidats = Candidat::all();
        if($request->user()->roles()->where('libelle', 'superadmin')->exists())

        return to_route('admin.index');
        return view('dashboard', compact('candidats','event'));
    }

       public function statistiques (Request $request) {

        $event = Event::with('etat', 'sps', 'sps.lieuvotes')->first();
        $candidats = Candidat::all();
        $votes = Vote::all();

        $candidatWithMostVote = 0;

        // 1. Appliquer le filtre
        $positiveVotes = $votes->where('candidat_id', 200);
        $blancVotes = $votes->where('candidat_id', 300);
        $votants = 0;
        $nbv =  Coin::select('id')->get();
        $personnels_abst = 0;

        foreach($candidats as $candidat) {
            if($candidat->votes->sum('vote') >  $candidatWithMostVote) {
                $candidatWithMostVote = $candidat->votes->sum('vote');
            }
        }

        foreach($event->sps as $sp) {
            $lieuvotes = $sp->lieuvotes;
            for ($i=0; $i < count($lieuvotes); $i++) { 
                $votants = $votants + $lieuvotes[$i]['nbrelecteurs'];
                $personnels_abst = $personnels_abst + $lieuvotes[$i]['astreintes'];
            }
        }
        $statistiques = ['votants' => $votants];
        return view('page-stats', compact('candidats','event', 'statistiques', 'votes', 'positiveVotes', 'nbv', 'personnels_abst', 'blancVotes', 'candidatWithMostVote'));
    }

    public function users () {

        $users = User::whereHas('roles', function ($query) {
            $query->where('libelle', 'agent');
        })->get();
        return view('gestions.users', compact('users'));
    }

    public function bannissement (int $id) {
        $user = User::findOrFail($id);
        $user->delete();
        return back()->with('success', 'agent bannis de la plateforme');
    }
}
