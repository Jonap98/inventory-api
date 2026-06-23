<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movement extends Model
{
    use HasFactory;

    protected $fillable = [
        'qty',
        'user',
        'product_id',
        'movement_type_id',
    ];

    // El movimiento pertenece a un producto específico
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // El movimiento tiene asignado un tipo de operación
    public function movementType()
    {
        return $this->belongsTo(MovementType::class);
    }
}
