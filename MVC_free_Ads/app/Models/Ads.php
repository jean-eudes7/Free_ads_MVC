<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;




namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ads extends Model
{
    use HasFactory;

    // Champs autorisés pour le mass assignment
    protected $fillable = [
            'title',
            'category',
            'description',
            'photo',      // si tu stockes le chemin de la photo
            'price',
            'location',
            'user_id',    // <-- Ajoute ceci
    ];
}
