<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produto extends Model
{
    /** @use HasFactory<\Database\Factories\ProdutoFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'marca_id',
        'qtd',
        'cost_price',
        'sales_price',
        'status',
    ];

    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class);
    }
}
