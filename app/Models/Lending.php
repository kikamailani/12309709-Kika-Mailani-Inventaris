<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lending extends Model
{
    protected $fillable = ['borrower_name', 'keterangan', 'status'];

    public function details()
    {
        return $this->hasMany(LendingDetail::class);
    }


}
