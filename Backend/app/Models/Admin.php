<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $fillable =['utilisateur_id','poste'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}