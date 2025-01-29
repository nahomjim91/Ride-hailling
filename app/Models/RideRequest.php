<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RideRequest extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'passenger_id',       
        'driver_id',          
        'pickup',             
        'destination',        
        'instructions',       
        'payment_method',     
        'car_type',           
        'stops',              
        'status',             
    ];

    public function passenger()
    {
        return $this->belongsTo(Passenger::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
