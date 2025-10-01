<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;
use App\Models\Billdetail;

class Bill extends Model
{
    use HasFactory;
    protected $fillable=['voucher_no','date',"customer_id","tot_qnt","tot_amount", "net_total"];
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id'); // Specify the foreign key if not 'customer_id'
    }

    public function billDetails()
    {
        return $this->hasMany(Billdetail::class, 'bill_id'); // Specify the foreign key if not 'bill_id'
    }
}
