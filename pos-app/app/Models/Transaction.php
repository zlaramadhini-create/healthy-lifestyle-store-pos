<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
    'user_id',
    'invoice_number',
    'total_price',
    'payment_method',
    'date',
    ];

    public function user()
         {return $this->belongsTo(User::class);}

    public function transactionDetails()
         {return $this->hasMany(TransactionDetail::class);}
    
}