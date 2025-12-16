<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fundraising extends Model
{
    protected $fillable = [
        'titulo',
        'descripcion',
        'meta',
        'recaudado',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'organizador',
        'categoria',
        'imagen'
    ];

    protected $casts = [
        'meta' => 'decimal:2',
        'recaudado' => 'decimal:2',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date'
    ];

    // Calcular porcentaje de recaudación
    public function getPorcentajeAttribute()
    {
        if ($this->meta > 0) {
            return round(($this->recaudado / $this->meta) * 100, 2);
        }
        return 0;
    }
}