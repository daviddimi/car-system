<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    // с $fillable казваме кои полета може да се запълват
    protected $fillable = ['car_model_id', 'year', 'mileage', 'image'];

    public function carModel()
    {
        // $belongsTo означава "припада на"
        return $this->belongsTo(CarModel::class);
    }
}
