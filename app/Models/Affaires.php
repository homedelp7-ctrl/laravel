<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Affaires extends Model
{
   protected $fillable = [
        'affaire',
        'evidences',
        'ADN',
        'PJ',
        'Arrondissement',
        'date'
    ];
}

