<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Billdetail;

class Product extends Model
{
    use HasFactory;
    protected $fillable=['name','unit_name'];
    // Specify the foreign key 'productid' in the BillDetail model to link to the 'id' of this model
    // public function billDetails()
    // {
    //     // return $this->hasMany(Billdetail::class, 'product_id');
    // }
}
