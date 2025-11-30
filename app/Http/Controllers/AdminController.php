<?php

namespace App\Http\Controllers;

use App\Models\Candidat;
use App\Models\Event;
use App\Models\Lieuvote;
use App\Models\Coin;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //


    public function index () {

        $candidats = Candidat::with('votes')->get();
        $event = Event::with('etat', 'sps', 'sps.lieuvotes')->first();

         $users = User::whereHas('roles', function ($query) {
            $query->where('libelle', '<>', 'admin');
        })->get();
        

        return view('admin.board', compact('candidats','event', 'users'));
    }
}
