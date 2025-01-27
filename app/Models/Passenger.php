<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Passenger extends Model
{
    //
    protected $fillable = [
        'id',
        'first_name',
        'last_name',
        'profile_photo',
        'phone_number',
        'email',
        'payment_method',
        'api_key'
    ];

    public $incrementing = false;

    // Specify the ID type as string
    protected $keyType = 'string';

    public function saveplaces()
    {
        return $this->hasMany(SavePlacePassenger::class, 'passenger_id');
    }

    // Generate random API key
    public static function generateApiKey()
    {
        return bin2hex(random_bytes(32)); 
    }
}
