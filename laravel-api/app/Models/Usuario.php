<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Usuario extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'rol',
        'nombre_completo',
        'email',
        'password_hash',
        'tlf',
        'avatar_url',
        'proveedor_auth',
        'acepta_terminos',
        'f_registro',
        'eliminado_en',
        'activo',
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
            'acepta_terminos' => 'boolean',
            'f_registro' => 'timestamp',
            'eliminado_en' => 'timestamp',
            'activo' => 'boolean',
        ];
    }

    public function tallasUsuarios(): HasMany
    {
        return $this->hasMany(TallasUsuario::class);
    }

    public function metodosPagos(): HasMany
    {
        return $this->hasMany(MetodosPago::class);
    }

    public function direccions(): HasMany
    {
        return $this->hasMany(Direccion::class);
    }

    public function personalizacions(): HasMany
    {
        return $this->hasMany(Personalizacion::class);
    }

    public function carritos(): HasMany
    {
        return $this->hasMany(Carrito::class);
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
    }

    public function reparacions(): HasMany
    {
        return $this->hasMany(Reparacion::class);
    }

    public function conversacions(): HasMany
    {
        return $this->hasMany(Conversacion::class);
    }

    public function notificacions(): HasMany
    {
        return $this->hasMany(Notificacion::class);
    }

    public function movimientoStocks(): HasMany
    {
        return $this->hasMany(MovimientoStock::class);
    }

    public function auditorias(): HasMany
    {
        return $this->hasMany(Auditoria::class);
    }

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class);
    }

    public function cupons(): BelongsToMany
    {
        return $this->belongsToMany(Cupon::class);
    }
}
