<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gallery extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $table = 'galleries';

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function home()
    {
        return $this->belongsTo(Home::class);
    }
}
