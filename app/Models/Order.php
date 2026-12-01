<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'customer_name', 'total', 'status'];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function recalcTotal(): void
    {
        $this->total = $this->items->sum(fn ($i) => $i->unit_price * $i->quantity);
        $this->save();
    }
}