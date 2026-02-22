<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReversalLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'user_id',
        'product_name',
        'sales_price',
        'quantity',
        'total_price',
        'profit',
        'sale_date',
        'reason',
        'status',
        'reverse_date',
    ];
}
