<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lieuvote extends Model
{
    //

        protected $fillable = ['intitule', 'sp_id', 'nbrelecteurs', 'user_id', 'astreintes'];

        public function sp () {
            return $this->belongsTo(Sp::class);
        }

        public function user () {
            return $this->belongsTo(User::class);
        }

        public function coins () {
            return $this->hasMany(Coin::class);
        }

        public function votes () {
            return $this->hasMany(Vote::class);
        }
}
