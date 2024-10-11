<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trees extends Model
{
    use HasFactory;
    protected $fillable = [
        'tree_name',
        'price',
        'pic_url',
        'quantity',
        'tree_species',
        'planter_id',
    ];

    public function planters()
    {
        return $this->belongsToMany(Planter::class, 'planter_tree', 'trees_id', 'planter_id');
    }


    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
