<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product',
        'description',
        'brand',
        'cost',
        'price',
        'um',
        'stock',
    ];

    // Un producto puede tener muchos movimientos registrados
    public function movements()
    {
        return $this->hasMany(Movement::class);
    }
}
