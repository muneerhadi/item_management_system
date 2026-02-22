<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicineType extends Model {
    use HasFactory;

    protected $fillable = ['company_id', 'name', 'abbreviation', 'description'];



    public function products()
    {
        return $this->hasMany(Product::class, 'medicine_type_id');
    }
}


