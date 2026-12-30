<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    // Enable mass assignment
    protected $fillable = ['service_type', 'description', 'service_date', 'mileage', 'parts_cost', 'labour_cost', 'vehicle_id'];
}