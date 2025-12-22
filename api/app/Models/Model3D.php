<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Model3D extends Model
{
    use HasFactory;

    protected $table = 'models_3d';

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'long_description',
        'file_path',
        'usdz_path',
        'conversion_status',
        'visibility',
        'price',
        'currency',
        'specifications',
        'category',
        'collection_id',
        'status',
        'view_count',
    ];

    protected $casts = [
        'specifications' => 'array',
        'price' => 'decimal:2',
        'view_count' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function collection()
    {
        return $this->belongsTo(Collection::class);
    }

    public function views()
    {
        return $this->hasMany(ModelView::class, 'model_id');
    }
}


