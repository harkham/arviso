<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalyticsEvent extends Model
{
    protected $fillable = [
        'user_id',
        'model_id',
        'event_type',
        'metadata',
        'ip_hash',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function model()
    {
        return $this->belongsTo(Model3D::class, 'model_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
