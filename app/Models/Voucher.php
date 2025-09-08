<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'code', 'type', 'value', 'starts_at', 'ends_at', 'usage_limit', 'times_used', 'is_active'
    ];
}
