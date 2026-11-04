<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provincia extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nombre',
        'comunidad_autonoma_id',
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
            'comunidad_autonoma_id' => 'integer',
        ];
    }

    public function ciudads(): HasMany
    {
        return $this->hasMany(Ciudad::class);
    }

    public function comunidadAutonoma(): BelongsTo
    {
        return $this->belongsTo(ComunidadAutonoma::class);
    }
}
