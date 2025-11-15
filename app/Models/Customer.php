<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Bill;

class Customer extends Model
{
    use HasFactory;
    protected $fillable=['name'];
    // public function bills()
    // {
    //     // return $this->hasMany(Bill::class, 'customer_id');
    // }
}
