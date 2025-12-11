<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // important
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'balance',
    ];

    protected $hidden = [
        'password',
    ];

    // One User has many transactions
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Transfers sent by this User
    public function sentTransfers()
    {
        return $this->hasMany(Transfer::class, 'sender_id');
    }

    // Transfers received by this User
    public function receivedTransfers()
    {
        return $this->hasMany(Transfer::class, 'receiver_id');
    }
}
