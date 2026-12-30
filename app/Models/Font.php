<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Font extends Model
{
    protected $fillable = ['name', 'family', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }
}
