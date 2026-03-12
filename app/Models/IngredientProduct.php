<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngredientProduct extends Model
{
    protected $fillable = [
        'id',
        'product_id',
        'ingredient_id',
        'note',
    ];
}