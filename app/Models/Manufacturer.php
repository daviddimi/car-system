<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Manufacturer extends Model
{
    protected $fillable = ['name', 'founded_year'];

    public function carModels()
    {
        return $this->hasMany(CarModel::class);
    }
}
