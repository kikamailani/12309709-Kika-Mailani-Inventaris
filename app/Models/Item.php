<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['name', 'category_id', 'stock', 'description', 'repair', 'available', 'lending_total'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }



    public function lendingDetails()
    {
        return $this->hasMany(LendingDetail::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
