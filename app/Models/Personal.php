<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Entrega;
use App\Models\Gerencia;

class Personal extends Model
{
    use HasFactory;

    protected $fillable = [
        'dni',
        'apellido',
        'nombre',
        'cargo',
        'tipo',
        'estado',
        'gerencia_id'
    ];

    /**
     * Un trabajador puede tener muchas entregas
     */
    public function entregas()
    {
        return $this->hasMany(Entrega::class);
    }
    public function gerencia()
    {
        return $this->belongsTo(Gerencia::class);
    }
   
}