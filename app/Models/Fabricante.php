<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fabricante extends Model
{
    /** @use HasFactory<\Database\Factories\FabricanteFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'uri',
    ];

    public function marcas(): HasMany
    {
        return $this->hasMany(Marca::class);
    }
}
