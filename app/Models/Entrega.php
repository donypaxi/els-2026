<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Personal;
use App\Models\Articulo;

class Entrega extends Model
{
    use HasFactory;

    protected $fillable = [
        'personal_id',
        'articulo_id',
        'fecha_entrega',
        'cantidad',
        'observacion'
    ];

    /**
     * Una entrega pertenece a un trabajador
     */
    public function personal()
    {
        return $this->belongsTo(Personal::class);
    }

    /**
     * Una entrega pertenece a un artículo
     */
    public function articulo()
    {
        return $this->belongsTo(Articulo::class);
    }
}