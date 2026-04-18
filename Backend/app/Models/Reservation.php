<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'date_reservation','heure_reservation','ville',
        'guide_id','touriste_id'
    ];

    public function guide()
    {
        return $this->belongsTo(Utilisateur::class,'guide_id');
    }

    public function touriste()
    {
        return $this->belongsTo(Utilisateur::class,'touriste_id');
    }
}