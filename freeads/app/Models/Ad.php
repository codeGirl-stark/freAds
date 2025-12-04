<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    use HasFactory;

    // Champs autorisés à l'insertion
    protected $fillable = [
        'title',
        'description',
        'price',
        'phone_number',
    ];
}
