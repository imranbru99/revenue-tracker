<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RevenueDay extends Model
{
    protected $table = 'revenue_days';

    protected $fillable = ['on_date', 'source', 'amount', 'note'];

    protected $casts = ['on_date' => 'date', 'amount' => 'decimal:2'];
}
