<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Planter extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'first_name',
        'last_name',
        'phoneNum',
        'address',
        'association',
    ];
    public function trees()
    {
        return $this->belongsToMany(Trees::class, 'planter_tree', 'planter_id', 'trees_id');
    }


    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
