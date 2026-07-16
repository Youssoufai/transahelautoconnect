<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'category',
        'quantity',
        'cost_price',
        'selling_price',
        'image',
        'description',
        'last_updated_by',
    ];
}
