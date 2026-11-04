<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'categoria_id',
        'sku',
        'nombre',
        'descripcion',
        'material',
        'precio',
        'slug',
        'es_personalizado',
        'permite_grabado',
        'modelo_3d_url',
        'modelo_3d_nombre',
        'modelo_3d_tamano_mb',
        'validado_ar',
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
            'categoria_id' => 'integer',
            'precio' => 'double',
            'es_personalizado' => 'boolean',
            'permite_grabado' => 'boolean',
            'modelo_3d_tamano_mb' => 'double',
            'validado_ar' => 'boolean',
            'activo' => 'boolean',
        ];
    }

    public function productoImagens(): HasMany
    {
        return $this->hasMany(ProductoImagen::class);
    }

    public function productoVariantes(): HasMany
    {
        return $this->hasMany(ProductoVariante::class);
    }

    public function metals(): BelongsToMany
    {
        return $this->belongsToMany(Metal::class);
    }

    public function piedras(): BelongsToMany
    {
        return $this->belongsToMany(Piedra::class);
    }

    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(Usuario::class);
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }
}
