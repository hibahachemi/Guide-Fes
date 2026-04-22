<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'date_reservation',
        'heure_reservation',
        'ville',
        'touriste_id',
        'guide_id'
    ];

    public function touriste()
    {
        return $this->belongsTo(User::class, 'touriste_id');
    }

    public function guide()
    {
        return $this->belongsTo(User::class, 'guide_id');
    }
}