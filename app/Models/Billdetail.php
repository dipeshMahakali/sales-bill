<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\Bill;

class Billdetail extends Model
{
    use HasFactory;
    protected $fillable=['bill_id','product_id',"unit_names","quantity","rate", "amount"];
    public function bill()
    {
        return $this->belongsTo(Bill::class, 'bill_id'); // Specify the foreign key if not 'bill_id'
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id'); // Specify the foreign key if not 'product_id'
    }
}
