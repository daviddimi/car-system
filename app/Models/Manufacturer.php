<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Manufacturer extends Model
{
    protected $fillable = ['name', 'founded_year'];

    public function carModels()
    {
        // hasMany означава "има много"
        return $this->hasMany(CarModel::class);
    }
}
