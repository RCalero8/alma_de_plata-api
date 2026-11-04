<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PedidoItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'pedido_id',
        'producto_id',
        'variante_id',
        'personalizacion_id',
        'cantidad',
        'precio',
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
            'pedido_id' => 'integer',
            'producto_id' => 'integer',
            'variante_id' => 'integer',
            'personalizacion_id' => 'integer',
            'precio' => 'decimal:2',
        ];
    }

    public function reparacions(): HasMany
    {
        return $this->hasMany(Reparacion::class);
    }

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class);
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function variante(): BelongsTo
    {
        return $this->belongsTo(ProductoVariante::class);
    }

    public function personalizacion(): BelongsTo
    {
        return $this->belongsTo(Personalizacion::class);
    }
}
