<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded([])]
class Payment extends Model
{
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
