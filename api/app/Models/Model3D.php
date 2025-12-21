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
        'file_path',
        'visibility',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
