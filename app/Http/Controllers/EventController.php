<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Lieuvote;
use App\Models\Sp;
use Illuminate\Http\Request;

class EventController extends Controller
{
    //

    public function show (int $id) {

        $event = Event::where('id', $id)->with('etat', 'sps', 'sps.lieuvotes')->first();

        return view('gestions.events', compact('event'));
    }

}
