<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Touriste extends Model
{
    protected $fillable = ['user_id','nationalite','age'];

    public function user()
    {
        return $this->belongsTo(Utilisateur::class);
    }
}
