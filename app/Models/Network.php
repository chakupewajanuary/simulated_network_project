<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Network extends Model
{
   protected $fillable = ['network_name', 'service_brand'];

    public function customers() { return $this->hasMany(CustomerProfile::class); }
    public function agents() { return $this->hasMany(AgentProfile::class); }
}
