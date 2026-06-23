<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovementType extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'factor',
    ];

    // Un tipo de movimiento puede aplicarse a muchos registros
    public function movements()
    {
        return $this->hasMany(Movement::class);
    }
}
