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
        'product_quantity',
        'product_price',
        'size',
        'category_name',
        'supplier_name',
        'product_description',
    ];
}
