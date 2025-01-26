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
        'payment_method'
    ];

    public $incrementing = false;
    
    // Specify the ID type as string
    protected $keyType = 'string';
}
