<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'paid_at',
        'total_amount',
        'paid_amount',
        'company_id',
        'sale_id',
    ];


    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}
