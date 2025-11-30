<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    //

    protected $fillable = ['intitule', 'etat_id'];

    public function sps () {
        return $this->hasMany(Sp::class);
    }
    public function etat () {
        return $this->belongsTo(Etat::class);
    }
}
