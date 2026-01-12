<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'cost_price',
        'sale_price',
        'current_stock',
        'min_stock',
        'unit'
    ];


    public function category()
    {
        return $this->belongsTo(Category::class);
    }


    public function getStatusColorAttribute()
    {
        if ($this->current_stock <= 0) {
            return 'red-600';
        }
        if ($this->current_stock <= $this->min_stock) {
            return 'yellow-500'; 
        }
        return 'green-500'; 
    }
}