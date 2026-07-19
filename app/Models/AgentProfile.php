<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentProfile extends Model
{
   protected $fillable = [
        'user_id', 'network_id','account_phone_number', 'agent_code', 
        'tin','business_license', 'float_balance', 'commission_balance','password'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function network() { return $this->belongsTo(Network::class); }
    public function transactions() { return $this->hasMany(Transaction::class); }
}
