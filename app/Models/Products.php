<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Products extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_image',
        'product_name',
        'product_price',
        'category_name',
        'supplier_name',
        'product_description',
    ];

    /**
     * Varian ukuran produk — stok disimpan per ukuran.
     * (FK eksplisit 'product_id' — nama model Products jamak bikin
     * Laravel salah menebak jadi 'products_id'.)
     */
    public function sizes()
    {
        return $this->hasMany(ProductSize::class, 'product_id');
    }

    /**
     * Total stok semua ukuran (untuk tampilan ringkas).
     */
    public function getTotalStockAttribute(): int
    {
        return (int) $this->sizes()->sum('quantity');
    }
}
