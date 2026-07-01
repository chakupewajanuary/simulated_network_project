<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerProfile extends Model
{
    protected $fillable = [
        'user_id', 'network_id', 'account_phone_number', 
        'mpesa_balance', 'airtime_balance', 'data_mb', 'status', 'password'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function network() { return $this->belongsTo(Network::class); }
    public function transactions() { return $this->hasMany(Transaction::class); }
}
