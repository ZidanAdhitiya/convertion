<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'product';

    protected $fillable = [
        'name',
        'quantity_unit',
    ];

    public function attributes()
    {
        return $this->hasMany(ProductAttribute::class);
    }

    public function inventories()
    {
        return $this->hasMany(ProductInventory::class);
    }
}
