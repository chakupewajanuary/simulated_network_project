<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'receipt_no', 'network_id', 'customer_profile_id', 
        'agent_id', 'tx_type', 'amount', 'agent_commission', 'charges', 'status'
    ];

    public function network() { return $this->belongsTo(Network::class); }
    public function customer() { return $this->belongsTo(CustomerProfile::class, 'customer_profile_id'); }
    public function agent() { return $this->belongsTo(AgentProfile::class); }
}
