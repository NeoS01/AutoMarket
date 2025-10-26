<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Auto extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'autos';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'marca',
        'modelo',
        'anio',
        'precio',
        'descripcion',
        'imagen',
        'modelo_3d',
        'interacciones',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'precio' => 'decimal:2',
        'anio' => 'integer',
        'interacciones' => 'integer',
    ];

    /**
     * Incrementar el contador de interacciones
     */
    public function incrementarInteracciones()
    {
        $this->increment('interacciones');
    }

    /**
     * Scope para obtener autos más populares
     */
    public function scopeMasPopulares($query, $limit = 10)
    {
        return $query->orderBy('interacciones', 'desc')->limit($limit);
    }
}
