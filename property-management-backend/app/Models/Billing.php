<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Billing extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'user_id',
        'unit_id',
        'amount',
        'period', // e.g., "April 2026"
        'due_date',
        'status', // unpaid, paid
        'paid_at',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
