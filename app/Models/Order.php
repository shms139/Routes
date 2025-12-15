<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected  $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class,"username_id");
    }

    public function Product()
    {
        return $this->hasMany(Product::class);
    }

    //    public function store()
//    {
//        return $this->belongsToMany(Store::class,"order_stores");
//    }
}
