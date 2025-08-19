<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Home extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $table = 'homes';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bedrooms()
    {
        return $this->hasMany(Bedroom::class);
    }

    public function bathrooms()
    {
        return $this->hasMany(Bathroom::class);
    }

    public function regulations()
    {
        return $this->hasMany(Regulation::class);
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class, 'home_id', 'id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'home_id', 'id');
    }

    public function locations()
    {
        return $this->hasMany(Location::class, 'home_id', 'id');
    }

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
