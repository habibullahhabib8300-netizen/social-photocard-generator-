<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeneratedCard extends Model
{
    protected $fillable = ['user_id', 'template_id', 'photo_path', 'output_path', 'customizations'];

    protected function casts(): array
    {
        return ['customizations' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }
}
