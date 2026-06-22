<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Entrega;

class Articulo extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'activo'
    ];

    /**
     * Un artículo puede estar en muchas entregas
     */
    public function entregas()
    {
        return $this->hasMany(Entrega::class);
    }
}