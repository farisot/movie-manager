<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'movie_id', 'quantity'
    ];
    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }
}
