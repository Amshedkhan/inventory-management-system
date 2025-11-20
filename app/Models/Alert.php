<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = [
        'name',
        'class',
    ];

    // Example: if you want to link alerts to products
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_alert', 'alert_id', 'product_id')
                    ->withTimestamps();
    }
}
