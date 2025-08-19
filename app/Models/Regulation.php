<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Regulation extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'regulations';

    protected $guarded = [];

    public function home()
    {
        return $this->belongsTo(Home::class);
    }
}
