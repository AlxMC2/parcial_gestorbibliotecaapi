<?php

namespace App\Models;

use Database\Factories\BookFactory;
use FactoryCall;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\UseFactory;


#[UseFactory(BookFactory::class)]
class books extends Model
{
    

    protected $fillable = [
        'isbn',
        'titulo',
        'descripcion',
        'copias_totales',
        'copias_disponibles',
        'estado'
    ];
}
