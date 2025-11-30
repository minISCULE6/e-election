<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sp extends Model
{
    //

    public function event () {
        return $this->belongsTo(Event::class);
    }

     public function lieuvotes () {
            return $this->hasMany(Lieuvote::class);
        }
}
