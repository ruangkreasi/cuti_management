<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'date',
        'shift',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
