<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelView extends Model
{
    protected $fillable = [
        'model_id',
        'ip_hash',
        'user_agent',
        'referrer',
        'country_code',
        'city',
        'device_type',
        'referrer_domain',
    ];

    public function model()
    {
        return $this->belongsTo(Model3D::class, 'model_id');
    }
}
