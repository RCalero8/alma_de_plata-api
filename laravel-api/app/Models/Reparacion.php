<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reparacion extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'numero',
        'usuario_id',
        'pedido_item_id',
        'tipo_problema',
        'descripcion',
        'estado',
        'coste_estimado',
        'notas_tecnicas',
        'fecha_presupuesto',
        'fecha',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'usuario_id' => 'integer',
            'pedido_item_id' => 'integer',
            'coste_estimado' => 'decimal:2',
            'fecha_presupuesto' => 'timestamp',
            'fecha' => 'timestamp',
        ];
    }

    public function reparacionFotos(): HasMany
    {
        return $this->hasMany(ReparacionFoto::class);
    }

    public function conversacions(): HasMany
    {
        return $this->hasMany(Conversacion::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function pedidoItem(): BelongsTo
    {
        return $this->belongsTo(PedidoItem::class);
    }
}
