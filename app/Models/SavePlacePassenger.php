<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavePlacePassenger extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'placename',
        'latitude',
        'longitude',
        'passenger_id'
    ];

    // Define the relationship with the Passenger model
    public function passenger()
    {
        return $this->belongsTo(Passenger::class, 'passenger_id');
    }
}
