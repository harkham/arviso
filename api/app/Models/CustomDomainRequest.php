<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomDomainRequest extends Model
{
    protected $fillable = [
        'user_id',
        'domain',
        'status',
        'notes',
        'activated_at',
    ];

    protected $casts = [
        'activated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
