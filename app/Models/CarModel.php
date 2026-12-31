<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarModel extends Model
{
    protected $fillable = ['name', 'manufacturer_id'];

    public function manufacturer()
    {
        // $belongsTo означава "припада на"
        return $this->belongsTo(Manufacturer::class);
    }

    public function cars()
    {
        // hasMany означава "има много"
        return $this->hasMany(Car::class);
    }
}
