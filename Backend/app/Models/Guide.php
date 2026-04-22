<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Guide extends Model
{
    use HasFactory;

    protected $table = 'guides';

    protected $fillable = [
        'utilisateur_id',
        'nom',
        'prenom',
        'telephone',
        'diplome',
        'etude',
        'ville',
    ];

    // relation vers utilisateur
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class);
    }
}