<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'start_date',
        'end_date',
        'date_ranges',
        'reason',
        'year',
        'status',
        'file_path',
        'signed_file',
    ];

    protected $casts = [
        'date_ranges' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
