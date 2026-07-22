<?php

namespace App\Models;

use Database\Seeders\MovieSeeder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'category', 'price'
    ];

    public function cart()
    {
        $this->hasMany(Cart::class);
    }


}
