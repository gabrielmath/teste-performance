<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BrandMonthlySalesSummary extends Model
{
    protected $table = 'brand_monthly_sales_summary';

    public $timestamps = false; // MV não possui colunas de timestamp geridas pelo Eloquent

    protected $fillable = [
        'marca_id',
        'year_month',
        'total_sales',
        'total_quantity',
        'order_count',
    ];

    protected $casts = [
        'total_sales' => 'integer',
        'total_quantity' => 'integer',
        'order_count' => 'integer',
    ];

    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class);
    }

    /**
     * Retorna o valor total de vendas formatado em reais.
     */
    public function getFormattedTotalSalesAttribute(): string
    {
        return 'R$ ' . number_format($this->total_sales / 100, 2, ',', '.');
    }
}
