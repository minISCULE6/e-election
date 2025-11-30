<?php

namespace App\Http\Controllers;

use App\Models\Candidat;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CandidatController extends Controller
{
    //

    public function store (Request $request) {



          //Autres modifications
        $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'parti' => ['required', 'string', 'max:50'],
        ]);
        
        $event =  Event::first();

        $candidat = Candidat::create([
            'name' => $request->name,
            'parti' => $request->parti,
            'event_id' => $event->id
        ]);

         // Vérifiez si l'utilisateur a déjà une image
        $oldImagePath = $candidat->photo;
         // Gestion de l'image
        if ($request->hasFile('photo')) {
            // Valider le fichier pour éviter les fichiers non autorisés
            $request->validate([
                'photo' => 'image|mimes:jpeg,png,jpg,gif|max:2048', // Limite la taille et les types de fichiers autorisés
            ]);
            // Stocker la nouvelle image
            $imagePath = $request->file('photo')->store('public/picture');
            // Mettre à jour le chemin de la nouvelle image dans la base de données
           $candidat->update([
                'photo' => Storage::url($imagePath), // Convertir en URL pour un accès correct
            ]);
            // Supprimer l'ancienne image si elle existe
            if ($oldImagePath && Storage::exists(str_replace('/storage/', 'public/', $oldImagePath))) {
                Storage::delete(str_replace('/storage/', 'public/', $oldImagePath));
            }

            return back()->with('success', 'Candidat crée avec success');
        }

    }

    public function delete (int $id) {
        $candidat = Candidat::where('id', $id)->with('votes')->first();
        $candidat->votes()->delete();
        $candidat->delete();
        return back()->with('success', 'candidat supprimé de la plateforme');
    }
}
