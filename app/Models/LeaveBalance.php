<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LeaveBalance extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'year',
        'total_leave',
        'used_leave',
        'remaining',
        'expired_at',
    ];

    protected $casts = [
        'expired_at' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
