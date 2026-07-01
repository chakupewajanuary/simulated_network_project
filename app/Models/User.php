<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'full_name',
        'id_type',      // NIDA, Passport, etc.
        'id_number',    // The actual unique ID value
        'created_by_admin_id', 
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relations
    public function registeredBy() {
        return $this->belongsTo(SystemAdmin::class, 'system_admin_id');
    }

    // A user can have many SIM cards (CustomerProfiles)
    public function customerProfiles() {
        return $this->hasMany(CustomerProfile::class);
    }

    // A user can have multiple Agent Tills (but only one per network)
    public function agentProfiles() {
        return $this->hasMany(AgentProfile::class);
    }
}
