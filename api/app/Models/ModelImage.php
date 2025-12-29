<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class ModelImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'model_3d_id',
        'file_path',
        'is_thumbnail',
    ];

    protected $casts = [
        'is_thumbnail' => 'boolean',
    ];

    protected $appends = ['url'];

    public function model3d()
    {
        return $this->belongsTo(Model3D::class, 'model_3d_id');
    }

    public function getUrlAttribute()
    {
        $disk = config('filesystems.default');
        return Storage::disk($disk)->url($this->file_path);
    }
}
