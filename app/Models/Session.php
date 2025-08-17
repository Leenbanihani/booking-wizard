<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    use HasFactory;

    protected $table = 'class_sessions';

    protected $fillable = [
        'class_type_id',
        'starts_at',
        'ends_at',
        'capacity',
        'price',
        'status',
    ];

    public function classType()
    {
        return $this->belongsTo(ClassType::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
