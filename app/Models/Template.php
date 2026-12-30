<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $fillable = ['name', 'image_path', 'overlay', 'active'];

    protected function casts(): array
    {
        return ['overlay' => 'array', 'active' => 'boolean'];
    }
}
