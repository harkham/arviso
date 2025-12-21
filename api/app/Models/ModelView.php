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
    ];

    public function model()
    {
        return $this->belongsTo(Model3D::class, 'model_id');
    }
}
