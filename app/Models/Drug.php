<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Drug extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'cost_price',
        'manufacturer',
        'expiration_date',
        'description',
        'dosage',
        'side_effects',
        'media',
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
            'cost_price' => 'float',
            'expiration_date' => 'date',
        ];
    }

    public function drugStockTransactions(): HasMany
    {
        return $this->hasMany(DrugStockTransaction::class);
    }
     public function stockInTransactions()
    {
        return $this->hasMany(DrugStockTransaction::class)->where('type', 'in');
    }

    /**
     * NEW: Get only the 'out' type stock transactions.
     * This relationship is perfect for calculating total stock dispatched.
     */
    public function stockOutTransactions()
    {
        return $this->hasMany(DrugStockTransaction::class)->where('type', 'out');
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}
