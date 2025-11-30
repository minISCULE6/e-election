<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coin extends Model
{
    //

    protected $fillable = ['libelle', 'lieuvote_id', 'user_id'];


    public function lieuvote () {
        return $this->belongsTo(Lieuvote::class);
    }
    public function user () {
        return $this->belongsTo(User::class);
    }
}
