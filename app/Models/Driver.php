<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    //
    use HasFactory;  // Make sure this line is present

    protected $primaryKey = 'driver_id';

    public $fillable = [
        'phone_number',
        'city',
        'first_name',
        'last_name',
        'profile_photo',
        'vehicle_make',
        'vehicle_model',
        'vehicle_category',
        'vehicle_color',
        'vehicle_year',
        'license_plate',
        'license_number',
        'license_country',
        'license_issue_date',
        'license_expiry_date',
    ];

    protected $casts = [
        'license_issue_date' => 'date',
        'license_expiry_date' => 'date',
        'vehicle_year' => 'integer',
    ];

    public function coordinate()
    {
        return $this->hasOne(DriverCoordinate::class, 'driver_id', 'driver_id');
    }

    
    public function documents()
    {
        return $this->hasOne(DriverDocument::class);
    }

    public function status()
    {
        return $this->hasOne(DriverStatus::class);
    }

    public function rides()
    {
        return $this->hasMany(RideRequest::class);
    }
    
}
