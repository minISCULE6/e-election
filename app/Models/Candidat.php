<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidat extends Model
{
    //

    protected $fillable = ['name', 'parti', 'photo', 'event_id'];


    public function votes () {
        return $this->hasMany(Vote::class);
    }

}
