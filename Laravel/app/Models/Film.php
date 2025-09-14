<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'genre',
        'year',
        'director',
        'description',
        'poster_image',
        'backdrop_image',
        'rating',
        'duration',
        'price',
        'is_premium',
        'is_free',
        'trailer_url',
        'categories',
        'slug'
    ];

    // per convertire eventuale json nei tipi di dasti richiesti
    protected $casts = [
        'genre' => 'array',
        'categories' => 'array',
        'is_premium' => 'boolean',
        'is_free' => 'boolean',
        'year' => 'integer',
        'rating' => 'decimal:1',
        'price' => 'decimal:2'
    ];

    protected $hidden = [
        // Eventuali campi da nascondere nelle API (se necessario)
    ];

    // verifica film gratuito
    public function isFree () : bool {
        if ($this->is_free) {
            return true;
        }
        else return false;
    }

}
