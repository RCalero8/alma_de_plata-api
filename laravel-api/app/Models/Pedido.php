<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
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
        'creado_por_id',
        'cupon_id',
        'tienda_recogida_id',
        'canal',
        'envio_destinatario',
        'envio_calle',
        'envio_cp',
        'envio_ciudad',
        'envio_provincia',
        'subtotal',
        'envio',
        'descuento',
        'total',
        'estado',
        'entrega_estimada',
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
            'creado_por_id' => 'integer',
            'cupon_id' => 'integer',
            'tienda_recogida_id' => 'integer',
            'subtotal' => 'decimal:2',
            'envio' => 'decimal:2',
            'descuento' => 'decimal:2',
            'total' => 'decimal:2',
            'entrega_estimada' => 'timestamp',
            'fecha' => 'timestamp',
        ];
    }

    public function pedidoItems(): HasMany
    {
        return $this->hasMany(PedidoItem::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }

    public function envios(): HasMany
    {
        return $this->hasMany(Envio::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function creadoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function cupon(): BelongsTo
    {
        return $this->belongsTo(Cupon::class);
    }

    public function tiendaRecogida(): BelongsTo
    {
        return $this->belongsTo(Tienda::class);
    }
}
