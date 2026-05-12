<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderUpdate extends Model
{
    protected $table = "orders";
    protected $fillable = [
        "transaksi_id",
        "status"
    ];
}
