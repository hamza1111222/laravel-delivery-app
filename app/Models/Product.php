<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity',
        'image',
        'store_id',
        'is_trend',
    ];
  
 public function store(){
    return $this->belongsTo(Store::class);
 }
 public function orders()
    {
     return $this->belongsToMany(Order::class, 'order_product')->withPivot('quantity')->withTimestamps();
    }
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

}
