<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LendingDetail extends Model
{
    protected $fillable = [
        'lending_id',
        'item_id',
        'total',
        'returned_qty',
        'returned_at',
        'user_id',
    ];

    protected $casts = [
        'returned_at' => 'datetime',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function lending()
    {
        return $this->belongsTo(Lending::class);
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
