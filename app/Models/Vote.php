<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    //

    protected $fillable = ['vote','candidat_id', 'type_vote_id', 'lieuvote_id', 'user_id'];
    

    public function lieuvote () {
        return $this->belongsTo(Lieuvote::class);
    }
    public function user () {
        return $this->belongsTo(User::class);
    }
     public function candidat () {
        return $this->belongsTo(Candidat::class);
    }
}
