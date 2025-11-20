<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'code',
        'name',
        'category_id',
        'type_id',
        'quantity',
        'condition',
        'brand',
        'vendor',
        'unit_id',
        'supplier',
        'condition_id',
        'storage_location',
        'expiry_date',
        'date_added'
    ];


    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function type()
    {
        return $this->belongsTo(Type::class);
    }
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
    public function condition()
    {
        return $this->belongsTo(Condition::class);
    }
    
}
