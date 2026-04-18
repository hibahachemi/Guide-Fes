<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guide extends Model
{
    protected $fillable = ['user_id','diplome','etude'];

    public function user()
    {
        return $this->belongsTo(Utilisateur::class);
    }
}
