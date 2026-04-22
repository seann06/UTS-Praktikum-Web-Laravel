<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Orders extends Model
{
    public function customer()
    {
        return $this->belongsTo(Customers::class, 'customer_id');
    }

    protected $fillable = [
        'order_date',
        'total_price',
        'status',
        'customer_id'
    ];
}
