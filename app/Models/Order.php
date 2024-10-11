<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'tree_id',
        'planter_id',
        'quantity',
        'total_amount',
        'status',
        'order_date',
        'address',
        'certificate_url',
    ];

    // Relationship with the Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Relationship with the Tree
    public function tree()
    {
        return $this->belongsTo(Trees::class);
    }

    // Relationship with the Planter
    public function planter()
    {
        return $this->belongsTo(Planter::class);
    }
}