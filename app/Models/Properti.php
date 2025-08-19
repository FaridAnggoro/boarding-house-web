<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Properti extends Model
{
    use HasFactory;

    public function bedrooms()
    {
        return $this->hasMany(Bedroom::class, 'properti_id', 'id');
    }

    public function bathrooms()
    {
        return $this->hasMany(Bathroom::class);
    }
}
