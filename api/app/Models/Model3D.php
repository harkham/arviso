<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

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
        'ar_scale_locked',
        'embed_enabled',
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
        'ar_scale_locked' => 'boolean',
        'embed_enabled' => 'boolean',
    ];

    protected $appends = [
        'file_url',
        'usdz_url',
    ];

    protected function storageDisk(): string
    {
        return config('filesystems.default');
    }

    public function getFileUrlAttribute(): ?string
    {
        if (!$this->file_path) {
            return null;
        }
        return Storage::disk($this->storageDisk())->url($this->file_path);
    }

    public function getUsdzUrlAttribute(): ?string
    {
        if (!$this->usdz_path) {
            return null;
        }
        return Storage::disk($this->storageDisk())->url($this->usdz_path);
    }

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

    public function images()
    {
        return $this->hasMany(ModelImage::class, 'model_3d_id');
    }
}


