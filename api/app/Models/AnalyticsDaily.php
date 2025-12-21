<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalyticsDaily extends Model
{
    protected $table = 'analytics_daily';
    
    protected $fillable = [
        'user_id',
        'model3d_id',
        'date',
        'views',
        'ar_launches',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function model3d()
    {
        return $this->belongsTo(Model3D::class, 'model3d_id');
    }
}
